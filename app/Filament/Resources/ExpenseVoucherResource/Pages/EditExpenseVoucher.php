<?php

namespace App\Filament\Resources\ExpenseVoucherResource\Pages;

use App\Filament\Resources\ExpenseVoucherResource;
use App\Services\ProjectFinancialCalculator;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExpenseVoucher extends EditRecord
{
    protected static string $resource = ExpenseVoucherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        if ($this->record->project) {
            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($this->record->project);
        }
    }
}
