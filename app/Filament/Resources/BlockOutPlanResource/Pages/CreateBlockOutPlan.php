<?php

namespace App\Filament\Resources\BlockOutPlanResource\Pages;

use App\Filament\Resources\BlockOutPlanResource;
use App\Services\ProjectFinancialCalculator;
use Filament\Resources\Pages\CreateRecord;

class CreateBlockOutPlan extends CreateRecord
{
    protected static string $resource = BlockOutPlanResource::class;

    protected function afterCreate(): void
    {
        if ($this->record->project) {
            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($this->record->project);
        }
    }
}
