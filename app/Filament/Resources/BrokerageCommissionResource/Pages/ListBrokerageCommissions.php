<?php

namespace App\Filament\Resources\BrokerageCommissionResource\Pages;

use App\Filament\Resources\BrokerageCommissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBrokerageCommissions extends ListRecords
{
    protected static string $resource = BrokerageCommissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Record Commission'),
        ];
    }
}
