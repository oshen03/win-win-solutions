<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use DomainException;

class ProjectWorkflowService
{
    /**
     * Ordered canonical project lifecycle stages.
     *
     * @return list<string>
     */
    public static function orderedStages(): array
    {
        return array_keys(Project::STAGES);
    }

    /**
     * Get the next stage key, or null if already Closed.
     */
    public static function nextStage(string $currentStage): ?string
    {
        $stages = self::orderedStages();
        $index = array_search($currentStage, $stages, true);
        if ($index === false || ! isset($stages[$index + 1])) {
            return null;
        }

        return $stages[$index + 1];
    }

    /**
     * Build the readiness checklist for the project's current stage.
     *
     * @return array{ready: bool, items: list<array{label: string, passed: bool, detail: string}>}
     */
    public function stageChecklist(Project $project): array
    {
        $stage = (string) ($project->lifecycle_stage ?: Project::stageFromLegacyStatus($project->status));
        $items = [];

        switch ($stage) {
            case 'Land_Found':
                $items[] = [
                    'label' => 'Project name & location / district recorded',
                    'passed' => filled($project->name) && (filled($project->location) || filled($project->district)),
                    'detail' => $project->location ?: ($project->district ?: 'Missing location'),
                ];
                $items[] = [
                    'label' => 'Land extent entered (> 0 perches)',
                    'passed' => (float) $project->total_perches > 0,
                    'detail' => number_format((float) $project->total_perches, 2) . ' Perches',
                ];
                $items[] = [
                    'label' => 'Asking / negotiated land price entered',
                    'passed' => (float) ($project->total_land_price ?: $project->total_purchase_price) > 0,
                    'detail' => 'Rs. ' . number_format((float) ($project->total_land_price ?: $project->total_purchase_price), 0),
                ];
                break;

            case 'Feasibility':
                $costCount = $project->costItems()->count();
                $items[] = [
                    'label' => 'Cost BOQ loaded or estimated cost recorded',
                    'passed' => $costCount > 0 || (float) $project->total_estimated_cost > 0,
                    'detail' => "{$costCount} cost line(s) • Est. Rs. " . number_format((float) $project->total_estimated_cost, 0),
                ];
                $items[] = [
                    'label' => 'Projected sales or ROI calculated',
                    'passed' => (float) $project->total_projected_sales > 0 || (float) $project->avg_selling_price_per_perch > 0,
                    'detail' => 'ROI on Cost: ' . number_format((float) $project->roi_on_cost, 2) . '%',
                ];
                break;

            case 'Approval':
                $items[] = [
                    'label' => 'Director final approval granted',
                    'passed' => $project->approval_stage === 'Director Approved',
                    'detail' => 'Current sign-off: ' . ($project->approval_stage ?: 'Draft'),
                ];
                break;

            case 'Buying_Land':
                $ownerCount = $project->projectLandOwners()->count();
                $items[] = [
                    'label' => 'Land owner(s) recorded',
                    'passed' => $ownerCount > 0 || filled($project->landowner_name),
                    'detail' => $ownerCount > 0 ? "{$ownerCount} registered owner(s)" : ($project->landowner_name ?: 'None'),
                ];
                $items[] = [
                    'label' => 'Deed number recorded',
                    'passed' => filled($project->deed_number),
                    'detail' => $project->deed_number ?: 'Enter deed number before development',
                ];
                break;

            case 'Developing':
                $lotCount = $project->lots()->count();
                $pricedCount = $project->lots()->where('total_price', '>', 0)->count();
                $items[] = [
                    'label' => 'Subdivided lots created via Block-Out Plan',
                    'passed' => $lotCount > 0,
                    'detail' => "{$lotCount} lot(s) created",
                ];
                $items[] = [
                    'label' => 'All lots have selling prices set',
                    'passed' => $lotCount > 0 && $pricedCount === $lotCount,
                    'detail' => "{$pricedCount} / {$lotCount} priced",
                ];
                break;

            case 'Selling':
                $totalLots = $project->lots()->count();
                $soldLots = $project->lots()->where('status', 'Sold')->count();
                $items[] = [
                    'label' => 'Lots sold / settled',
                    'passed' => $totalLots > 0 && $soldLots === $totalLots,
                    'detail' => "{$soldLots} / {$totalLots} lots sold",
                ];
                break;

            case 'Closed':
                $items[] = [
                    'label' => 'Project closed & archived',
                    'passed' => true,
                    'detail' => 'Final P&L locked',
                ];
                break;
        }

        $ready = collect($items)->every(fn (array $item): bool => $item['passed']);

        return [
            'ready' => $ready,
            'items' => $items,
        ];
    }

