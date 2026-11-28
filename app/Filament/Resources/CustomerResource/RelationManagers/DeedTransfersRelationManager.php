<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DeedTransfersRelationManager extends RelationManager
{
    protected static string $relationship = 'deedTransfers';

    protected static ?string $title = 'Deed Transfers & Folios';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project.name')->label('Project'),
                Tables\Columns\TextColumn::make('lot.lot_number')->label('Lot #'),
                Tables\Columns\TextColumn::make('deed_no')->label('Deed No')->weight('bold'),
                Tables\Columns\TextColumn::make('registered_folio_no')->label('Folio No'),
                Tables\Columns\TextColumn::make('handover_date')->date('d M Y'),
            ]);
    }
}
