<?php

namespace App\Filament\Resources\BrokerageInspectionResource\Pages;

use App\Filament\Resources\BrokerageInspectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBrokerageInspection extends EditRecord
{
    protected static string $resource = BrokerageInspectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
