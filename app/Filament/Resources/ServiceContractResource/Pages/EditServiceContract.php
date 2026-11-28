<?php

namespace App\Filament\Resources\ServiceContractResource\Pages;

use App\Filament\Resources\ServiceContractResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditServiceContract extends EditRecord
{
    protected static string $resource = ServiceContractResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\ViewAction::make(), Actions\DeleteAction::make()];
    }
}
