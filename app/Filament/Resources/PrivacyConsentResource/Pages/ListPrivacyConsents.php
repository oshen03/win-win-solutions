<?php

namespace App\Filament\Resources\PrivacyConsentResource\Pages;

use App\Filament\Resources\PrivacyConsentResource;
use Filament\Resources\Pages\ListRecords;

class ListPrivacyConsents extends ListRecords
{
    protected static string $resource = PrivacyConsentResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
