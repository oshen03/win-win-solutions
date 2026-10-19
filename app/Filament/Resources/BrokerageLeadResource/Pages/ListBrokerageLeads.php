<?php

namespace App\Filament\Resources\BrokerageLeadResource\Pages;

use App\Filament\Resources\BrokerageLeadResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBrokerageLeads extends ListRecords
{
    protected static string $resource = BrokerageLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('New Client Lead'),
        ];
    }
}
