<?php

namespace App\Filament\Resources\LocalAuthorityResource\Pages;

use App\Filament\Resources\LocalAuthorityResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageLocalAuthorities extends ManageRecords
{
    protected static string $resource = LocalAuthorityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
