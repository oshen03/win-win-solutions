<?php

namespace Tests\Feature\Filament;

use App\Filament\Pages\CashierRentalPage;
use App\Filament\Pages\TakePaymentPage;
use App\Models\ChequeRegister;
use App\Models\Customer;
use App\Models\PaymentReceipt;
use App\Models\Project;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class Phase3TakePaymentTest extends TestCase
{
    public function test_take_payment_handles_advance_settlement_and_cheque_through_single_receipt_register(): void
    {
        $director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($director);

        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $lot = ProjectLot::create([
            'project_id' => $project->id,
            'plan_sequence' => 89,
            'lot_number' => 'Lot Pay ' . random_int(100, 999),
            'lot_extent' => 10,
            'perch_price' => 100000,
            'status' => 'Available',
        ]);

        $nic = '94' . random_int(10000000, 99999999) . 'V';
        $customer = Customer::create([
            'title' => 'Mr',
            'full_name' => 'Phase3 Unified Cashier Buyer',
            'nic_or_passport' => $nic,
            'phone_primary' => '077' . random_int(1000000, 9999999),
            'permanent_address' => 'Kegalle',
        ]);

        $sale = ProjectReservation::create([
            'project_id' => $project->id,
            'lot_id' => $lot->id,
            'customer_id' => $customer->id,
            'land_extent' => 10,
            'perch_price' => 100000,
            'la_tax_pct' => 0,
            'vat_pct' => 0,
            'discount_amount' => 0,
            'purchase_mode' => 'Outright',
            'down_payment_pct' => 30,
            'non_refundable_deposit' => 25000,
            'status' => 'Booked_Pending_Advance',
        ]);

        try {
            // 1. Search by NIC and take first advance -> Advance_Paid with official auto-numbered receipt
            $component = Livewire::test(TakePaymentPage::class)
                ->set('search', $nic)
                ->assertSee($sale->reservation_code)
                ->call('selectReservation', $sale->id)
                ->assertSet('paymentData.receipt_type', 'Reservation_Deposit')
                ->fillForm([
                    'receipt_date' => now()->toDateString(),
                    'receipt_type' => 'Reservation_Deposit',
                    'amount' => 50000,
                    'payment_method' => 'Cash',
                ], 'paymentForm')
                ->call('submitPayment');

            $receipt1Id = $component->get('lastReceiptId');
            $this->assertNotNull($receipt1Id);
            $receipt1 = PaymentReceipt::findOrFail($receipt1Id);
            $this->assertStringStartsWith('RCP-', $receipt1->receipt_no);
            $this->assertSame('Advance_Paid', $sale->fresh()->status);

            // 2. Take post-dated cheque for remaining balance -> Pending_Clearance + ChequeRegister row
            $component->fillForm([
                'receipt_date' => now()->toDateString(),
                'receipt_type' => 'Outright_Settlement',
                'amount' => 950000,
                'payment_method' => 'Cheque',
                'cheque_no' => 'CHQ-P3-' . random_int(1000, 9999),
                'bank_name' => 'Commercial Bank',
                'branch_name' => 'Kegalle',
                'cheque_date' => now()->addDays(7)->toDateString(),
            ], 'paymentForm')
                ->call('submitPayment');

            $receipt2 = PaymentReceipt::findOrFail($component->get('lastReceiptId'));
            $this->assertSame('Pending_Clearance', $receipt2->status);
            $this->assertEquals(1, $receipt2->cheques()->count());

            // 3. CashierRentalPage is strictly read-only (no manual receipt entry form)
            $this->assertFalse(method_exists(CashierRentalPage::class, 'submitPayment'));
        } finally {
            $receiptIds = PaymentReceipt::where('project_reservation_id', $sale->id)->pluck('id');
            ChequeRegister::whereIn('payment_receipt_id', $receiptIds)->delete();
            PaymentReceipt::whereIn('id', $receiptIds)->forceDelete();
            $sale->delete();
            $lot->delete();
            $customer->forceDelete();
        }
    }

    public function test_take_payment_access_enforced_by_role(): void
    {
        $cashier = User::create([
            'name' => 'P3 Cashier',
            'email' => 'p3.cashier.' . random_int(1000, 9999) . '@winwinsolutions.lk',
            'password' => Hash::make('Password@123'),
            'branch' => 'Kegalle',
            'is_active' => true,
        ]);
        $cashier->assignRole('Cashier');

        $sales = User::create([
            'name' => 'P3 Sales',
            'email' => 'p3.sales.' . random_int(1000, 9999) . '@winwinsolutions.lk',
            'password' => Hash::make('Password@123'),
            'branch' => 'Kegalle',
            'is_active' => true,
        ]);
        $sales->assignRole('Sales Officer');

        try {
            $this->actingAs($cashier)->get('/admin/take-payment')->assertOk();
            $this->flushSession();
            $this->actingAs($sales)->get('/admin/take-payment')->assertForbidden();
        } finally {
            $cashier->syncRoles([]);
            $cashier->delete();
            $sales->syncRoles([]);
            $sales->delete();
        }
    }
}
