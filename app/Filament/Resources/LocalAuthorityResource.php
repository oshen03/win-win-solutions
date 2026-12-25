<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Configurations;
use App\Filament\Resources\LocalAuthorityResource\Pages;
use App\Models\LocalAuthority;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LocalAuthorityResource extends Resource
{
    protected static ?string $model = LocalAuthority::class;

    protected static ?string $cluster = Configurations::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Local Authority Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('district_id')
                            ->relationship('district', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->options([
                                'Municipal Council' => 'Municipal Council',
                                'Urban Council' => 'Urban Council',
                                'Pradeshiya Sabha' => 'Pradeshiya Sabha',
                            ])
                            ->default('Pradeshiya Sabha')
                            ->required(),
                        Forms\Components\TextInput::make('name')->required()->columnSpanFull(),
                        Forms\Components\Toggle::make('is_active')->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable()->weight('bold'),
                Tables\Columns\TextColumn::make('district.name')->label('District')->searchable()->sortable(),
                Tables\Columns\BadgeColumn::make('type'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('district_id')->label('District')->relationship('district', 'name'),
                Tables\Filters\SelectFilter::make('type')->options([
                    'Municipal Council' => 'Municipal Council',
                    'Urban Council' => 'Urban Council',
                    'Pradeshiya Sabha' => 'Pradeshiya Sabha',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageLocalAuthorities::route('/'),
        ];
    }
}
