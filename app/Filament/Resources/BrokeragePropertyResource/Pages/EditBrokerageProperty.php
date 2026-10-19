<?php

namespace App\Filament\Resources\BrokeragePropertyResource\Pages;

use App\Filament\Resources\BrokeragePropertyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBrokerageProperty extends EditRecord
{
    protected static string $resource = BrokeragePropertyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
