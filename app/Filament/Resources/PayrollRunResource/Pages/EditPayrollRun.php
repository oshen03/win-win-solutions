<?php

namespace App\Filament\Resources\PayrollRunResource\Pages;

use App\Filament\Resources\PayrollRunResource;
use App\Services\PayrollService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditPayrollRun extends EditRecord
{
    protected static string $resource = PayrollRunResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('approve_post')
                ->label('Approve & Post to Accounts')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn (): bool => $this->getRecord()->status !== 'Paid')
                ->requiresConfirmation()
                ->action(function (): void {
                    $voucher = app(PayrollService::class)->approveAndPostPayroll($this->getRecord(), auth()->user());
                    Notification::make()->title("Posted Voucher {$voucher->voucher_no}")->success()->send();
                    $this->refreshFormData(['status']);
                }),
            Actions\ViewAction::make(),
        ];
    }
}
