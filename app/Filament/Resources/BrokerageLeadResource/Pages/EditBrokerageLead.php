<?php

namespace App\Filament\Resources\BrokerageLeadResource\Pages;

use App\Filament\Resources\BrokerageLeadResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBrokerageLead extends EditRecord
{
    protected static string $resource = BrokerageLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('convert_to_customer')
                ->label('Convert to Customer')
                ->icon('heroicon-o-user-plus')
                ->color('success')
                ->visible(fn (): bool => $this->getRecord()->customer_id === null)
                ->form(fn (): array => BrokerageLeadResource::getConvertToCustomerForm($this->getRecord()))
                ->action(function (array $data): void {
                    BrokerageLeadResource::convertLeadToCustomer($this->getRecord(), $data);
                    $this->refreshFormData(['customer_id', 'stage']);
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
