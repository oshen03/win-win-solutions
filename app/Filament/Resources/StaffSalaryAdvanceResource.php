<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\HR;
use App\Filament\Resources\StaffSalaryAdvanceResource\Pages;
use App\Models\ExpenseVoucher;
use App\Models\StaffSalaryAdvance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StaffSalaryAdvanceResource extends Resource
{
    protected static ?string $model = StaffSalaryAdvance::class;

    protected static ?string $cluster = HR::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationLabel = 'Salary Advances';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts', 'Accounts Manager']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('staff_profile_id')
                    ->label('Employee')
                    ->relationship('staffProfile', 'full_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\DatePicker::make('advance_date')->default(now())->required(),
                Forms\Components\TextInput::make('amount')->numeric()->prefix('Rs.')->required(),
                Forms\Components\TextInput::make('deduct_in_month')
                    ->label('Recover in Month (YYYY-MM)')
                    ->default(now()->format('Y-m'))
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options(StaffSalaryAdvance::STATUSES)
                    ->default('Pending')
                    ->required(),
                Forms\Components\Textarea::make('reason')->required()->rows(2)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staffProfile.full_name')->label('Employee')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('advance_date')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('amount')->money('LKR')->weight('bold'),
                Tables\Columns\TextColumn::make('deduct_in_month')->label('Deduct Month'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('expenseVoucher.voucher_no')->label('Voucher')->placeholder('—'),
            ])
            ->defaultSort('id', 'desc')
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->visible(fn (StaffSalaryAdvance $r): bool => $r->status === 'Pending')
                    ->action(fn (StaffSalaryAdvance $r) => $r->update(['status' => 'Approved', 'approved_by_id' => auth()->id()])),
                Tables\Actions\Action::make('mark_paid_voucher')
                    ->label('Mark Paid & Create Voucher')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (StaffSalaryAdvance $r): bool => in_array($r->status, ['Pending', 'Approved'], true))
                    ->requiresConfirmation()
                    ->action(function (StaffSalaryAdvance $record): void {
                        $voucher = ExpenseVoucher::create([
                            'expense_date' => now()->toDateString(),
                            'branch_id' => $record->staffProfile?->branch_id,
                            'vendor_name' => $record->staffProfile?->full_name ?? 'Staff Advance',
                            'description' => "Staff Salary Advance ({$record->deduct_in_month}): {$record->reason}",
                            'amount' => (float) $record->amount,
                            'payment_method' => 'Cash',
                            'status' => 'Paid',
                            'requested_by_id' => auth()->id(),
                            'approved_by_id' => auth()->id(),
                            'approved_at' => now(),
                            'paid_by_id' => auth()->id(),
                            'paid_at' => now(),
                        ]);
                        $record->update([
                            'status' => 'Paid',
                            'approved_by_id' => $record->approved_by_id ?? auth()->id(),
                            'expense_voucher_id' => $voucher->id,
                        ]);
                        Notification::make()->title("Advance Paid & Voucher {$voucher->voucher_no} Created")->success()->send();
                    }),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageStaffSalaryAdvances::route('/'),
        ];
    }
}
