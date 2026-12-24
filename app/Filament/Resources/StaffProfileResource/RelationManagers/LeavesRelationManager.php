<?php

namespace App\Filament\Resources\StaffProfileResource\RelationManagers;

use App\Models\StaffLeave;
use Filament\Forms;
use Filament\Forms\Form;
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
            Forms\Components\Select::make('leave_type')->options(StaffLeave::LEAVE_TYPES)->required(),
            Forms\Components\DatePicker::make('start_date')->required(),
            Forms\Components\DatePicker::make('end_date')->required(),
            Forms\Components\TextInput::make('days_count')->numeric()->step(0.5)->default(1.0)->required(),
            Forms\Components\Textarea::make('reason')->required()->columnSpanFull(),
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
