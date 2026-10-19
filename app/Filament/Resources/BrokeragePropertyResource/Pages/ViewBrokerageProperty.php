<?php

namespace App\Filament\Resources\BrokeragePropertyResource\Pages;

use App\Filament\Resources\BrokeragePropertyResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBrokerageProperty extends ViewRecord
{
    protected static string $resource = BrokeragePropertyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
