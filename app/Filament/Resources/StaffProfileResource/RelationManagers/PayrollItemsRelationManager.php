<?php

namespace App\Filament\Resources\StaffProfileResource\RelationManagers;

use App\Models\PayrollItem;
use App\Services\PayslipPdfService;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PayrollItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'payrollItems';

    protected static ?string $title = 'Monthly Payslips';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('payrollRun.payroll_month')->label('Month')->weight('bold'),
                Tables\Columns\TextColumn::make('gross_earnings')->label('Gross')->money('LKR'),
                Tables\Columns\TextColumn::make('employee_epf_amount')->label('Emp EPF (8%)')->money('LKR'),
                Tables\Columns\TextColumn::make('net_salary')->label('Net Pay')->money('LKR')->weight('bold'),
                Tables\Columns\TextColumn::make('payment_status')->badge(),
            ])
            ->actions([
                Tables\Actions\Action::make('download_payslip')
                    ->label('Download Payslip PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->action(fn (PayrollItem $record) => PayslipPdfService::download($record)),
            ]);
    }
}
