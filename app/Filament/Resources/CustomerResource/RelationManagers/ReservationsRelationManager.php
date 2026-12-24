<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use App\Filament\Resources\ProjectReservationResource;
use App\Models\ProjectReservation;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ReservationsRelationManager extends RelationManager
{
    protected static string $relationship = 'reservations';

    protected static ?string $title = 'Sales & Lot Contracts';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reservation_code')
                    ->label('Sale #')
                    ->weight('bold')
                    ->color('primary'),
                Tables\Columns\TextColumn::make('project.name')->label('Project'),
                Tables\Columns\TextColumn::make('lot.lot_number')->label('Lot #'),
                Tables\Columns\TextColumn::make('net_selling_price')->label('Net Price')->money('LKR'),
                Tables\Columns\TextColumn::make('total_paid_effective')->label('Paid')->money('LKR')->color('success'),
                Tables\Columns\TextColumn::make('balance_remaining')->label('Balance')->money('LKR')->color('warning'),
                Tables\Columns\TextColumn::make('purchase_mode')
                    ->label('Plan')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ProjectReservation::PURCHASE_MODES[$state] ?? (string) $state),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ProjectReservation::STATUSES[$state] ?? (string) $state),
            ])
            ->recordUrl(fn (ProjectReservation $record): ?string => ProjectReservationResource::canViewAny()
                ? ProjectReservationResource::getUrl('view', ['record' => $record])
                : null)
            ->actions([
                Tables\Actions\Action::make('open_sale')
                    ->label('Open Sale File')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->visible(fn (): bool => ProjectReservationResource::canViewAny())
                    ->url(fn (ProjectReservation $record): string => ProjectReservationResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
