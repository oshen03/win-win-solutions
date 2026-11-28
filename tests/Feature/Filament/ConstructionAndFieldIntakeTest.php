<?php

namespace Tests\Feature\Filament;

use App\Actions\FieldIntake\SubmitDailySiteLogAction;
use App\Actions\FieldIntake\SubmitFieldExpenseClaimAction;
use App\Actions\FieldIntake\SubmitFieldInspectionAction;
use App\Actions\FieldIntake\SubmitFieldPropertySourcingAction;
use App\Actions\FieldIntake\SubmitLandFeasibilityIntakeAction;
use App\Filament\Pages\FieldDailySiteLogPage;
use App\Filament\Pages\FieldExpenseClaimPage;
use App\Filament\Pages\FieldLandFeasibilityIntakePage;
use App\Filament\Pages\FieldPropertySourcingPage;
use App\Filament\Pages\FieldSiteInspectionPage;
use App\Filament\Resources\BoqRateItemResource\Pages\ManageBoqRateItems;
use App\Filament\Resources\QuotationResource\Pages\ListQuotations;
use App\Filament\Resources\RegulatoryApprovalResource\Pages\ListRegulatoryApprovals;
use App\Filament\Resources\ServiceContractResource\Pages\ListServiceContracts;
use App\Filament\Resources\ServiceContractResource\Pages\ViewServiceContract;
use App\Models\BoqRateItem;
use App\Models\BrokerageInspection;
use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\ChequeRegister;
use App\Models\ContractMilestone;
use App\Models\ContractVariation;
use App\Models\Customer;
use App\Models\DailySiteLog;
use App\Models\District;
use App\Models\ExpenseVoucher;
use App\Models\MaterialRequisition;
use App\Models\PaymentReceipt;
use App\Models\Project;
use App\Models\ProjectCostCategory;
use App\Models\ProjectCostItem;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\RegulatoryApproval;
use App\Models\ServiceContract;
use App\Models\SolarInstallation;
use App\Models\SubcontractorClaim;
use App\Models\User;
use App\Services\CashierService;
use App\Services\ConstructionCostingService;
use App\Services\ContractMilestoneInvoicePdfService;
use App\Services\QuotationPdfService;
use App\Services\QuotationService;
use Livewire\Livewire;
use Tests\TestCase;

class ConstructionAndFieldIntakeTest extends TestCase
{
    private User $director;

    protected function setUp(): void
    {
        parent::setUp();

        $this->director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($this->director);
    }

    public function test_boq_quotation_sscl_vat_pdf_conversion_and_milestone_cashier_cheque_flow(): void
    {
        $this->assertGreaterThanOrEqual(10, BoqRateItem::count());

        $customer = Customer::create([
            'full_name' => 'Construction Client Silva',
            'nic_or_passport' => '85' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '077' . random_int(1000000, 9999999),
            'permanent_address' => 'Peradeniya Road, Kandy',
        ]);

        /** @var QuotationService $quotationService */
        $quotationService = app(QuotationService::class);
        /** @var ConstructionCostingService $costingService */
        $costingService = app(ConstructionCostingService::class);
        /** @var CashierService $cashier */
        $cashier = app(CashierService::class);

        $quotation = Quotation::create([
            'customer_id' => $customer->id,
            'prepared_by_id' => $this->director->id,
            'vertical' => 'Residential_Construction',
            'title' => '2,000 Sq.ft Two-Storey Residence',
            'site_location' => 'Kandy',
            'quotation_date' => now()->toDateString(),
            'margin_pct' => 15.0,
            'discount_amount' => 0,
            'apply_sscl' => true,
            'apply_vat' => true,
            'status' => 'Approved',
        ]);

        $contract = null;

        try {
            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'section_name' => 'Civil Construction',
                'description' => 'Turnkey Superstructure',
                'unit' => 'Sq.ft',
                'quantity' => 100,
                'unit_rate' => 10000, // 1,000,000 subtotal
                'sort_order' => 1,
            ]);

            $quotation = $quotationService->recalculateTotals($quotation);

            // Subtotal = 1,000,000; Margin 15% = 150,000 -> Base = 1,150,000
            // SSCL 2.5% = 28,750 -> VAT base = 1,178,750 -> VAT 18% = 212,175 -> Grand = 1,390,925
            $this->assertEquals(1000000.0, (float) $quotation->subtotal);
            $this->assertEquals(150000.0, (float) $quotation->margin_amount);
            $this->assertEquals(28750.0, (float) $quotation->sscl_amount);
            $this->assertEquals(212175.0, (float) $quotation->vat_amount);
            $this->assertEquals(1390925.0, (float) $quotation->grand_total);

