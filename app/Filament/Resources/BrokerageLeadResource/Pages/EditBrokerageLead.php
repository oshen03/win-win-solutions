<?php

namespace App\Filament\Resources\BrokerageLeadResource\Pages;

use App\Filament\Resources\BrokerageLeadResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBrokerageLead extends EditRecord
{
    protected static string $resource = BrokerageLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
