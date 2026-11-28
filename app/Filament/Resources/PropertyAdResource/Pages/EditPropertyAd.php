<?php

namespace App\Filament\Resources\PropertyAdResource\Pages;

use App\Filament\Resources\PropertyAdResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPropertyAd extends EditRecord
{
    protected static string $resource = PropertyAdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
