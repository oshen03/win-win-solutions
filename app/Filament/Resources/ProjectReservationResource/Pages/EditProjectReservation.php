<?php

namespace App\Filament\Resources\ProjectReservationResource\Pages;

use App\Filament\Resources\ProjectReservationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProjectReservation extends EditRecord
{
    protected static string $resource = ProjectReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
