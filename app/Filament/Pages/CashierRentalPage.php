<?php

namespace App\Filament\Pages;

use App\Models\EasyPaymentSchedule;
use App\Models\LoanRepaymentEntry;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CashierRentalPage extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static ?string $navigationGroup = 'Collect';

    protected static ?string $slug = 'accounts/loan-accounts';

    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $navigationLabel = 'Loan Ledger';

    protected static ?string $title = 'Loan & Instalment Ledger (Read-Only)';

    protected static ?int $navigationSort = 4;

    protected static string $view = 'filament.pages.cashier-rental-page';

    public ?int $selectedLoanId = null;

    public static function canAccess(): bool
    {
        return RoleAccess::hasAny(auth()->user(), RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::CASHIER));
    }

    public function mount(): void
    {
        $firstSchedule = EasyPaymentSchedule::query()
            ->whereNotNull('reservation_id')
            ->latest('id')
            ->first() ?? EasyPaymentSchedule::query()->latest('id')->first();

        $this->selectedLoanId = $firstSchedule?->id;

        $this->loanSelectForm->fill([
            'selectedLoanId' => $this->selectedLoanId,
        ]);
    }

    protected function getForms(): array
    {
        return [
            'loanSelectForm',
        ];
    }

    public function loanSelectForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('selectedLoanId')
                    ->label('Select Loan Account ([Loan No] - [Customer Name])')
                    ->options(function (): array {
                        return EasyPaymentSchedule::query()
                            ->with('reservation')
                            ->orderByDesc('id')
                            ->get()
                            ->mapWithKeys(fn (EasyPaymentSchedule $schedule): array => [
                                $schedule->id => $schedule->display_label,
                            ])
                            ->all();
                    })
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state): void {
                        $this->selectedLoanId = $state ? (int) $state : null;
                        $this->resetTable();
                    }),
            ]);
    }

    public function getSelectedScheduleProperty(): ?EasyPaymentSchedule
    {
        if (! $this->selectedLoanId) {
            return null;
        }

        return EasyPaymentSchedule::with(['reservation', 'project', 'lot'])
            ->find($this->selectedLoanId);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                return LoanRepaymentEntry::query()
                    ->where('easy_payment_schedule_id', $this->selectedLoanId ?? 0);
            })
            ->columns([
                Tables\Columns\TextColumn::make('instalment_number')
                    ->label('Inst. #')
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('scheduled_rental')
                    ->label('Scheduled Rental')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('delay_days')
                    ->label('Delay Days')
                    ->numeric()
                    ->suffix(' d'),
                Tables\Columns\TextColumn::make('delay_interest_paid')
                    ->label('Delay Interest')
                    ->money('LKR')
                    ->description(fn (LoanRepaymentEntry $record): string => $record->delay_interest_charged > 0
                        ? 'Charged: Rs. ' . number_format((float) $record->delay_interest_charged, 2)
                        : ''),
                Tables\Columns\TextColumn::make('capital_paid')
                    ->label('Capital Paid')
                    ->money('LKR'),
                Tables\Columns\TextColumn::make('interest_paid')
                    ->label('Interest Paid')
                    ->money('LKR'),
                Tables\Columns\TextColumn::make('total_paid')
                    ->label('Total Paid')
                    ->money('LKR')
                    ->weight('bold')
                    ->color('success'),
                Tables\Columns\TextColumn::make('paid_date')
                    ->label('Paid Date')
                    ->date('d M Y')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('receipt_no')
                    ->label('Receipt #')
                    ->placeholder('—'),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'gray' => 'Pending',
                        'warning' => 'Partial',
                        'success' => 'Paid',
                        'danger' => 'Overdue',
                    ]),
            ])
            ->defaultSort('instalment_number', 'asc')
            ->paginated([12, 24, 60]);
    }
}
