<?php

namespace App\Filament\Resources\BlockOutPlanResource\Pages;

use App\Filament\Resources\BlockOutPlanResource;
use App\Services\ProjectFinancialCalculator;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBlockOutPlan extends EditRecord
{
    protected static string $resource = BlockOutPlanResource::class;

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
