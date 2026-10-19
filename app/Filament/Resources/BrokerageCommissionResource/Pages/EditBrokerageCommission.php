<?php

namespace App\Filament\Resources\BrokerageCommissionResource\Pages;

use App\Filament\Resources\BrokerageCommissionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBrokerageCommission extends EditRecord
{
    protected static string $resource = BrokerageCommissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
