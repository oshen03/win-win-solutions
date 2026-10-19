<?php

namespace App\Filament\Resources\BrokeragePropertyResource\Pages;

use App\Filament\Resources\BrokeragePropertyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBrokerageProperties extends ListRecords
{
    protected static string $resource = BrokeragePropertyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('New Property Listing'),
        ];
    }
}
