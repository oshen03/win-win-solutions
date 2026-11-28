<?php

namespace App\Filament\Resources\ProjectCostCategoryResource\RelationManagers;

use App\Models\ProjectCostTemplateItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class TemplateItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'templateItems';

    protected static ?string $title = 'Cost Line Item Templates';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->required()->maxLength(255),
                Forms\Components\Select::make('calculation_basis')
                    ->options(ProjectCostTemplateItem::CALCULATION_BASES)
                    ->default('fixed')
                    ->required(),
                Forms\Components\TextInput::make('default_rate_pct')
                    ->label('Default Rate (%)')
                    ->numeric()
                    ->suffix('%'),
                Forms\Components\TextInput::make('default_amount')
                    ->label('Default Amount (LKR)')
                    ->numeric()
                    ->prefix('Rs.')
                    ->default(0),
                Forms\Components\TextInput::make('sort_order')->numeric()->integer()->default(10),
                Forms\Components\Toggle::make('is_active')->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->weight('bold'),
                Tables\Columns\BadgeColumn::make('calculation_basis')
                    ->formatStateUsing(fn (?string $state): string => ProjectCostTemplateItem::CALCULATION_BASES[$state] ?? (string) $state),
                Tables\Columns\TextColumn::make('default_rate_pct')->suffix('%')->placeholder('—'),
                Tables\Columns\TextColumn::make('default_amount')->money('LKR'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
