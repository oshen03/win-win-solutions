<?php

namespace App\Filament\Resources\PaymentReceiptResource\Pages;

use App\Filament\Resources\PaymentReceiptResource;
use App\Models\Customer;
use App\Models\ProjectReservation;
use App\Services\CashierService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePaymentReceipt extends CreateRecord
{
    protected static string $resource = PaymentReceiptResource::class;

    public function mount(): void
    {
        parent::mount();

        $prefill = [];

        if ($reservationId = request()->integer('reservation_id')) {
            if ($res = ProjectReservation::with('customer')->find($reservationId)) {
                $prefill['project_reservation_id'] = $res->id;
                $prefill['project_id'] = $res->project_id;
                $prefill['customer_id'] = $res->customer_id;
                $prefill['payer_name'] = $res->customer_name;
                $prefill['payer_nic'] = $res->customer_nic;
                $prefill['payer_phone'] = $res->customer_phone;
                $prefill['receipt_type'] = $res->purchase_mode === 'Easy_Payment' && $res->easyPaymentSchedule()->exists()
                    ? 'EP_Rental'
                    : ($res->status === 'Booked_Pending_Advance' ? 'Reservation_Deposit' : 'Outright_Settlement');
            }
        } elseif ($customerId = request()->integer('customer_id')) {
            if ($cust = Customer::find($customerId)) {
                $prefill['customer_id'] = $cust->id;
                $prefill['payer_name'] = $cust->full_name;
                $prefill['payer_nic'] = $cust->nic_or_passport;
                $prefill['payer_phone'] = $cust->phone_primary;
            }
        }

        if (! empty($prefill)) {
            $this->form->fill(array_merge($this->data ?? [], $prefill));
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        return app(CashierService::class)->recordReceipt($data);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
