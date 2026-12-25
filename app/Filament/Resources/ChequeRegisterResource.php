<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChequeRegisterResource\Pages;
use App\Models\ChequeRegister;
use App\Services\CashierService;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ChequeRegisterResource extends Resource
{
    protected static ?string $model = ChequeRegister::class;

    protected static ?string $slug = 'cheque-registers';

    protected static ?string $navigationGroup = 'Collect';

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Cheques';

    protected static ?string $modelLabel = 'Cheque';

    protected static ?string $pluralModelLabel = 'Cheques';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('cheque_no')
                    ->label('Cheque No')
                    ->searchable()
                    ->weight('bold')
                    ->sortable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('paymentReceipt.receipt_no')
                    ->label('Receipt No')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('customer.full_name')
                    ->label('Customer')
                    ->default(fn (ChequeRegister $r): string => $r->paymentReceipt?->payer_name ?? 'N/A')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bank_name')
                    ->label('Bank')
                    ->description(fn (ChequeRegister $r): ?string => $r->branch_name)
                    ->searchable(),
                Tables\Columns\TextColumn::make('cheque_date')
                    ->label('Cheque / PD Date')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->money('LKR')
                    ->weight('bold')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Received' => 'gray',
                        'Deposited' => 'info',
                        'Cleared' => 'success',
                        'Bounced' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('cheque_date', 'asc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(ChequeRegister::STATUSES),
            ])
            ->actions([
                Tables\Actions\Action::make('mark_deposited')
                    ->label('Mark Deposited')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->visible(fn (ChequeRegister $record): bool => $record->status === 'Received')
                    ->requiresConfirmation()
                    ->action(function (ChequeRegister $record): void {
                        app(CashierService::class)->markChequeDeposited($record, auth()->user());
                        Notification::make()->title("Cheque #{$record->cheque_no} marked Deposited")->info()->send();
                    }),
                Tables\Actions\Action::make('clear_cheque')
                    ->label('Clear Cheque')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (ChequeRegister $record): bool => in_array($record->status, ['Received', 'Deposited'], true))
                    ->requiresConfirmation()
                    ->action(function (ChequeRegister $record): void {
                        app(CashierService::class)->clearCheque($record, auth()->user());
                        Notification::make()->title("Cheque #{$record->cheque_no} Cleared & Posted")->success()->send();
                    }),
                Tables\Actions\Action::make('mark_bounced')
                    ->label('Mark Bounced')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (ChequeRegister $record): bool => in_array($record->status, ['Received', 'Deposited', 'Cleared'], true))
                    ->form([
                        Forms\Components\Textarea::make('bounce_reason')
                            ->label('Return / Bounce Reason')
                            ->required(),
                        Forms\Components\TextInput::make('bank_charges')
                            ->label('Bank Return Charges (LKR)')
                            ->numeric()
                            ->default(0)
                            ->prefix('Rs.'),
                    ])
                    ->action(function (ChequeRegister $record, array $data): void {
                        app(CashierService::class)->markChequeBounced(
                            $record,
                            (string) $data['bounce_reason'],
                            (float) ($data['bank_charges'] ?? 0),
                            auth()->user()
                        );
                        Notification::make()->title("Cheque #{$record->cheque_no} Bounced & Receipt Reversed")->danger()->send();
                    }),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChequeRegisters::route('/'),
        ];
    }
}
