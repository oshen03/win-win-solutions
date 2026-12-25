<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Construction;
use App\Filament\Resources\BoqRateItemResource\Pages;
use App\Models\BoqRateItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BoqRateItemResource extends Resource
{
    protected static ?string $model = BoqRateItem::class;

    protected static ?string $cluster = Construction::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationLabel = 'BOQ Rate Library';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\Select::make('category')
                    ->options(BoqRateItem::CATEGORIES)
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Select::make('unit')
                    ->options(BoqRateItem::UNITS)
                    ->default('Nos')
                    ->required(),
                Forms\Components\TextInput::make('material_rate')
                    ->numeric()
                    ->prefix('Rs.')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Get $get, Set $set) => $set('default_unit_rate', round((float) $get('material_rate') + (float) $get('labour_rate'), 2))),
                Forms\Components\TextInput::make('labour_rate')
                    ->numeric()
                    ->prefix('Rs.')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Get $get, Set $set) => $set('default_unit_rate', round((float) $get('material_rate') + (float) $get('labour_rate'), 2))),
                Forms\Components\TextInput::make('default_unit_rate')
                    ->label('Standard Composite Rate (LKR)')
                    ->numeric()
                    ->prefix('Rs.')
                    ->required(),
                Forms\Components\Toggle::make('is_active')->default(true),
                Forms\Components\Textarea::make('description')->rows(2)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->weight('bold')->sortable()->copyable(),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => BoqRateItem::CATEGORIES[$state] ?? $state),
                Tables\Columns\TextColumn::make('name')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('unit'),
                Tables\Columns\TextColumn::make('default_unit_rate')->label('Unit Rate')->money('LKR')->weight('bold'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options(BoqRateItem::CATEGORIES),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBoqRateItems::route('/'),
        ];
    }
}
