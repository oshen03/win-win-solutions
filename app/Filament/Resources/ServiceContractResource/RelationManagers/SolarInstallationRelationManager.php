<?php

namespace App\Filament\Resources\ServiceContractResource\RelationManagers;

use App\Models\SolarInstallation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SolarInstallationRelationManager extends RelationManager
{
    protected static string $relationship = 'solarInstallation';

    protected static ?string $title = 'Solar & CEB/LECO Utility Sync';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('capacity_kw')->numeric()->suffix('kW')->required(),
                Forms\Components\Select::make('scheme')->options(SolarInstallation::SCHEMES)->default('Net_Metering')->required(),
                Forms\Components\Select::make('utility_provider')->options(SolarInstallation::PROVIDERS)->default('CEB')->required(),
                Forms\Components\TextInput::make('electricity_account_no'),
                Forms\Components\TextInput::make('inverter_brand_model'),
                Forms\Components\TextInput::make('inverter_serial_no'),
                Forms\Components\TextInput::make('panel_brand_count'),
                Forms\Components\DatePicker::make('clearance_applied_date'),
                Forms\Components\DatePicker::make('clearance_approved_date'),
                Forms\Components\DatePicker::make('installation_date'),
                Forms\Components\DatePicker::make('grid_sync_date'),
                Forms\Components\DatePicker::make('warranty_expiry_date'),
                Forms\Components\Select::make('status')->options(SolarInstallation::STATUSES)->default('Clearance_Pending')->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('capacity_kw')->suffix(' kW')->weight('bold'),
                Tables\Columns\TextColumn::make('scheme')->badge(),
                Tables\Columns\TextColumn::make('utility_provider')->badge(),
                Tables\Columns\TextColumn::make('electricity_account_no'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make()]);
    }
}
