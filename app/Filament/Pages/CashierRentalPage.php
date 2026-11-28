<?php

namespace App\Filament\Pages;

use App\Filament\Clusters\Accounts;
use App\Models\EasyPaymentSchedule;
use App\Models\LoanRepaymentEntry;
use App\Services\EasyPaymentCalculator;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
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

    protected static ?string $cluster = Accounts::class;

    protected static ?string $slug = 'loan-accounts';

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Cashier & Loan Ledger';

    protected static ?string $title = 'Cashier Rental & In-House Loan Servicing Ledger';

    protected static string $view = 'filament.pages.cashier-rental-page';

    public ?int $selectedLoanId = null;

    /** @var array<string, mixed>|null */
    public ?array $paymentData = [];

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

        $this->resetPaymentFormDefaults();
    }

    protected function getForms(): array
    {
        return [
            'loanSelectForm',
            'paymentForm',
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
                        $this->resetPaymentFormDefaults();
                        $this->resetTable();
                    }),
            ]);
    }

    public function paymentForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Quick Cashier Payment Entry')
                    ->description('Payments automatically allocate across Delay Interest -> Scheduled Interest -> Capital Principal.')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('receipt_no')
                            ->label('Receipt Number')
                            ->required()
                            ->maxLength(64),
                        Forms\Components\DatePicker::make('paid_date')
                            ->label('Payment Date')
                            ->default(now())
                            ->required(),
                        Forms\Components\TextInput::make('amount')
                            ->label('Amount Received (Rs.)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->minValue(1)
                            ->required(),
                        Forms\Components\TextInput::make('remarks')
                            ->label('Remarks / Method')
                            ->placeholder('e.g., Cash / Bank Slip'),
                    ]),
            ])
            ->statePath('paymentData');
    }

    public function submitPayment(): void
    {
        $schedule = $this->getSelectedScheduleProperty();
        if (! $schedule) {
            Notification::make()
                ->title('No Loan Account Selected')
                ->warning()
                ->send();

            return;
        }

        $data = $this->paymentForm->getState();

        $result = EasyPaymentCalculator::recordPayment(
            $schedule,
            (float) $data['amount'],
            $data['paid_date'],
            (string) $data['receipt_no'],
            auth()->id(),
            $data['remarks'] ?? null
        );

        Notification::make()
            ->title('Cashier Payment Recorded')
            ->body(sprintf(
                'Receipt %s | Capital: Rs. %s | Interest: Rs. %s | Delay Int.: Rs. %s',
                $data['receipt_no'],
                number_format($result['capital_paid'], 2),
                number_format($result['interest_paid'], 2),
                number_format($result['delay_interest_paid'], 2)
            ))
            ->success()
            ->send();

        $this->resetPaymentFormDefaults();
        $this->resetTable();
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
                    ->label('Payment Date')
                    ->date('d M Y')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('receipt_no')
                    ->label('Receipt No')
                    ->searchable()
                    ->placeholder('—'),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'secondary' => 'Pending',
                        'warning' => 'Partial',
                        'success' => 'Paid',
                    ]),
            ])
            ->defaultSort('instalment_number', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Partial' => 'Partial',
                        'Paid' => 'Paid',
                    ]),
            ])
            ->paginated([12, 24, 60]);
    }

    protected function resetPaymentFormDefaults(): void
    {
        $schedule = $this->getSelectedScheduleProperty();
        $nextSeq = LoanRepaymentEntry::whereNotNull('receipt_no')->count() + 1;

        $this->paymentForm->fill([
            'receipt_no' => sprintf('RCP-%s-%04d', now()->format('Y'), $nextSeq),
            'paid_date' => now()->toDateString(),
            'amount' => $schedule ? (float) $schedule->monthly_rental : null,
            'remarks' => 'Cash',
        ]);
    }
}
