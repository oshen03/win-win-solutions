<?php

namespace App\Filament\Resources\BrokerageInspectionResource\Pages;

use App\Filament\Resources\BrokerageInspectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBrokerageInspection extends CreateRecord
{
    protected static string $resource = BrokerageInspectionResource::class;

    public function mount(): void
    {
        parent::mount();

        $prefill = array_filter([
            'lead_id' => request()->integer('lead_id') ?: null,
            'property_id' => request()->integer('property_id') ?: null,
        ]);

        if (! empty($prefill)) {
            $this->form->fill(array_merge($this->data ?? [], $prefill));
        }
    }
}
