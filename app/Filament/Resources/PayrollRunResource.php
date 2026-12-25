<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\HR;
use App\Filament\Resources\PayrollRunResource\Pages;
use App\Filament\Resources\PayrollRunResource\RelationManagers;
use App\Models\PayrollRun;
use App\Services\PayrollService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PayrollRunResource extends Resource
{
    protected static ?string $model = PayrollRun::class;

    protected static ?string $cluster = HR::class;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $navigationLabel = 'Monthly Payroll & EPF/ETF';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts', 'Accounts Manager']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Payroll Run Summary')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('run_code')->disabled(),
                        Forms\Components\TextInput::make('payroll_month')->disabled(),
                        Forms\Components\Select::make('status')->options(PayrollRun::STATUSES)->required(),
                        Forms\Components\TextInput::make('total_net_salary')->prefix('Rs.')->disabled(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('run_code')->label('Run Code')->searchable()->weight('bold')->sortable()->copyable(),
                Tables\Columns\TextColumn::make('payroll_month')->label('Month')->sortable(),
                Tables\Columns\TextColumn::make('branch.name')->placeholder('All Branches'),
                Tables\Columns\TextColumn::make('total_gross_salary')->label('Gross')->money('LKR'),
                Tables\Columns\TextColumn::make('total_employee_epf')->label('EPF 8%')->money('LKR'),
                Tables\Columns\TextColumn::make('total_employer_epf')->label('Emplr EPF 12%')->money('LKR'),
                Tables\Columns\TextColumn::make('total_employer_etf')->label('ETF 3%')->money('LKR'),
                Tables\Columns\TextColumn::make('total_net_salary')->label('Net Pay')->money('LKR')->weight('bold')->color('success'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('approve_post')
                    ->label('Approve & Post to Accounts')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (PayrollRun $r): bool => $r->status !== 'Paid')
                    ->requiresConfirmation()
                    ->action(function (PayrollRun $record): void {
                        $voucher = app(PayrollService::class)->approveAndPostPayroll($record, auth()->user());
                        Notification::make()
                            ->title("Payroll Posted & Voucher {$voucher->voucher_no} Created")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('export_epf_etf')
                    ->label('Export EPF/ETF CSV')
                    ->icon('heroicon-o-table-cells')
                    ->color('info')
                    ->action(function (PayrollRun $record) {
                        $csv = app(PayrollService::class)->buildEpfEtfCsv($record);

                        return response()->streamDownload(
                            fn () => print($csv),
                            "WinWin_EPF_ETF_{$record->payroll_month}.csv",
                            ['Content-Type' => 'text/csv']
                        );
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PayrollItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayrollRuns::route('/'),
            'view' => Pages\ViewPayrollRun::route('/{record}'),
            'edit' => Pages\EditPayrollRun::route('/{record}/edit'),
        ];
    }
}
