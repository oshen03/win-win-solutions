<?php

namespace App\Filament\Resources\StaffProfileResource\RelationManagers;

use App\Filament\Resources\StaffSalaryAdvanceResource;
use App\Models\StaffProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class SalaryAdvancesRelationManager extends RelationManager
{
    protected static string $relationship = 'salaryAdvances';

    protected static ?string $title = 'Salary Advances & Recoveries';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\DatePicker::make('advance_date')
                ->label('Advance Date')
                ->default(now())
                ->required(),
            Forms\Components\TextInput::make('amount')
                ->label('Advance Amount')
                ->numeric()
                ->minValue(1)
                ->prefix('Rs.')
                ->placeholder('e.g. 25000')
                ->required()
                ->live(onBlur: true)
                ->helperText(fn (Get $get): ?HtmlString => StaffSalaryAdvanceResource::buildAdvanceWarningHelper(
                    $this->getOwnerRecord() instanceof StaffProfile ? $this->getOwnerRecord() : null,
                    $get('amount'),
                )),
            Forms\Components\TextInput::make('deduct_in_month')
                ->label('Recover in Month (YYYY-MM)')
                ->placeholder(fn (): string => now()->addMonthNoOverflow()->format('Y-m'))
                ->default(fn (): string => now()->addMonthNoOverflow()->format('Y-m'))
                ->regex('/^\d{4}-(0[1-9]|1[0-2])$/')
                ->required(),
            Forms\Components\Textarea::make('reason')
                ->label('Reason')
                ->placeholder('Purpose of salary advance')
                ->required()
                ->columnSpanFull(),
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
