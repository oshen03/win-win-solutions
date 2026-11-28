<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class LeadsRelationManager extends RelationManager
{
    protected static string $relationship = 'leads';

    protected static ?string $title = 'Brokerage Inquiries & Leads';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('property.title')->label('Property')->default('General Inquiry'),
                Tables\Columns\TextColumn::make('budget_max')->label('Budget')->money('LKR'),
                Tables\Columns\BadgeColumn::make('stage'),
                Tables\Columns\TextColumn::make('inquiry_date')->date('d M Y'),
            ]);
    }
}
