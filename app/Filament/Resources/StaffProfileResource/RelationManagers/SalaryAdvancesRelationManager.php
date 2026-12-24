<?php

namespace App\Filament\Resources\StaffProfileResource\RelationManagers;

use App\Models\StaffSalaryAdvance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SalaryAdvancesRelationManager extends RelationManager
{
    protected static string $relationship = 'salaryAdvances';

    protected static ?string $title = 'Salary Advances & Recoveries';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\DatePicker::make('advance_date')->default(now())->required(),
            Forms\Components\TextInput::make('amount')->numeric()->prefix('Rs.')->required(),
            Forms\Components\TextInput::make('deduct_in_month')->default(now()->format('Y-m'))->required(),
            Forms\Components\Textarea::make('reason')->required()->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('advance_date')->date('d M Y'),
                Tables\Columns\TextColumn::make('amount')->money('LKR'),
                Tables\Columns\TextColumn::make('deduct_in_month')->label('Recover Month'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make()]);
    }
}
