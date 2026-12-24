<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\CustomerResource\Pages\ViewCustomer;
use App\Filament\Resources\ProjectReservationResource\Pages\CreateProjectReservation;
use App\Filament\Resources\ProjectReservationResource\Pages\ViewProjectReservation;
use App\Models\Customer;
use App\Models\PaymentReceipt;
use App\Models\Project;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use App\Models\User;
use App\Services\CashierService;
use Livewire\Livewire;
use Tests\TestCase;

class Phase2SalesWizardAndSaleFileTest extends TestCase
{
    protected User $director;

    protected function setUp(): void
    {
        parent::setUp();
        $this->director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($this->director);
    }

    public function test_new_sale_wizard_requires_customer_allows_zero_advance_and_advances_status_on_first_receipt(): void
    {
        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $lot = ProjectLot::create([
            'project_id' => $project->id,
            'plan_sequence' => 91,
            'lot_number' => 'Lot Wiz ' . random_int(100, 999),
            'lot_extent' => 10,
            'perch_price' => 100000,
            'status' => 'Available',
        ]);

        $customer = Customer::create([
            'title' => 'Ms',
            'full_name' => 'Wizard Zero Advance Buyer',
            'nic_or_passport' => '92' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '077' . random_int(1000000, 9999999),
            'permanent_address' => 'Kandy Road, Kegalle',
        ]);

        $resCode = 'WIZ' . random_int(10000, 99999);

        try {
            // 1. Customer is required
            Livewire::test(CreateProjectReservation::class)
                ->fillForm([
                    'project_id' => $project->id,
                    'lot_id' => $lot->id,
                    'reservation_code' => $resCode,
                ])
                ->call('create')
                ->assertHasFormErrors(['customer_id' => 'required']);

            // 2. Save booking with zero advance -> Booked_Pending_Advance + 14-day expiry
            Livewire::test(CreateProjectReservation::class)
                ->fillForm([
                    'customer_id' => $customer->id,
                    'project_id' => $project->id,
                    'lot_id' => $lot->id,
                    'reservation_code' => $resCode,
                    'la_tax_pct' => 0,
                    'vat_pct' => 0,
                    'other_tax' => 0,
                    'discount_amount' => 0,
                    'purchase_mode' => 'Outright',
                    'down_payment_pct' => 30,
                    'take_advance_now' => false,
                ])
                ->call('create')
                ->assertHasNoFormErrors();

            $sale = ProjectReservation::where('reservation_code', $resCode)->firstOrFail();
            $this->assertSame('Booked_Pending_Advance', $sale->status);
            $this->assertSame($customer->full_name, $sale->customer_name);
            $this->assertSame(0.0, (float) $sale->down_payment_paid);
            $this->assertNotNull($sale->down_payment_due_date);
            $this->assertSame('Reserved', $lot->fresh()->status);

            // 3. First partial advance receipt -> automatically advances to Advance_Paid
            $firstReceipt = app(CashierService::class)->recordReceipt([
                'receipt_type' => 'Reservation_Deposit',
                'project_reservation_id' => $sale->id,
                'amount' => 25000,
                'payment_method' => 'Cash',
                'received_by_id' => $this->director->id,
            ]);

            $sale->refresh();
            $this->assertSame('Advance_Paid', $sale->status);
            $this->assertEquals(25000.0, (float) $sale->total_paid_effective);
            $this->assertEquals(975000.0, (float) $sale->balance_remaining);

            // 4. Sale File & Customer 360 render cleanly
            Livewire::test(ViewProjectReservation::class, ['record' => $sale->getRouteKey()])
                ->assertSuccessful()
                ->assertSee($sale->reservation_code)
                ->assertSee('Advance Paid');

            Livewire::test(ViewCustomer::class, ['record' => $customer->getRouteKey()])
                ->assertSuccessful()
                ->assertSee('New Sale')
                ->assertSee('Take Payment');
        } finally {
            if ($sale = ProjectReservation::where('reservation_code', $resCode)->first()) {
                PaymentReceipt::where('project_reservation_id', $sale->id)->forceDelete();
                $sale->delete();
            }
            $lot->delete();
            $customer->forceDelete();
        }
    }

    public function test_new_sale_wizard_step_4_issues_official_receipt_when_advance_taken_immediately(): void
    {
        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $lot = ProjectLot::create([
            'project_id' => $project->id,
            'plan_sequence' => 92,
            'lot_number' => 'Lot Adv ' . random_int(100, 999),
            'lot_extent' => 10,
            'perch_price' => 100000,
            'status' => 'Available',
        ]);

        $customer = Customer::create([
            'title' => 'Mr',
            'full_name' => 'Wizard Immediate Advance Buyer',
            'nic_or_passport' => '93' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '071' . random_int(1000000, 9999999),
            'permanent_address' => 'Colombo Road, Kandy',
        ]);

        $resCode = 'ADV' . random_int(10000, 99999);

        try {
            Livewire::test(CreateProjectReservation::class)
                ->fillForm([
                    'customer_id' => $customer->id,
                    'project_id' => $project->id,
                    'lot_id' => $lot->id,
                    'reservation_code' => $resCode,
                    'la_tax_pct' => 0,
                    'vat_pct' => 0,
                    'other_tax' => 0,
                    'discount_amount' => 0,
                    'purchase_mode' => 'Outright',
                    'down_payment_pct' => 30,
                    'take_advance_now' => true,
                    'advance_amount' => 50000,
                    'advance_payment_method' => 'Cash',
                ])
                ->call('create')
                ->assertHasNoFormErrors();

            $sale = ProjectReservation::where('reservation_code', $resCode)->firstOrFail();
            $receipt = PaymentReceipt::where('project_reservation_id', $sale->id)->first();

            $this->assertNotNull($receipt, 'Step 4 advance should create an official PaymentReceipt');
            $this->assertNotEmpty($receipt->receipt_no);
            $this->assertEquals(50000.0, (float) $receipt->amount);
            $this->assertSame('Advance_Paid', $sale->status);
        } finally {
            if ($sale = ProjectReservation::where('reservation_code', $resCode)->first()) {
                PaymentReceipt::where('project_reservation_id', $sale->id)->forceDelete();
                $sale->delete();
            }
            $lot->delete();
            $customer->forceDelete();
        }
    }
}
