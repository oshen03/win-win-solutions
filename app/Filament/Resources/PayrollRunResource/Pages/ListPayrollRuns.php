<?php

namespace App\Filament\Resources\PayrollRunResource\Pages;

use App\Filament\Resources\PayrollRunResource;
use App\Models\Branch;
use App\Services\PayrollService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListPayrollRuns extends ListRecords
{
    protected static string $resource = PayrollRunResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generate_payroll')
                ->label('Generate Monthly Payroll')
                ->icon('heroicon-o-calculator')
                ->color('primary')
                ->form([
                    Forms\Components\TextInput::make('payroll_month')
                        ->label('Payroll Month (YYYY-MM)')
                        ->default(now()->format('Y-m'))
                        ->required(),
                    Forms\Components\Select::make('branch_id')
                        ->label('Filter Branch (Optional)')
                        ->options(fn (): array => Branch::where('is_active', true)->pluck('name', 'id')->all())
                        ->searchable(),
                    Forms\Components\Toggle::make('include_commissions')
                        ->label('Include Approved Brokerage Commissions')
                        ->default(true),
                ])
                ->action(function (array $data): void {
                    $run = app(PayrollService::class)->generateMonthlyPayroll(
                        (string) $data['payroll_month'],
                        auth()->user(),
                        ! empty($data['branch_id']) ? (int) $data['branch_id'] : null,
                        (bool) ($data['include_commissions'] ?? true)
                    );
                    Notification::make()
                        ->title("Generated Payroll {$run->run_code}")
                        ->body('Total Net Pay: Rs. ' . number_format((float) $run->total_net_salary, 2))
                        ->success()
                        ->send();
                }),
        ];
    }
}
