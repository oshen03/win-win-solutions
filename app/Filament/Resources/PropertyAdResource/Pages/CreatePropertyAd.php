<?php

namespace App\Filament\Resources\PropertyAdResource\Pages;

use App\Filament\Resources\PropertyAdResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePropertyAd extends CreateRecord
{
    protected static string $resource = PropertyAdResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
