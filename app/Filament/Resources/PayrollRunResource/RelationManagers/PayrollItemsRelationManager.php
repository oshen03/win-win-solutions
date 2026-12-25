<?php

namespace App\Filament\Resources\PayrollRunResource\RelationManagers;

use App\Models\PayrollItem;
use App\Services\PayrollService;
use App\Services\PayslipPdfService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PayrollItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Employee Salary Breakdown & Payslips';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('overtime_amount')->numeric()->prefix('Rs.')->default(0),
            Forms\Components\TextInput::make('commission_bonus')->numeric()->prefix('Rs.')->default(0),
            Forms\Components\TextInput::make('other_deductions')->numeric()->prefix('Rs.')->default(0),
            Forms\Components\Textarea::make('remarks')->rows(2)->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staffProfile.employee_code')->label('Code')->weight('bold')->copyable(),
                Tables\Columns\TextColumn::make('staffProfile.full_name')->label('Employee'),
                Tables\Columns\TextColumn::make('staffProfile.bank_account_no')
                    ->label('Bank Account No')
                    ->copyable()
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('basic_salary')->money('LKR'),
                Tables\Columns\TextColumn::make('gross_earnings')->label('Gross')->money('LKR'),
                Tables\Columns\TextColumn::make('no_pay_deduction')->label('No-Pay')->money('LKR'),
                Tables\Columns\TextColumn::make('salary_advance_deduction')->label('Advance')->money('LKR'),
                Tables\Columns\TextColumn::make('employee_epf_amount')->label('EPF 8%')->money('LKR'),
                Tables\Columns\TextColumn::make('net_salary')->label('Net Pay')->money('LKR')->weight('bold')->color('success'),
                Tables\Columns\TextColumn::make('payment_status')->badge(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(fn () => app(PayrollService::class)->recalculateRunTotals($this->getOwnerRecord())),
                Tables\Actions\Action::make('download_payslip')
                    ->label('Payslip PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->action(fn (PayrollItem $record) => PayslipPdfService::download($record)),
            ]);
    }
}
