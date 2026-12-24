<?php

namespace App\Filament\Resources\CustomerLetterResource\Pages;

use App\Filament\Resources\CustomerLetterResource;
use App\Models\ProjectReservation;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomerLetter extends CreateRecord
{
    protected static string $resource = CustomerLetterResource::class;

    public function mount(): void
    {
        parent::mount();

        if ($reservationId = request()->integer('reservation_id')) {
            if ($res = ProjectReservation::find($reservationId)) {
                $this->form->fill(array_merge($this->data ?? [], [
                    'reservation_id' => $res->id,
                    'customer_id' => $res->customer_id,
                ]));
            }
        }
    }
}
