<?php

namespace Tests\Feature\Filament;

use App\Exports\ProjectFeasibilityExport;
use App\Filament\Pages\RecoveryWorkbenchPage;
use App\Filament\Resources\BrokerageCommissionResource\Pages\ListBrokerageCommissions;
use App\Filament\Resources\ChequeRegisterResource\Pages\ListChequeRegisters;
use App\Filament\Resources\ExpenseVoucherResource\Pages\ListExpenseVouchers;
use App\Filament\Resources\PaymentReceiptResource\Pages\ListPaymentReceipts;
use App\Filament\Resources\ProjectResource\Pages\ProjectFeasibilityPage;
use App\Filament\Widgets\MarketingRoiWidget;
use App\Models\BrokerageCommission;
use App\Models\BrokerageProperty;
use App\Models\ChequeRegister;
use App\Models\Customer;
use App\Models\CustomerLetter;
use App\Models\EasyPaymentSchedule;
use App\Models\ExpenseVoucher;
use App\Models\LoanRepaymentEntry;
use App\Models\PaymentReceipt;
use App\Models\Project;
use App\Models\ProjectCostItem;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use App\Models\RecoveryLog;
use App\Models\ReservationCancellation;
use App\Models\User;
use App\Services\AgreementOfSalePdfService;
use App\Services\BrokerageCommissionService;
use App\Services\CashierService;
use App\Services\PaymentReceiptPdfService;
use App\Services\ProjectFinancialCalculator;
use App\Services\ProjectReservationService;
use Livewire\Livewire;
use Tests\TestCase;

class FinancialClosureTest extends TestCase
{
    private User $director;

    protected function setUp(): void
    {
        parent::setUp();

        $this->director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($this->director);
    }

