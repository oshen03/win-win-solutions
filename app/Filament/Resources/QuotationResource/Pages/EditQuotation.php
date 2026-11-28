<?php

namespace App\Filament\Resources\QuotationResource\Pages;

use App\Filament\Resources\QuotationResource;
use App\Services\QuotationPdfService;
use App\Services\QuotationService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditQuotation extends EditRecord
{
    protected static string $resource = QuotationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('download_pdf')
                ->label('Download BOQ PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(fn () => QuotationPdfService::download($this->record)),
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        app(QuotationService::class)->recalculateTotals($this->record);
    }
}
