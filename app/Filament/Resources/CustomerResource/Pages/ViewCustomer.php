<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\Filament\Pages\TakePaymentPage;
use App\Filament\Resources\CustomerResource;
use App\Filament\Resources\PaymentReceiptResource;
use App\Filament\Resources\ProjectReservationResource;
use App\Models\Customer;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Hash;

class ViewCustomer extends ViewRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('new_sale')
                ->label('New Sale')
                ->icon('heroicon-o-plus-circle')
                ->color('primary')
                ->visible(fn (): bool => ProjectReservationResource::canCreate())
                ->url(fn (): string => ProjectReservationResource::getUrl('create', [
                    'customer_id' => $this->getRecord()->getKey(),
                ])),

            Actions\Action::make('take_payment')
                ->label('Take Payment')
                ->icon('heroicon-o-banknotes')
                ->color('success')
                ->visible(fn (): bool => PaymentReceiptResource::canCreate())
                ->url(fn (): string => TakePaymentPage::getUrl([
                    'customer_id' => $this->getRecord()->getKey(),
                ])),

            Actions\Action::make('portal_access')
                ->label('Portal Access')
                ->icon('heroicon-o-shield-check')
                ->color('info')
                ->form(fn (): array => [
                    Forms\Components\Toggle::make('portal_enabled')
                        ->label('Enable Customer Portal Access')
                        ->default((bool) $this->getRecord()->portal_enabled),
                    Forms\Components\TextInput::make('portal_password')
                        ->label('New / Temporary Password')
                        ->password()
                        ->revealable()
                        ->minLength(6),
                ])
                ->action(function (array $data): void {
                    /** @var Customer $record */
                    $record = $this->getRecord();
                    $updates = ['portal_enabled' => (bool) ($data['portal_enabled'] ?? false)];
                    if (! empty($data['portal_password'])) {
                        $updates['portal_password'] = Hash::make((string) $data['portal_password']);
                    }
                    $record->update($updates);
                    Notification::make()->title('Customer Portal Access Updated')->success()->send();
                }),

            Actions\EditAction::make(),
        ];
    }
}
