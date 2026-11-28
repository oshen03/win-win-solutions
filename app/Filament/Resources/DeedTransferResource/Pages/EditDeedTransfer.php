<?php

namespace App\Filament\Resources\DeedTransferResource\Pages;

use App\Filament\Resources\DeedTransferResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDeedTransfer extends EditRecord
{
    protected static string $resource = DeedTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
