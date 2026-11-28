<?php

namespace App\Filament\Resources\PropertyAdResource\Pages;

use App\Filament\Resources\PropertyAdResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPropertyAds extends ListRecords
{
    protected static string $resource = PropertyAdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('New Artwork / Flyer Ad'),
        ];
    }
}
