<?php

namespace App\Filament\Resources\ProjectReservationResource\RelationManagers;

use App\Models\LoanRepaymentEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class InstalmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'loanInstalments';

    protected static ?string $title = 'Instalment Schedule';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        /** @var \App\Models\ProjectReservation $ownerRecord */
        return $ownerRecord->purchase_mode === 'Easy_Payment' || $ownerRecord->easyPaymentSchedule()->exists();
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('instalment_number')
                    ->label('#')
                    ->weight('bold')
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('scheduled_rental')
                    ->label('Instalment')
                    ->money('LKR'),
                Tables\Columns\TextColumn::make('total_paid')
                    ->label('Paid')
                    ->money('LKR'),
                Tables\Columns\TextColumn::make('delay_interest_charged')
                    ->label('Delay Int.')
                    ->money('LKR')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('paid_date')
                    ->label('Paid On')
                    ->date('d M Y')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('receipt_no')
                    ->label('Receipt #')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Paid' => 'success',
                        'Partial' => 'warning',
                        'Overdue' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('instalment_number', 'asc')
            ->paginated([12, 24, 60]);
    }
}
