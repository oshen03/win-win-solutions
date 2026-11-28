<?php

namespace App\Filament\Resources\ServiceContractResource\Pages;

use App\Filament\Resources\ServiceContractResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewServiceContract extends ViewRecord
{
    protected static string $resource = ServiceContractResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\EditAction::make()];
    }
}
