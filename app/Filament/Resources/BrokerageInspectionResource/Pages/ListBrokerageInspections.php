<?php

namespace App\Filament\Resources\BrokerageInspectionResource\Pages;

use App\Filament\Resources\BrokerageInspectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBrokerageInspections extends ListRecords
{
    protected static string $resource = BrokerageInspectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Schedule Site Visit'),
        ];
    }
}
