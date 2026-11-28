<?php

namespace App\Filament\Resources\BoqRateItemResource\Pages;

use App\Filament\Resources\BoqRateItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageBoqRateItems extends ManageRecords
{
    protected static string $resource = BoqRateItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Add BOQ Rate Item'),
        ];
    }
}
