<?php

namespace App\Filament\Resources\BlockOutPlanResource\Pages;

use App\Filament\Resources\BlockOutPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBlockOutPlans extends ListRecords
{
    protected static string $resource = BlockOutPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('New Block-Out Plan'),
        ];
    }
}