            $pdf = QuotationPdfService::generate($quotation)->output();
            $this->assertStringStartsWith('%PDF', $pdf);

            $contract = $quotationService->convertToContract($quotation, [
                ['stage_name' => 'Mobilization Advance', 'weight_pct' => 20.0],
                ['stage_name' => 'Roof Level Completion', 'weight_pct' => 50.0],
                ['stage_name' => 'Final Handover', 'weight_pct' => 30.0],
            ], $this->director);

            $this->assertSame('Converted', $quotation->fresh()->status);
            $this->assertCount(3, $contract->milestones);

            $milestone1 = $contract->milestones()->orderBy('sort_order')->firstOrFail();
            $costingService->issueMilestoneInvoice($milestone1);
            $milestone1->refresh();
            $this->assertNotNull($milestone1->invoice_no);
            $this->assertSame('Invoiced', $milestone1->status);

            $invoicePdf = ContractMilestoneInvoicePdfService::generate($milestone1)->output();
            $this->assertStringStartsWith('%PDF', $invoicePdf);

            // Pay Milestone 1 by Cash via CashierService -> Paid
            $netPayable1 = (float) $milestone1->net_payable;
            $cashier->recordReceipt([
                'receipt_type' => 'Contract_Milestone',
                'service_contract_id' => $contract->id,
                'contract_milestone_id' => $milestone1->id,
                'amount' => $netPayable1,
                'payment_method' => 'Cash',
                'received_by_id' => $this->director->id,
            ]);

            $this->assertSame('Paid', $milestone1->fresh()->status);
            $this->assertEquals($netPayable1, (float) $contract->fresh()->total_collected);

            // Pay Milestone 2 via Cheque -> clear -> then bounce to verify reversal
            $milestone2 = $contract->milestones()->orderBy('sort_order')->skip(1)->firstOrFail();
            $costingService->issueMilestoneInvoice($milestone2);
            $netPayable2 = (float) $milestone2->fresh()->net_payable;

            $chqReceipt = $cashier->recordReceipt([
                'receipt_type' => 'Contract_Milestone',
                'service_contract_id' => $contract->id,
                'contract_milestone_id' => $milestone2->id,
                'amount' => $netPayable2,
                'payment_method' => 'Cheque',
                'cheque_no' => 'CON-' . random_int(1000, 9999),
                'bank_name' => 'HNB',
                'cheque_date' => now()->addDays(3)->toDateString(),
                'received_by_id' => $this->director->id,
            ]);
            $chq = $chqReceipt->cheques()->firstOrFail();

            $this->assertSame('Invoiced', $milestone2->fresh()->status);
            $cashier->clearCheque($chq, $this->director);
            $this->assertSame('Paid', $milestone2->fresh()->status);

            $cashier->markChequeBounced($chq->fresh(), 'Account closed', 1000.0, $this->director);
            $this->assertSame('Invoiced', $milestone2->fresh()->status);
            $this->assertEquals(0.0, (float) $milestone2->fresh()->paid_amount);
            $this->assertEqualsWithDelta($netPayable1, (float) $contract->fresh()->total_collected, 0.05);

            // Variations, Material GRN, Subcontractor Claim, Solar, & Costing Profit
            $variation = ContractVariation::create([
                'service_contract_id' => $contract->id,
                'variation_no' => 'VO-001',
                'title' => 'Extra Boundary Retaining Wall',
                'amount' => 200000,
                'status' => 'Pending_Approval',
                'requested_by_id' => $this->director->id,
            ]);
            $costingService->approveVariation($variation, $this->director);

            $mrq = MaterialRequisition::create([
                'service_contract_id' => $contract->id,
                'requested_by_id' => $this->director->id,
                'supplier_name' => 'Tokyo Super Hardware',
                'items_json' => [
                    ['item_name' => 'Portland Cement Bags', 'unit' => 'Nos', 'qty' => 100, 'estimated_unit_cost' => 2200],
                ],
                'status' => 'Approved',
            ]);
            $costingService->markMaterialDeliveredGrn($mrq, $this->director);
            $this->assertSame('Delivered_GRN', $mrq->fresh()->status);
            $this->assertNotNull($mrq->fresh()->expense_voucher_id);

            $claim = SubcontractorClaim::create([
                'service_contract_id' => $contract->id,
                'subcontractor_name' => 'Perera Masons',
                'work_description' => 'Brickwork & Plastering Stage 1',
                'claim_date' => now()->toDateString(),
                'claimed_amount' => 180000,
                'status' => 'Submitted',
            ]);
            $costingService->certifySubcontractorClaim($claim, 175000, $this->director);
            $this->assertSame('Certified', $claim->fresh()->status);
            $this->assertNotNull($claim->fresh()->expense_voucher_id);