    public function test_cost_template_loading_stamp_duty_five_tab_feasibility_and_budget_variance(): void
    {
        $code = 'PRJ-FC-' . random_int(1000, 9999);
        $project = Project::create([
            'name' => 'Step 2 Financial Closure Estate',
            'code' => $code,
            'branch' => 'Kegalle',
            'extent_acres' => 1,
            'extent_roods' => 0,
            'extent_perches' => 40, // 200 perches
            'total_land_price' => 3800000,
            'avg_selling_price_per_perch' => 45000,
            'expected_outright_pct' => 70,
            'expected_bank_loan_pct' => 5,
            'expected_ep_pct' => 25,
            'land_bank_interest' => 120000,
            'bridging_interest' => 30000,
            'development_months' => 3,
            'selling_months' => 6,
            'status' => 'Draft',
        ]);

        try {
            ProjectFinancialCalculator::loadCostTemplateForProject($project);
            $project->refresh();

            $stampDutyItem = ProjectCostItem::query()
                ->where('project_id', $project->id)
                ->where('item_name', 'like', '%Stamp%')
                ->first();

            $this->assertNotNull($stampDutyItem);
            // 3% on first 100,000 (3,000) + 4% on 3,700,000 (148,000) = 151,000.00
            $this->assertEquals(151000.0, (float) $stampDutyItem->budgeted_amount);

            $legalItem = ProjectCostItem::query()
                ->where('project_id', $project->id)
                ->where('item_name', 'like', '%Legal%')
                ->first();
            $this->assertNotNull($legalItem);
            $this->assertEquals(38000.0, (float) $legalItem->budgeted_amount);

            // Create and Approve an Expense Voucher linked to the Legal fee line item
            $voucher = ExpenseVoucher::create([
                'expense_date' => now()->toDateString(),
                'project_id' => $project->id,
                'cost_category_id' => $legalItem->category_id,
                'cost_item_id' => $legalItem->id,
                'vendor_name' => 'Kegalle Notary Chambers',
                'description' => 'Notarial attestation charges',
                'amount' => 30000.00,
                'payment_method' => 'Bank_Transfer',
                'marketing_channel' => 'Facebook',
                'status' => 'Approved',
                'requested_by_id' => $this->director->id,
                'approved_by_id' => $this->director->id,
                'approved_at' => now(),
            ]);

            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project);
            $report = ProjectFinancialCalculator::buildFiveTabFeasibilityReport($project->fresh());

            $this->assertSame(30000.0, (float) $legalItem->fresh()->actual_amount);
            $this->assertGreaterThan(0, count($report['tab1_cost_estimate']));
            $this->assertCount(5, $report['tab4_financial_report']['five_year_income_table']);
            $this->assertEquals(30000.0, $report['summary']['total_actual_cost']);
            $this->assertEqualsWithDelta(
                $report['summary']['total_budgeted_cost'] - 30000.0,
                $report['summary']['total_variance_amount'],
                0.05
            );

            // Livewire 5-Tab Feasibility page & Export
            Livewire::test(ProjectFeasibilityPage::class, ['record' => $project->getRouteKey()])
                ->assertSuccessful()
                ->set('activeTab', 'tab4')
                ->assertSuccessful();

            $excelPath = (new ProjectFeasibilityExport($project->fresh()))->exportToTempFile();
            $this->assertFileExists($excelPath);
            @unlink($excelPath);

            Livewire::test(ListExpenseVouchers::class)->assertSuccessful();
            Livewire::test(MarketingRoiWidget::class)->assertSuccessful();
        } finally {
            ExpenseVoucher::where('project_id', $project->id)->forceDelete();
            $project->forceDelete();
        }
    }

    public function test_cashier_receipt_stamp_duty_lot_settlement_and_cheque_bounce_reversal(): void
    {
        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $lot = ProjectLot::create([
            'project_id' => $project->id,
            'plan_sequence' => 95,
            'lot_number' => 'Lot Cashier ' . random_int(100, 999),
            'lot_extent' => 10,
            'perch_price' => 100000,
            'status' => 'Available',
        ]);

        $customer = Customer::create([
            'full_name' => 'Cashier Test Buyer',
            'nic_or_passport' => '90' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '077' . random_int(1000000, 9999999),
            'permanent_address' => 'Kegalle Town',
        ]);

        // 10 * 100,000 = 1,000,000 base + 0% LA + 0% VAT => Net = 1,000,000, Min DP (30%) = 300,000
        $reservation = ProjectReservation::create([
            'project_id' => $project->id,
            'lot_id' => $lot->id,
            'customer_id' => $customer->id,
            'customer_name' => $customer->full_name,
            'customer_nic' => $customer->nic_or_passport,
            'customer_phone' => $customer->phone_primary,
            'land_extent' => 10,
            'perch_price' => 100000,
            'la_tax_pct' => 0,
            'vat_pct' => 0,
            'discount_amount' => 0,
            'purchase_mode' => 'Outright',
            'down_payment_pct' => 30,
            'status' => 'Pending',
        ]);

        /** @var CashierService $cashier */
        $cashier = app(CashierService::class);

        try {
            // 1. Cash receipt >= Rs. 25,000 triggers Rs. 25 stamp duty and confirms reservation
            $cashReceipt = $cashier->recordReceipt([
                'receipt_type' => 'Reservation_Deposit',
                'project_reservation_id' => $reservation->id,
                'amount' => 350000,
                'payment_method' => 'Cash',
                'received_by_id' => $this->director->id,
            ]);

            $this->assertTrue($cashReceipt->stamp_duty_applicable);
            $this->assertEquals(25.0, (float) $cashReceipt->stamp_duty_fee);
            $this->assertSame('Posted', $cashReceipt->status);
            $this->assertEquals(350000.0, (float) $reservation->fresh()->current_payment);
            $this->assertSame('Confirmed', $reservation->fresh()->status);

            // Verify PDF receipt generation
            $pdfOutput = PaymentReceiptPdfService::generate($cashReceipt)->output();
            $this->assertStringStartsWith('%PDF', $pdfOutput);

            // 2. Post-Dated Cheque stays Pending_Clearance without updating reservation balance until cleared
            $chequeReceipt = $cashier->recordReceipt([
                'receipt_type' => 'Outright_Settlement',
                'project_reservation_id' => $reservation->id,
                'amount' => 650000,
                'payment_method' => 'Cheque',
                'cheque_no' => 'CHQ-' . random_int(100000, 999999),
                'bank_name' => 'Sampath Bank',
                'branch_name' => 'Kegalle',
                'cheque_date' => now()->addDays(5)->toDateString(),
                'received_by_id' => $this->director->id,
            ]);

            $cheque = $chequeReceipt->cheques()->firstOrFail();
            $this->assertSame('Pending_Clearance', $chequeReceipt->status);
            $this->assertSame('Received', $cheque->status);
            $this->assertEquals(350000.0, (float) $reservation->fresh()->current_payment);
            $this->assertSame('Reserved', $lot->fresh()->status);

            // Clear cheque -> settles reservation & marks Lot Sold
            $cashier->clearCheque($cheque, $this->director);

            $this->assertSame('Cleared', $cheque->fresh()->status);
            $this->assertSame('Posted', $chequeReceipt->fresh()->status);
            $this->assertEquals(1000000.0, (float) $reservation->fresh()->current_payment);
            $this->assertSame('Settled', $reservation->fresh()->status);
            $this->assertSame('Sold', $lot->fresh()->status);

            // Bounce cheque -> reverses receipt and restores balance back to Rs. 350,000 & Confirmed
            $cashier->markChequeBounced($cheque->fresh(), 'Refer to Drawer', 1500.00, $this->director);

            $this->assertSame('Bounced', $cheque->fresh()->status);
            $this->assertSame('Reversed', $chequeReceipt->fresh()->status);
            $this->assertEquals(1500.0, (float) $cheque->fresh()->bank_charges);
            $this->assertEquals(350000.0, (float) $reservation->fresh()->current_payment);
            $this->assertSame('Confirmed', $reservation->fresh()->status);
            $this->assertSame('Reserved', $lot->fresh()->status);

            Livewire::test(ListPaymentReceipts::class)->assertSuccessful();
            Livewire::test(ListChequeRegisters::class)->assertSuccessful();
        } finally {
            ChequeRegister::whereIn('payment_receipt_id', PaymentReceipt::where('project_reservation_id', $reservation->id)->pluck('id'))->delete();
            PaymentReceipt::where('project_reservation_id', $reservation->id)->forceDelete();
            $reservation->delete();
            $lot->delete();
            $customer->forceDelete();
        }
    }

    public function test_discount_approval_gate_agreement_pdf_cancellation_and_resale_transfer(): void
    {
        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $lot = ProjectLot::create([
            'project_id' => $project->id,
            'plan_sequence' => 94,
            'lot_number' => 'Lot Gov ' . random_int(100, 999),
            'lot_extent' => 12,
            'perch_price' => 200000,
            'status' => 'Available',
        ]);

        $buyer1 = Customer::create([
            'full_name' => 'Governance Original Buyer',
            'nic_or_passport' => '87' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '071' . random_int(1000000, 9999999),
            'permanent_address' => 'Colombo 07',
        ]);

        $buyer2 = Customer::create([
            'full_name' => 'Resale Transferee Buyer',
            'nic_or_passport' => '93' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '072' . random_int(1000000, 9999999),
            'permanent_address' => 'Kandy Town',
        ]);

        /** @var ProjectReservationService $resService */
        $resService = app(ProjectReservationService::class);

        $reservation = ProjectReservation::create([
            'project_id' => $project->id,
            'lot_id' => $lot->id,
            'customer_id' => $buyer1->id,
            'customer_name' => $buyer1->full_name,
            'customer_nic' => $buyer1->nic_or_passport,
            'customer_phone' => $buyer1->phone_primary,
            'land_extent' => 12,
            'perch_price' => 200000,
            'la_tax_pct' => 0,
            'vat_pct' => 0,
            'discount_amount' => 100000,
            'discount_reason' => 'Prompt settlement incentive',
            'purchase_mode' => 'Outright',
            'non_refundable_deposit' => 50000,
            'down_payment_paid' => 800000,
            'current_payment' => 800000,
            'status' => 'Pending',
        ]);

        $newResId = null;

        try {
            $this->assertSame('Pending', $reservation->discount_approval_status);

            // Gate blocks marking Confirmed while discount is Pending
            $blocked = false;
            try {
                $reservation->update(['status' => 'Confirmed']);
            } catch (\DomainException) {
                $blocked = true;
            }
            $this->assertTrue($blocked, 'Pending discount must block Confirmation/Settlement');

            // Director approves discount -> Confirmation + Agreement PDF work
            $resService->approveDiscount($reservation->fresh(), $this->director);
            $reservation->refresh();
            $this->assertSame('Approved', $reservation->discount_approval_status);

            $reservation->update(['status' => 'Confirmed']);
            $agreementPdf = AgreementOfSalePdfService::generate($reservation->fresh())->output();
            $this->assertStringStartsWith('%PDF', $agreementPdf);

            // Resale transfer to buyer2
            $resale = $resService->resaleTransfer(
                $reservation->fresh(),
                $buyer2,
                25000.00,
                'Buyer relocating overseas',
                $this->director
            );

            $newResId = $resale->new_reservation_id;
            $this->assertSame('Resold', $reservation->fresh()->status);
            $this->assertEquals(775000.0, (float) $resale->net_refundable_or_transfer_amount);
            $this->assertNotNull($newResId);
            $this->assertEquals(775000.0, (float) ProjectReservation::findOrFail($newResId)->current_payment);
            $this->assertTrue(CustomerLetter::where('reservation_id', $reservation->id)->where('letter_type', 'Resale_Letter')->exists());

            // Cancel & Refund the new reservation
            $cancel = $resService->cancelAndRefund(
                ProjectReservation::findOrFail($newResId),
                50000.00,
                10000.00,
                'Mutual termination',
                $this->director
            );

            $this->assertEquals(715000.0, (float) $cancel->net_refundable_or_transfer_amount);
            $this->assertSame('Cancelled', ProjectReservation::findOrFail($newResId)->status);
            $this->assertSame('Available', $lot->fresh()->status);
        } finally {
            CustomerLetter::where('reservation_id', $reservation->id)->delete();
            ReservationCancellation::whereIn('project_reservation_id', array_filter([$reservation->id, $newResId]))->delete();
            if ($newResId) {
                ProjectReservation::whereKey($newResId)->delete();
            }
            $reservation->delete();
            $lot->delete();
            $buyer1->forceDelete();
            $buyer2->forceDelete();
        }
    }

    public function test_brokerage_commission_splits_and_recovery_workbench_aging_buckets(): void
    {
        // 1. Commission Split Generation (100% distributed according to SystemSettings)
        $property = BrokerageProperty::firstOrFail();
        $commission = BrokerageCommission::create([
            'property_id' => $property->id,
            'agent_user_id' => $this->director->id,
            'invoice_number' => 'INV-TEST-' . random_int(1000, 9999),
            'deal_value' => 10000000,
            'commission_rate_pct' => 3.0,
            'commission_amount' => 300000,
            'company_share' => 210000,
            'agent_share' => 90000,
            'status' => 'Pending',
        ]);

        // 2. Overdue Easy Payment Schedule in 61-90 Days Bucket
        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $schedule = EasyPaymentSchedule::create([
            'loan_number' => 'LN-REC-' . random_int(10000, 99999),
            'project_id' => $project->id,
            'plan_name' => 'Recovery Test Plan',
            'down_payment_pct' => 30,
            'tenure_months' => 12,
            'interest_rate_pct' => 18,
            'total_amount' => 1000000,
            'down_payment_amount' => 300000,
            'principal_amount' => 700000,
            'total_interest' => 100000,
            'monthly_rental' => 66666.67,
            'start_date' => now()->subDays(90)->toDateString(),
            'delay_interest_rate_pct' => 2.0,
            'status' => 'Active',
        ]);

        LoanRepaymentEntry::create([
            'easy_payment_schedule_id' => $schedule->id,
            'instalment_number' => 1,
            'scheduled_rental' => 66666.67,
            'scheduled_capital' => 58333.33,
            'scheduled_interest' => 8333.34,
            'due_date' => now()->subDays(75)->toDateString(), // 75 days overdue => 61-90 bucket
            'status' => 'Pending',
        ]);

        try {
            $splits = app(BrokerageCommissionService::class)->generateCommissionSplits($commission);
            $this->assertCount(4, $splits);
            $this->assertEquals(300000.0, round((float) $splits->sum('payout_amount'), 2));
            $this->assertEquals(100.0, round((float) $splits->sum('split_pct'), 2));

            Livewire::test(ListBrokerageCommissions::class)->assertSuccessful();

            $arrears = RecoveryWorkbenchPage::computeScheduleArrears($schedule);
            $this->assertSame('61-90', $arrears['bucket']);
            $this->assertGreaterThan(0, $arrears['delay_interest_accrued']);
            $this->assertEquals(66666.67, $arrears['overdue_amount']);

            $buckets = RecoveryWorkbenchPage::summarizeOverdueBuckets();
            $this->assertGreaterThanOrEqual(1, $buckets['61-90']['count']);

            Livewire::test(RecoveryWorkbenchPage::class)
                ->assertSuccessful()
                ->callTableAction('log_recovery_call', $schedule, data: [
                    'contact_method' => 'Call',
                    'outcome' => 'Promised_To_Pay',
                    'promised_amount' => 66666.67,
                    'promised_date' => now()->addDays(5)->toDateString(),
                    'next_follow_up_date' => now()->addDays(5)->toDateString(),
                    'notes' => 'Customer confirmed bank deposit next week.',
                ])
                ->assertHasNoTableActionErrors();

            $this->assertTrue(RecoveryLog::where('easy_payment_schedule_id', $schedule->id)->exists());
        } finally {
            RecoveryLog::where('easy_payment_schedule_id', $schedule->id)->delete();
            $schedule->repaymentEntries()->delete();
            $schedule->delete();
            $commission->payoutSplits()->delete();
            $commission->delete();
        }
    }
}
