<?php

namespace App\Filament\Resources\BrokerageCommissionResource\RelationManagers;

use App\Models\CommissionPayoutSplit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PayoutSplitsRelationManager extends RelationManager
{
    protected static string $relationship = 'payoutSplits';

    protected static ?string $title = 'Commission Split Payouts (100% Distribution)';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('recipient_type')
                    ->options(CommissionPayoutSplit::RECIPIENT_TYPES)
                    ->required(),
                Forms\Components\Select::make('user_id')
                    ->label('Staff Recipient')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('external_recipient_name')
                    ->label('External / Company Recipient Name'),
                Forms\Components\TextInput::make('split_pct')
                    ->label('Split (%)')
                    ->numeric()
                    ->suffix('%')
                    ->required(),
                Forms\Components\TextInput::make('payout_amount')
                    ->label('Payout Amount (LKR)')
                    ->numeric()
                    ->prefix('Rs.')
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options(CommissionPayoutSplit::STATUSES)
                    ->default('Pending')
                    ->required(),
                Forms\Components\TextInput::make('payment_reference'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('recipient_type')
                    ->label('Recipient Role')
                    ->formatStateUsing(fn (string $state): string => CommissionPayoutSplit::RECIPIENT_TYPES[$state] ?? $state)
                    ->badge(),
                Tables\Columns\TextColumn::make('recipient_name')
                    ->label('Payee')
                    ->state(fn (CommissionPayoutSplit $r): string => $r->user?->name ?: ($r->external_recipient_name ?: 'Unassigned')),
                Tables\Columns\TextColumn::make('split_pct')
                    ->label('Split %')
                    ->suffix('%'),
                Tables\Columns\TextColumn::make('payout_amount')
                    ->label('Amount')
                    ->money('LKR')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Paid' => 'success',
                        'Approved' => 'info',
                        default => 'warning',
                    }),
                Tables\Columns\TextColumn::make('paid_at')
                    ->dateTime('d M Y')
                    ->placeholder('—'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('approve_split')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->visible(fn (CommissionPayoutSplit $r): bool => $r->status === 'Pending'
                        && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts']) ?? false))
                    ->action(function (CommissionPayoutSplit $r): void {
                        $r->update(['status' => 'Approved']);
                        Notification::make()->title('Split Approved')->success()->send();
                    }),
                Tables\Actions\Action::make('mark_paid')
                    ->label('Mark Paid')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (CommissionPayoutSplit $r): bool => in_array($r->status, ['Pending', 'Approved'], true)
                        && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts']) ?? false))
                    ->form([
                        Forms\Components\TextInput::make('payment_reference')
                            ->label('Cheque / Bank Slip Reference')
                            ->required(),
                    ])
                    ->action(function (CommissionPayoutSplit $r, array $data): void {
                        $r->update([
                            'status' => 'Paid',
                            'paid_at' => now(),
                            'payment_reference' => $data['payment_reference'],
                        ]);
                        Notification::make()->title('Split Marked Paid')->success()->send();
                    }),
            ]);
    }
}
