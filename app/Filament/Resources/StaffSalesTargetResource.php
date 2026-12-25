<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\HR;
use App\Filament\Resources\StaffSalesTargetResource\Pages;
use App\Models\StaffSalesTarget;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StaffSalesTargetResource extends Resource
{
    protected static ?string $model = StaffSalesTarget::class;

    protected static ?string $cluster = HR::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Sales Targets';

    protected static ?int $navigationSort = 5;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts', 'Accounts Manager', 'Branch Manager']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('staff_profile_id')
                ->label('Sales / Project Officer')
                ->relationship('staffProfile', 'full_name')
                ->searchable()
                ->preload()
                ->required(),
            Forms\Components\TextInput::make('target_month')->default(now()->format('Y-m'))->required(),
            Forms\Components\TextInput::make('target_lots_count')->numeric()->integer()->default(2)->required(),
            Forms\Components\TextInput::make('target_sales_value')->numeric()->prefix('Rs.')->default(0)->required(),
            Forms\Components\TextInput::make('target_brokerage_revenue')->numeric()->prefix('Rs.')->default(0),
            Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staffProfile.full_name')->label('Officer')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('target_month')->label('Month')->sortable(),
                Tables\Columns\TextColumn::make('target_lots_count')->label('Lots Target'),
                Tables\Columns\TextColumn::make('target_sales_value')->label('Sales Target')->money('LKR'),
                Tables\Columns\TextColumn::make('target_brokerage_revenue')->label('Brokerage Target')->money('LKR'),
            ])
            ->defaultSort('target_month', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageStaffSalesTargets::route('/')];
    }
}
