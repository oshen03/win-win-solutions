<?php

namespace App\Filament\Resources\ServiceContractResource\Pages;

use App\Filament\Resources\ServiceContractResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListServiceContracts extends ListRecords
{
    protected static string $resource = ServiceContractResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('New Service Contract')];
    }
}