    /**
     * Advance project to the next lifecycle stage after validating readiness.
     */
    public function advanceStage(Project $project, User $actor, bool $force = false): Project
    {
        $current = (string) ($project->lifecycle_stage ?: Project::stageFromLegacyStatus($project->status));
        $next = self::nextStage($current);

        if (! $next) {
            throw new DomainException('Project is already in the final Closed stage.');
        }

        if ($current === 'Approval' && $project->approval_stage !== 'Director Approved') {
            throw new DomainException('Director final approval is required before advancing to Buy the Land.');
        }

        if (! $force) {
            $checklist = $this->stageChecklist($project);
            if (! $checklist['ready']) {
                $missing = collect($checklist['items'])
                    ->where('passed', false)
                    ->pluck('label')
                    ->implode('; ');
                throw new DomainException("Complete stage checklist first: {$missing}");
            }
        }

        $project->lifecycle_stage = $next;
        $project->status = Project::legacyStatusForStage($next);
        $project->save();

        activity()
            ->performedOn($project)
            ->causedBy($actor)
            ->withProperties(['from_stage' => $current, 'to_stage' => $next])
            ->log("Project moved from {$current} to {$next}");

        return $project->fresh();
    }

    /**
     * Role-gated approval sign-off workflow (no manual approval dropdowns).
     */
    public function recordApprovalSignOff(Project $project, string $decision, ?string $comment, User $actor): Project
    {
        if ($decision === 'reject') {
            if (! $actor->hasAnyRole(['Super Admin', 'Director', 'Branch Manager', 'Manager Accounts', 'Accounts Manager'])) {
                throw new DomainException('You do not have permission to reject project approvals.');
            }

            $project->approval_stage = 'Draft';
            $project->lifecycle_stage = 'Feasibility';
            $project->status = 'Feasibility_Pending';
            $project->save();

            activity()
                ->performedOn($project)
                ->causedBy($actor)
                ->withProperties(['decision' => 'rejected', 'comment' => $comment])
                ->log('Project approval rejected and returned to Feasibility');

            return $project->fresh();
        }

        // Submit from Draft -> Assistant Manager / Accounts / Branch Manager / Director sequence
        $currentApproval = (string) ($project->approval_stage ?: 'Draft');

        if ($currentApproval === 'Draft') {
            $project->approval_stage = 'Assistant Manager';
            $project->assistant_manager_user_id = $actor->id;
            $project->assistant_manager_approved_at = now();
            $project->lifecycle_stage = 'Approval';
            $project->status = 'Pending Approval';
        } elseif ($currentApproval === 'Assistant Manager') {
            if (! $actor->hasAnyRole(['Super Admin', 'Director', 'Manager Accounts', 'Accounts Manager'])) {
                throw new DomainException('Only Manager Accounts or Director can grant Accounts Audit sign-off.');
            }
            $project->approval_stage = 'Manager Accounts';
            $project->accounts_manager_user_id = $actor->id;
            $project->accounts_manager_approved_at = now();
        } elseif ($currentApproval === 'Manager Accounts') {
            if (! $actor->hasAnyRole(['Super Admin', 'Director', 'Branch Manager'])) {
                throw new DomainException('Only Branch Manager or Director can grant Branch Manager approval.');
            }
            $project->approval_stage = 'Branch Manager';
            $project->branch_manager_user_id = $actor->id;
            $project->branch_manager_approved_at = now();
        } elseif ($currentApproval === 'Branch Manager') {
            if (! $actor->hasAnyRole(['Super Admin', 'Director'])) {
                throw new DomainException('Only a Director can grant Final Director Approval.');
            }
            $project->approval_stage = 'Director Approved';
            $project->director_approved_by = $actor->id;
            $project->director_approved_at = now();
            $project->lifecycle_stage = 'Buying_Land';
            $project->status = 'Approved';
        }

        $project->save();

        activity()
            ->performedOn($project)
            ->causedBy($actor)
            ->withProperties(['approval_stage' => $project->approval_stage, 'comment' => $comment])
            ->log("Approval sign-off: {$project->approval_stage}");

        return $project->fresh();
    }

    /**
     * Direct Director Final Approval shortcut (for Directors reviewing in Stage 3).
     */
    public function grantDirectorFinalApproval(Project $project, ?string $comment, User $actor): Project
    {
        if (! $actor->hasAnyRole(['Super Admin', 'Director'])) {
            throw new DomainException('Only a Director can grant Final Director Approval.');
        }

        $project->approval_stage = 'Director Approved';
        $project->director_approved_by = $actor->id;
        $project->director_approved_at = now();
        $project->lifecycle_stage = 'Buying_Land';
        $project->status = 'Approved';
        $project->save();

        activity()
            ->performedOn($project)
            ->causedBy($actor)
            ->withProperties(['approval_stage' => 'Director Approved', 'comment' => $comment])
            ->log('Director granted final approval; project advanced to Buy the Land');

        return $project->fresh();
    }
}
