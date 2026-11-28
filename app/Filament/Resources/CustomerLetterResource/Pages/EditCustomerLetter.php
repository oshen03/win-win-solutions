<?php

namespace App\Filament\Resources\CustomerLetterResource\Pages;

use App\Filament\Resources\CustomerLetterResource;
use App\Services\CustomerLetterPdfService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustomerLetter extends EditRecord
{
    protected static string $resource = CustomerLetterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('preview_print_pdf')
                ->label('Preview & Print PDF')
                ->icon('heroicon-o-printer')
                ->color('danger')
                ->action(fn () => CustomerLetterPdfService::streamDownload($this->record)),
            Actions\DeleteAction::make(),
        ];
    }
}
