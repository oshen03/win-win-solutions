<?php

namespace App\Filament\Resources\DeedTypeResource\Pages;

use App\Filament\Resources\DeedTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDeedTypes extends ManageRecords
{
    protected static string $resource = DeedTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
