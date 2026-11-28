<?php

namespace App\Filament\Resources\QuotationResource\Pages;

use App\Filament\Resources\QuotationResource;
use App\Services\QuotationService;
use Filament\Resources\Pages\CreateRecord;

class CreateQuotation extends CreateRecord
{
    protected static string $resource = QuotationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['prepared_by_id'] = $data['prepared_by_id'] ?? auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        app(QuotationService::class)->recalculateTotals($this->record);
    }
}
