<?php

namespace App\Filament\Resources\ServiceContractResource\RelationManagers;

use App\Models\DailySiteLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DailySiteLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'dailySiteLogs';

    protected static ?string $title = 'Daily Site Engineer Logs';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('log_date')->default(now())->required(),
                Forms\Components\Select::make('weather')->options(DailySiteLog::WEATHERS)->default('Clear')->required(),
                Forms\Components\TextInput::make('skilled_labour_count')->numeric()->default(0),
                Forms\Components\TextInput::make('unskilled_labour_count')->numeric()->default(0),
                Forms\Components\TextInput::make('reported_progress_pct')->numeric()->suffix('%'),
                Forms\Components\Hidden::make('logged_by_id')->default(fn () => auth()->id()),
                Forms\Components\Textarea::make('work_completed')->required()->rows(2)->columnSpanFull(),
                Forms\Components\Textarea::make('issues_or_delays')->rows(2)->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('log_date')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('weather')->badge(),
                Tables\Columns\TextColumn::make('skilled_labour_count')->label('Skilled'),
                Tables\Columns\TextColumn::make('unskilled_labour_count')->label('Unskilled'),
                Tables\Columns\TextColumn::make('reported_progress_pct')->label('Progress %')->suffix('%'),
                Tables\Columns\TextColumn::make('work_completed')->limit(45),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\ViewAction::make()]);
    }
}
