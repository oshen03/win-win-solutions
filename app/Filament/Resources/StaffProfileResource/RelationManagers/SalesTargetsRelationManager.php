<?php

namespace App\Filament\Resources\StaffProfileResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SalesTargetsRelationManager extends RelationManager
{
    protected static string $relationship = 'salesTargets';

    protected static ?string $title = 'Monthly Sales Targets';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('target_month')->default(now()->format('Y-m'))->required(),
            Forms\Components\TextInput::make('target_lots_count')->numeric()->default(2)->required(),
            Forms\Components\TextInput::make('target_sales_value')->numeric()->prefix('Rs.')->default(0)->required(),
            Forms\Components\TextInput::make('target_brokerage_revenue')->numeric()->prefix('Rs.')->default(0),
            Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('target_month')->weight('bold'),
                Tables\Columns\TextColumn::make('target_lots_count')->label('Lots Target'),
                Tables\Columns\TextColumn::make('target_sales_value')->label('Land Sales Target')->money('LKR'),
                Tables\Columns\TextColumn::make('target_brokerage_revenue')->label('Brokerage Target')->money('LKR'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
