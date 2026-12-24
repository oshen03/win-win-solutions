<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\ProjectResource\Pages\ListProjects;
use App\Filament\Resources\ProjectResource\Pages\ViewProject;
use App\Models\ExpenseVoucher;
use App\Models\LandOwner;
use App\Models\Project;
use App\Models\ProjectLot;
use App\Models\ProjectOwnerPayment;
use App\Models\User;
use App\Services\OwnerPaymentService;
use App\Services\ProjectFinancialCalculator;
use App\Services\ProjectWorkflowService;
use DomainException;
use Livewire\Livewire;
use Tests\TestCase;

class Phase4ProjectWorkspaceAndOwnerPaymentsTest extends TestCase
{
    public function test_legacy_status_maps_cleanly_to_lifecycle_stages(): void
    {
        $this->assertSame('Land_Found', Project::stageFromLegacyStatus('Draft'));
        $this->assertSame('Feasibility', Project::stageFromLegacyStatus('Feasibility_Pending'));
        $this->assertSame('Approval', Project::stageFromLegacyStatus('Pending Approval'));
        $this->assertSame('Buying_Land', Project::stageFromLegacyStatus('Approved'));
        $this->assertSame('Developing', Project::stageFromLegacyStatus('In Development'));
        $this->assertSame('Selling', Project::stageFromLegacyStatus('Selling'));
        $this->assertSame('Closed', Project::stageFromLegacyStatus('Completed'));

        // Seeded active projects were cleanly migrated
        $seeded = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $this->assertSame('Selling', $seeded->lifecycle_stage);
    }

    public function test_project_stage_progression_owner_payment_co_owner_split_and_auto_expense_voucher(): void
    {
        $director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($director);

        $code = 'PRJ-P4-' . random_int(1000, 9999);
        $project = Project::create([
            'name' => 'Phase 4 Stage Workspace Estate',
            'code' => $code,
            'branch' => 'Kegalle',
            'location' => 'Mawanella, Kegalle',
            'district' => 'Kegalle',
            'extent_acres' => 1,
            'extent_roods' => 0,
            'extent_perches' => 0,
            'total_land_price' => 10000000,
            'status' => 'Draft',
        ]);

        $ownerA = LandOwner::create(['name' => 'Co-Owner Alpha', 'nic' => '771112223V', 'phone' => '0771112223']);
        $ownerB = LandOwner::create(['name' => 'Co-Owner Beta', 'nic' => '784445556V', 'phone' => '0774445556']);
        $project->projectLandOwners()->create(['land_owner_id' => $ownerA->id, 'ownership_share_pct' => 60]);
        $project->projectLandOwners()->create(['land_owner_id' => $ownerB->id, 'ownership_share_pct' => 40]);

        $workflow = app(ProjectWorkflowService::class);
        $ownerPayments = app(OwnerPaymentService::class);

        try {
            // Stage 1 -> Stage 2 (Feasibility)
            $this->assertSame('Land_Found', $project->lifecycle_stage);
            $project = $workflow->advanceStage($project, $director);
            $this->assertSame('Feasibility', $project->lifecycle_stage);

            // Load cost template & set selling price so Stage 2 checklist passes
            ProjectFinancialCalculator::loadCostTemplateForProject($project);
            $project->update(['avg_selling_price_per_perch' => 150000]);
            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project->fresh());

            // Stage 2 -> Stage 3 (Approval)
            $project = $workflow->advanceStage($project->fresh(), $director);
            $this->assertSame('Approval', $project->lifecycle_stage);

            // Cannot advance Stage 3 without Director Final Approval
            try {
                $workflow->advanceStage($project, $director);
                $this->fail('Expected DomainException before Director Approval');
            } catch (DomainException $e) {
                $this->assertStringContainsString('Director', $e->getMessage());
            }

            // Director grants Final Approval -> automatically enters Stage 4 (Buy the Land)
            $project = $workflow->grantDirectorFinalApproval($project, 'Approved for purchase', $director);
            $this->assertSame('Buying_Land', $project->lifecycle_stage);
            $this->assertSame('Director Approved', $project->approval_stage);

            // Stage 4: Schedule a Rs. 5,000,000 tranche -> auto-splits 60% (3M) and 40% (2M)
            $tranches = $ownerPayments->createStagedTranche($project, 'Agreement Advance', 5000000, now()->toDateString());
            $this->assertCount(2, $tranches);

            $payA = $tranches->firstWhere('owner_name', 'Co-Owner Alpha');
            $payB = $tranches->firstWhere('owner_name', 'Co-Owner Beta');
            $this->assertEquals(3000000.0, (float) $payA->amount);
            $this->assertEquals(2000000.0, (float) $payB->amount);

            // Disburse Co-Owner Alpha -> auto-creates & links Paid ExpenseVoucher to the project
            $voucher = $ownerPayments->disburse($payA, $director, 'Bank_Transfer', 'SLIP-P4-001');
            $this->assertSame('Paid', $voucher->status);
            $this->assertSame($project->id, $voucher->project_id);
            $this->assertEquals(3000000.0, (float) $voucher->amount);
            $this->assertSame('Disbursed', $payA->fresh()->status);
            $this->assertSame($voucher->id, $payA->fresh()->expense_voucher_id);

            // Enter deed number -> advance Stage 4 -> Stage 5 (Develop)
            $project->update(['deed_number' => 'DEED-P4-778']);
            $project = $workflow->advanceStage($project->fresh(), $director);
            $this->assertSame('Developing', $project->lifecycle_stage);

            // Add a subdivided lot -> advance Stage 5 -> Stage 6 (Selling)
            $lot = ProjectLot::create([
                'project_id' => $project->id,
                'lot_number' => 'Lot P4-01',
                'lot_extent' => 15,
                'perch_price' => 150000,
                'total_price' => 2250000,
                'status' => 'Available',
            ]);

            $project = $workflow->advanceStage($project->fresh(), $director);
            $this->assertSame('Selling', $project->lifecycle_stage);

            // Stage Workspace & Stage Board Tabs render cleanly
            Livewire::test(ListProjects::class)->assertSuccessful();
            Livewire::test(ViewProject::class, ['record' => $project->getRouteKey()])
                ->assertSuccessful()
                ->assertSee('Visual Lot Grid')
                ->assertSee('Lot P4-01')
                ->assertSee('Sell This Lot');
        } finally {
            $voucherIds = ProjectOwnerPayment::where('project_id', $project->id)->pluck('expense_voucher_id')->filter();
            ProjectOwnerPayment::where('project_id', $project->id)->delete();
            ExpenseVoucher::whereIn('id', $voucherIds)->forceDelete();
            ProjectLot::where('project_id', $project->id)->delete();
            $project->costItems()->delete();
            $project->projectLandOwners()->delete();
            $project->forceDelete();
            $ownerA->delete();
            $ownerB->delete();
        }
    }
}
