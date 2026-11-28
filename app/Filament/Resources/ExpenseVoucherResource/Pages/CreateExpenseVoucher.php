<?php

namespace App\Filament\Resources\ExpenseVoucherResource\Pages;

use App\Filament\Resources\ExpenseVoucherResource;
use App\Services\ProjectFinancialCalculator;
use Filament\Resources\Pages\CreateRecord;

class CreateExpenseVoucher extends CreateRecord
{
    protected static string $resource = ExpenseVoucherResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['requested_by_id'] = $data['requested_by_id'] ?? auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        if ($this->record->project && in_array($this->record->status, ['Approved', 'Paid'], true)) {
            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($this->record->project);
        }
    }
}
