<?php

namespace App\Filament\Resources\StaffProfileResource\RelationManagers;

use App\Models\StaffLeave;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class LeavesRelationManager extends RelationManager
{
    protected static string $relationship = 'leaves';

    protected static ?string $title = 'Leave Applications & History';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('leave_type')
                ->label('Leave Type')
                ->options(StaffLeave::LEAVE_TYPES)
                ->default('Annual')
                ->required(),
            Forms\Components\DatePicker::make('start_date')
                ->label('Start Date')
                ->required()
                ->live(),
            Forms\Components\DatePicker::make('end_date')
                ->label('End Date')
                ->required()
                ->minDate(fn (Get $get) => $get('start_date') ?: null)
                ->afterOrEqual('start_date')
                ->validationMessages([
                    'after_or_equal' => 'End date must be on or after the start date.',
                ]),
            Forms\Components\TextInput::make('days_count')
                ->label('Number of Days')
                ->numeric()
                ->step(0.5)
                ->minValue(0.5)
                ->default(1.0)
                ->required(),
            Forms\Components\Textarea::make('reason')
                ->label('Reason')
                ->placeholder('Brief reason for leave request')
                ->required()
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('leave_type')->badge(),
                Tables\Columns\TextColumn::make('start_date')->date('d M Y'),
                Tables\Columns\TextColumn::make('end_date')->date('d M Y'),
                Tables\Columns\TextColumn::make('days_count')->label('Days'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make()]);
    }
}
