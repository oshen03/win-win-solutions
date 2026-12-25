<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Configurations;
use App\Filament\Resources\BranchResource\Pages;
use App\Models\Branch;
use App\Support\SriLankanPhone;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BranchResource extends Resource
{
    protected static ?string $model = Branch::class;

    protected static ?string $cluster = Configurations::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Branch Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('code')->required()->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('name')->required(),
                        Forms\Components\TextInput::make('phone')->tel(),
                        Forms\Components\Toggle::make('is_active')->default(true),
                        Forms\Components\Textarea::make('address')->rows(2)->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Code')->searchable()->sortable()->weight('bold')->color('primary')->copyable(),
                Tables\Columns\TextColumn::make('name')->label('Branch Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable()
                    ->copyable()
                    ->description(fn (Branch $record) => SriLankanPhone::quickActionLinksHtml($record->phone)),
                Tables\Columns\TextColumn::make('address')->label('Address')->limit(40),
                Tables\Columns\IconColumn::make('is_active')->label('Active')->boolean(),
            ])
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBranches::route('/'),
        ];
    }
}
