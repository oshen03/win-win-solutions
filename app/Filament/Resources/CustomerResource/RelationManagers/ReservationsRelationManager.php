<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ReservationsRelationManager extends RelationManager
{
    protected static string $relationship = 'reservations';

    protected static ?string $title = 'Sales Reservations & Lot Contracts';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reservation_code')->label('Code')->weight('bold')->color('primary'),
                Tables\Columns\TextColumn::make('project.name')->label('Project'),
                Tables\Columns\TextColumn::make('lot.lot_number')->label('Lot #'),
                Tables\Columns\TextColumn::make('net_selling_price')->label('Net Price')->money('LKR'),
                Tables\Columns\BadgeColumn::make('purchase_mode'),
                Tables\Columns\BadgeColumn::make('status'),
            ]);
    }
}
