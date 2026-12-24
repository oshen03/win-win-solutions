<?php

namespace App\Filament\Resources\DeedTransferResource\Pages;

use App\Filament\Resources\DeedTransferResource;
use App\Models\ProjectReservation;
use Filament\Resources\Pages\CreateRecord;

class CreateDeedTransfer extends CreateRecord
{
    protected static string $resource = DeedTransferResource::class;

    public function mount(): void
    {
        parent::mount();

        if ($reservationId = request()->integer('reservation_id')) {
            if ($res = ProjectReservation::find($reservationId)) {
                $this->form->fill(array_merge($this->data ?? [], [
                    'project_id' => $res->project_id,
                    'lot_id' => $res->lot_id,
                    'reservation_id' => $res->id,
                    'customer_id' => $res->customer_id,
                    'buyer_name' => $res->customer_name,
                ]));
            }
        }
    }
}