            SolarInstallation::create([
                'service_contract_id' => $contract->id,
                'capacity_kw' => 10.0,
                'scheme' => 'Net_Accounting',
                'utility_provider' => 'CEB',
                'status' => 'Clearance_Pending',
            ]);

            $summary = $costingService->summarizeContract($contract->fresh());
            $this->assertEqualsWithDelta(1390925.0 + 200000.0, $summary['revised_contract_value'], 0.05);
            $this->assertEqualsWithDelta(220000.0 + 175000.0, $summary['total_approved_job_costs'], 0.05);
            $this->assertEqualsWithDelta(1590925.0 - 395000.0, $summary['gross_job_profit'], 0.05);

            // Filament UI Render Checks
            Livewire::test(ManageBoqRateItems::class)->assertSuccessful();
            Livewire::test(ListQuotations::class)->assertSuccessful();
            Livewire::test(ListServiceContracts::class)->assertSuccessful();
            Livewire::test(ViewServiceContract::class, ['record' => $contract->getRouteKey()])->assertSuccessful();
        } finally {
            if ($contract) {
                $receiptIds = PaymentReceipt::where('service_contract_id', $contract->id)->pluck('id');
                ChequeRegister::whereIn('payment_receipt_id', $receiptIds)->delete();
                PaymentReceipt::where('service_contract_id', $contract->id)->forceDelete();
                MaterialRequisition::where('service_contract_id', $contract->id)->delete();
                SubcontractorClaim::where('service_contract_id', $contract->id)->delete();
                ExpenseVoucher::where('service_contract_id', $contract->id)->forceDelete();
                SolarInstallation::where('service_contract_id', $contract->id)->delete();
                ContractVariation::where('service_contract_id', $contract->id)->delete();
                ContractMilestone::where('service_contract_id', $contract->id)->delete();
                $contract->forceDelete();
            }
            $quotation->items()->delete();
            $quotation->forceDelete();
            $customer->forceDelete();
        }
    }

    public function test_regulatory_approvals_attach_to_project_and_service_contract(): void
    {
        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $customer = Customer::create([
            'full_name' => 'Regulatory Test Client',
            'nic_or_passport' => '81' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '077' . random_int(1000000, 9999999),
            'permanent_address' => 'Kegalle',
        ]);
        $contract = ServiceContract::create([
            'customer_id' => $customer->id,
            'title' => 'Regulatory Test Contract',
            'contract_value' => 500000,
            'status' => 'Mobilizing',
        ]);

        try {
            $pApproval = $project->regulatoryApprovals()->create([
                'approval_type' => 'UDA_Development_Permit',
                'authority_name' => 'UDA Sabaragamuwa',
                'application_ref_no' => 'UDA-2026-88',
                'status' => 'Submitted',
                'submitted_date' => now()->toDateString(),
            ]);

            $cApproval = $contract->regulatoryApprovals()->create([
                'approval_type' => 'CEB_Electricity_Extension',
                'authority_name' => 'CEB Kegalle Area',
                'application_ref_no' => 'CEB-2026-19',
                'status' => 'Approved',
                'cleared_date' => now()->toDateString(),
            ]);

            $this->assertTrue($project->regulatoryApprovals()->whereKey($pApproval->id)->exists());
            $this->assertTrue($contract->regulatoryApprovals()->whereKey($cApproval->id)->exists());

            Livewire::test(ListRegulatoryApprovals::class)->assertSuccessful();
        } finally {
            RegulatoryApproval::where('approvable_id', $contract->id)->where('approvable_type', ServiceContract::class)->delete();
            $project->regulatoryApprovals()->where('application_ref_no', 'UDA-2026-88')->delete();
            $contract->forceDelete();
            $customer->forceDelete();
        }
    }

    public function test_all_five_field_intake_actions_and_pages_persist_linked_erp_records(): void
    {
        $district = District::firstOrFail();
        $category = ProjectCostCategory::firstOrFail();
        $customer = Customer::create([
            'full_name' => 'Field Intake Test Client',
            'nic_or_passport' => '82' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '076' . random_int(1000000, 9999999),
            'permanent_address' => 'Galigamuwa',
        ]);

        $property = null;
        $inspection = null;
        $landProject = null;
        $contract = null;
        $siteLog = null;
        $pettyCash = null;

        try {
            // 1. Field Property Sourcing Action -> Pending_Review
            $property = app(SubmitFieldPropertySourcingAction::class)->execute([
                'seller_name' => 'Field Seller Bandaranayake',
                'seller_phone' => '0775551122',
                'seller_nic' => '791122334V',
                'title' => 'Kegalle 80 Perch Rubber & Tea Plot',
                'property_type' => 'Bare Land',
                'district' => $district->name,
                'city' => 'Mawanella',
                'extent_acres' => 0,
                'extent_roods' => 2,
                'extent_perches' => 0, // 80 perches
                'expected_net_price' => 6400000,
                'deed_type' => 'Sinnakkara',
            ], $this->director);

            $this->assertSame('Pending_Review', $property->status);
            $this->assertEquals(80.0, (float) $property->total_extent_perches);
            $this->assertSame($this->director->id, $property->field_officer_id);

            // 2. Site Visit Check-In Action -> BrokerageInspection
            $inspection = app(SubmitFieldInspectionAction::class)->execute([
                'property_id' => $property->id,
                'quick_lead_name' => 'Site Visit Buyer Fernando',
                'quick_lead_phone' => '0719988776',
                'latitude' => 7.2513,
                'longitude' => 80.3464,
                'interest_temperature' => 'Hot',
                'offered_price' => 6000000,
                'objections' => 'Needs road widening near culvert',
            ], $this->director);

            $this->assertSame('Hot', $inspection->interest_temperature);
            $this->assertSame('Negotiation', $inspection->lead?->stage);

            // 3. Land Acquisition Feasibility Intake Action -> Feasibility_Pending + 21-section Cost Template + Rs. 151k Stamp Duty
            $landProject = app(SubmitLandFeasibilityIntakeAction::class)->execute([
                'name' => 'Field Intake Proposed Estate',
                'code' => 'PRJ-INTAKE-' . random_int(100, 999),
                'branch' => 'Kegalle',
                'district_id' => $district->id,
                'location' => 'Galigamuwa',
                'road_width_ft' => 20,
                'extent_acres' => 1,
                'extent_roods' => 0,
                'extent_perches' => 0,
                'asking_purchase_price' => 3800000,
                'landowner_name' => 'Estate Owner Ratnayake',
                'introducer_name' => 'Village Introducer',
            ], $this->director);

            $this->assertSame('Feasibility_Pending', $landProject->status);
            $stampFee = ProjectCostItem::where('project_id', $landProject->id)->where('item_name', 'like', '%Stamp%')->firstOrFail();
            $this->assertEquals(151000.0, (float) $stampFee->budgeted_amount);

            // 4. Daily Site Engineer Log Action -> advances ServiceContract progress_pct
            $contract = ServiceContract::create([
                'customer_id' => $customer->id,
                'title' => 'Field Site Log Target Contract',
                'contract_value' => 1200000,
                'progress_pct' => 10,
                'status' => 'Mobilizing',
            ]);

            $siteLog = app(SubmitDailySiteLogAction::class)->execute([
                'service_contract_id' => $contract->id,
                'weather' => 'Clear',
                'skilled_labour_count' => 6,
                'unskilled_labour_count' => 8,
                'work_completed' => 'Completed foundation concrete pouring.',
                'reported_progress_pct' => 35.0,
            ], $this->director);

            $this->assertEquals(35.0, (float) $contract->fresh()->progress_pct);
            $this->assertSame('In_Progress', $contract->fresh()->status);

            // 5. Field Expense & Petty Cash Claim Action -> Pending_Approval ExpenseVoucher
            $pettyCash = app(SubmitFieldExpenseClaimAction::class)->execute([
                'service_contract_id' => $contract->id,
                'cost_category_id' => $category->id,
                'vendor_name' => 'Kegalle Timber Depot',
                'amount' => 14500,
                'description' => 'Formwork planks for plinth beam',
                'payment_method' => 'Petty_Cash',
            ], $this->director);

            $this->assertSame('Pending_Approval', $pettyCash->status);

            // Render all 5 Mobile-Friendly FieldIntake Pages
            Livewire::test(FieldPropertySourcingPage::class)->assertSuccessful();
            Livewire::test(FieldSiteInspectionPage::class)->assertSuccessful();
            Livewire::test(FieldLandFeasibilityIntakePage::class)->assertSuccessful();
            Livewire::test(FieldDailySiteLogPage::class)->assertSuccessful();
            Livewire::test(FieldExpenseClaimPage::class)->assertSuccessful();
        } finally {
            $pettyCash?->forceDelete();
            $siteLog?->delete();
            $contract?->forceDelete();
            if ($landProject) {
                $landProject->landOwners()->detach();
                $landProject->forceDelete();
            }
            $lead = $inspection?->lead;
            $inspection?->delete();
            $lead?->forceDelete();
            $property?->forceDelete();
            $customer->forceDelete();
        }
    }
}
