<?php

namespace Tests\Feature\Filament;

use App\Filament\Pages\CashierRentalPage;
use App\Filament\Resources\BlockOutPlanResource\Pages\CreateBlockOutPlan;
use App\Filament\Resources\CustomerLetterResource\Pages\ListCustomerLetters;
use App\Filament\Resources\DeedTransferResource\Pages\ListDeedTransfers;
use App\Filament\Resources\ProjectReservationResource\Pages\CreateProjectReservation;
use App\Filament\Resources\ProjectReservationResource\Pages\ListProjectReservations;
use App\Filament\Resources\ProjectResource\Pages\CreateProject;
use App\Models\BlockOutPlan;
use App\Models\CustomerLetter;
use App\Models\DeedTransfer;
use App\Models\EasyPaymentSchedule;
use App\Models\LandIntroducer;
use App\Models\LandOwner;
use App\Models\LoanRepaymentEntry;
use App\Models\Project;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use App\Models\User;
use App\Services\CustomerLetterPdfService;
use App\Services\EasyPaymentCalculator;
use App\Services\ReservationPricingCalculator;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class RebsErpWorkflowsTest extends TestCase
{
    private User $director;

    protected function setUp(): void
    {
        parent::setUp();

        $this->director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($this->director);
    }

    public function test_project_extent_conversion_updates_live_for_acres_roods_perches_and_saves_owners(): void
    {
        $introducer = LandIntroducer::firstOrFail();
        $code = 'PRJ-TEST-' . random_int(1000, 9999);

        Livewire::test(CreateProject::class)
            ->fillForm([
                'name' => 'REBS Automated Test Estate',
                'code' => $code,
                'branch' => 'Kegalle',
                'introducer_id' => $introducer->id,
                'property_name_as_per_deed' => 'Test Watta',
                'district' => 'Kegalle',
                'extent_acres' => 2,
                'extent_roods' => 1,
                'extent_perches' => 15.5,
                'total_land_price' => 41550000,
                'plan_number' => 'Plan-991/2026',
                'deed_number' => 'Deed-5521',
            ])
            ->assertFormSet([
                'total_perches' => 375.5,
                'total_acres' => 2.3469,
                'acs' => 2,
                'rds' => 1,
                'pcs' => 15.5,
                'saleable_perches' => 375.5,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = Project::where('code', $code)->firstOrFail();
        $this->assertSame(375.5, (float) $created->total_perches);
        $this->assertSame(2.3469, (float) $created->total_acres);
        $this->assertSame(41550000.0, (float) $created->total_land_price);

        // Verify multi-owner pivot attachment & LandOwner persistence
        $owner = LandOwner::create([
            'name' => 'Multi Owner Test',
            'nic' => '991122334V',
            'phone' => '077 000 9988',
            'address' => 'Kegalle',
        ]);
        $created->projectLandOwners()->create([
            'land_owner_id' => $owner->id,
            'ownership_share_pct' => 100.0,
        ]);
        $this->assertCount(1, $created->landOwners()->get());

        // Cleanup test project & owner
        $created->forceDelete();
        $owner->delete();
    }

    public function test_block_out_plan_creates_lots_with_calculated_sale_prices(): void
    {
        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $planNo = 'BOP-TEST-' . random_int(100, 999);

        Livewire::test(CreateBlockOutPlan::class)
            ->fillForm([
                'project_id' => $project->id,
                'plan_number' => $planNo,
                'total_blocks' => 1,
                'salable_area_perch' => 20,
                'common_area_perch' => 2,
                'status' => 'Draft',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $plan = BlockOutPlan::where('plan_number', $planNo)->firstOrFail();
        $lot = ProjectLot::create([
            'project_id' => $project->id,
            'block_out_plan_id' => $plan->id,
            'plan_sequence' => 99,
            'lot_number' => 'Lot Test 99',
            'lot_extent' => 12.5,
            'perch_price' => 200000,
            'status' => 'Available',
        ]);

        $this->assertSame(2500000.0, (float) $lot->sale_price);
        $this->assertSame(2500000.0, (float) $lot->total_price);

        $lot->delete();
        $plan->delete();
    }

    public function test_sales_reservation_calculates_vat_la_tax_and_minimum_down_payment(): void
    {
        // Unit verification of ReservationPricingCalculator
        $pricing = ReservationPricingCalculator::calculate(
            landExtent: 20,
            perchPrice: 250000,
            laTaxPct: 1.0,
            vatPct: 15.0,
            otherTax: 25000,
            discountAmount: 100000,
            downPaymentPct: 30.0
        );

        // Base = 5,000,000; LA (1%) = 50,000; VAT (15%) = 750,000; Other = 25,000 -> Gross = 5,825,000
        // Net = 5,825,000 - 100,000 = 5,725,000; Min DP (30%) = 1,717,500
        $this->assertSame(5825000.0, $pricing['gross_selling_price']);
        $this->assertSame(5725000.0, $pricing['net_selling_price']);
        $this->assertSame(1717500.0, $pricing['minimum_down_payment']);

        // Filament Livewire wizard test using an isolated available lot
        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $lot = ProjectLot::create([
            'project_id' => $project->id,
            'plan_sequence' => 98,
            'lot_number' => 'Lot Test 98',
            'lot_extent' => 25.0,
            'perch_price' => 240000,
            'status' => 'Available',
        ]);

        $resCode = 'TST' . random_int(10000, 99999);
        $customer = \App\Models\Customer::create([
            'title' => 'Mr',
            'full_name' => 'Test Buyer Wickrama',
            'nic_or_passport' => '91' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '077 223 3445',
            'permanent_address' => 'Kegalle Town',
        ]);

        try {
            Livewire::test(CreateProjectReservation::class)
                ->fillForm([
                    'customer_id' => $customer->id,
                    'reservation_code' => $resCode,
                    'project_id' => $project->id,
                    'lot_id' => $lot->id,
                    'la_tax_pct' => 1,
                    'vat_pct' => 15,
                    'other_tax' => 0,
                    'discount_amount' => 0,
                    'purchase_mode' => 'Outright',
                    'down_payment_pct' => 30,
                ])
                ->assertFormSet([
                    'land_extent' => (float) $lot->lot_extent,
                    'perch_price' => (float) $lot->perch_price,
                ])
                ->call('create')
                ->assertHasNoFormErrors();

            $createdRes = ProjectReservation::where('reservation_code', $resCode)->firstOrFail();
            $expectedBase = (float) $lot->lot_extent * (float) $lot->perch_price;
            $expectedGross = round($expectedBase * 1.16, 2); // 1% LA + 15% VAT
            $expectedDp = round($expectedGross * 0.30, 2);

            $this->assertEqualsWithDelta($expectedGross, (float) $createdRes->gross_selling_price, 0.05);
            $this->assertEqualsWithDelta($expectedDp, (float) $createdRes->minimum_down_payment, 0.05);
            $this->assertSame('Reserved', $lot->fresh()->status);

            // Verify Outright tab renders in ListProjectReservations
            Livewire::test(ListProjectReservations::class)
                ->set('activeTab', 'outright')
                ->assertCanSeeTableRecords([$createdRes]);
        } finally {
            ProjectReservation::where('reservation_code', $resCode)->delete();
            $lot->delete();
            $customer->forceDelete();
        }
    }

    public function test_customer_letter_generation_creates_record_and_produces_downloadable_pdf(): void
    {
        Storage::fake('public');

        $reservation = ProjectReservation::where('reservation_code', 'HED00466')->firstOrFail();

        Livewire::test(ListCustomerLetters::class)
            ->callAction('generate_letter', data: [
                'reservation_id' => $reservation->id,
                'letter_type' => 'Fence_Letter',
            ])
            ->assertHasNoActionErrors();

        $letter = CustomerLetter::where('reservation_id', $reservation->id)
            ->where('letter_type', 'Fence_Letter')
            ->latest('id')
            ->firstOrFail();

        $this->assertNull($letter->printed_at);
        $this->assertNotEmpty($letter->content_payload['subject'] ?? null);

        $response = CustomerLetterPdfService::generateAndDownload($letter);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('application/pdf', $response->headers->get('content-type'));

        $letter->refresh();
        $this->assertNotNull($letter->printed_at);
        $this->assertNotNull($letter->pdf_path);
        Storage::disk('public')->assertExists($letter->pdf_path);

        $letter->delete();
    }

    public function test_deed_transfer_registry_page_renders_and_supports_exports(): void
    {
        $response = $this->get('/admin/deed-transfers');
        $response->assertOk();

        $transfer = DeedTransfer::firstOrFail();

        Livewire::test(ListDeedTransfers::class)
            ->assertCanSeeTableRecords([$transfer])
            ->callAction('export_pdf')
            ->assertFileDownloaded();

        Livewire::test(ListDeedTransfers::class)
            ->callAction('export_excel')
            ->assertFileDownloaded();
    }

    public function test_cashier_payment_updates_loan_balance_and_splits_delay_interest_and_capital(): void
    {
        $reservation = ProjectReservation::where('reservation_code', 'HED00467')->firstOrFail();
        $schedule = EasyPaymentSchedule::where('reservation_id', $reservation->id)->firstOrFail();

        // Find the earliest unpaid instalment and pay 45 days late to verify penalty + interest + capital split
        $nextEntry = $schedule->repaymentEntries()
            ->where('status', 'Pending')
            ->orderBy('instalment_number')
            ->firstOrFail();

        $initialPaidCapital = $schedule->paid_capital;
        $initialPaidInterest = $schedule->paid_interest;
        $initialBalance = $schedule->outstanding_balance;

        $paymentAmount = (float) $nextEntry->scheduled_rental + 25000.0;
        $latePayDate = $nextEntry->due_date->copy()->addDays(45);
        $receiptNo = 'RCP-TEST-' . random_int(1000, 9999);

        $result = EasyPaymentCalculator::recordPayment(
            $schedule,
            $paymentAmount,
            $latePayDate,
            $receiptNo,
            $this->director->id,
            'Feature test late rental'
        );

        $this->assertGreaterThan(0, $result['delay_interest_paid']);
        $this->assertGreaterThan(0, $result['interest_paid']);
        $this->assertGreaterThan(0, $result['capital_paid']);
        $this->assertEqualsWithDelta(
            $paymentAmount,
            $result['delay_interest_paid'] + $result['interest_paid'] + $result['capital_paid'] + $result['unallocated_surplus'],
            0.05
        );

        $schedule->refresh();
        $this->assertGreaterThan($initialPaidCapital, $schedule->paid_capital);
        $this->assertGreaterThan($initialPaidInterest, $schedule->paid_interest);
        $this->assertLessThan($initialBalance, $schedule->outstanding_balance);

        // Verify CashierRentalPage renders as read-only ledger and TakePaymentPage records unified EP receipt
        $pageResponse = $this->get('/admin/accounts/loan-accounts');
        $pageResponse->assertOk();
        $pageResponse->assertSee('Take Payment');

        $redirectResponse = $this->get('/admin/loan-accounts');
        $redirectResponse->assertRedirect('/admin/accounts/loan-accounts');

        $livewire = Livewire::test(\App\Filament\Pages\TakePaymentPage::class)
            ->call('selectReservation', $reservation->id)
            ->fillForm([
                'receipt_date' => now()->toDateString(),
                'receipt_type' => 'EP_Rental',
                'amount' => (float) $schedule->monthly_rental,
                'payment_method' => 'Cash',
                'notes' => 'Unified Take Payment EP instalment',
            ], 'paymentForm')
            ->call('submitPayment');

        $issuedReceiptId = $livewire->get('lastReceiptId');
        $this->assertNotNull($issuedReceiptId);
        $issuedReceipt = \App\Models\PaymentReceipt::findOrFail($issuedReceiptId);
        $livewireReceipt = $issuedReceipt->receipt_no;

        $this->assertDatabaseHas('loan_repayment_entries', [
            'easy_payment_schedule_id' => $schedule->id,
            'receipt_no' => $livewireReceipt,
        ]);

        // Cleanup the test payment mutations cleanly by resetting those specific test entries
        $issuedReceipt->forceDelete();
        LoanRepaymentEntry::where('easy_payment_schedule_id', $schedule->id)
            ->whereIn('receipt_no', [$receiptNo, $livewireReceipt])
            ->update([
                'paid_date' => null,
                'delay_days' => 0,
                'delay_interest_charged' => 0,
                'delay_interest_paid' => 0,
                'capital_paid' => 0,
                'interest_paid' => 0,
                'total_paid' => 0,
                'receipt_no' => null,
                'cashier_id' => null,
                'status' => 'Pending',
                'remarks' => null,
            ]);
    }

    public function test_public_api_does_not_leak_rebs_erp_nics_costs_cashier_or_daybook_data(): void
    {
        $response = $this->getJson('/api/v1/projects/PRJ-HER-001');
        $response->assertOk();

        $body = $response->getContent();

        foreach ([
            '651120334V',
            '685900112V',
            '792341890V',
            '865120987V',
            'perch_cost_price',
            'total_land_price',
            'DB-2026-119',
            'F-88/21',
            'RCP-2026-0001',
            'HED00466',
            'HED00467',
            'Mr. Nimal Bandara',
            'Mrs. Dilani Perera',
        ] as $sensitive) {
            $this->assertStringNotContainsString($sensitive, $body);
        }
    }
}
