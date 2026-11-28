<?php

namespace App\Actions\FieldIntake;

use App\Models\District;
use App\Models\LandIntroducer;
use App\Models\LandOwner;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectFinancialCalculator;
use Illuminate\Support\Facades\DB;

class SubmitLandFeasibilityIntakeAction
{
    /**
     * Capture field land acquisition data, create a Feasibility_Pending Project,
     * and auto-load the 21-section Sri Lankan feasibility cost template.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, User $actor): Project
    {
        return DB::transaction(function () use ($data, $actor): Project {
            $district = ! empty($data['district_id']) ? District::find($data['district_id']) : null;

            $introducer = null;
            if (! empty($data['introducer_name'])) {
                $introducer = LandIntroducer::create([
                    'name' => $data['introducer_name'],
                    'phone' => $data['introducer_phone'] ?? null,
                ]);
            }

            $code = (string) ($data['code'] ?? ('PRJ-FLD-' . random_int(1000, 9999)));

            $project = Project::create([
                'name' => (string) $data['name'],
                'code' => $code,
                'branch' => (string) ($data['branch'] ?? 'Kegalle'),
                'district_id' => $district?->id,
                'district' => $district?->name ?? ($data['district'] ?? null),
                'local_authority_id' => $data['local_authority_id'] ?? null,
                'location' => $data['location'] ?? null,
                'road_width_ft' => $data['road_width_ft'] ?? null,
                'flood_slope_risk_notes' => $data['flood_slope_risk_notes'] ?? null,
                'utility_proximity_notes' => $data['utility_proximity_notes'] ?? null,
                'extent_acres' => (int) ($data['extent_acres'] ?? 0),
                'extent_roods' => (int) ($data['extent_roods'] ?? 0),
                'extent_perches' => (float) ($data['extent_perches'] ?? 0),
                'total_land_price' => (float) ($data['asking_purchase_price'] ?? 0),
                'landowner_name' => $data['landowner_name'] ?? null,
                'landowner_phone' => $data['landowner_phone'] ?? null,
                'introducer_id' => $introducer?->id,
                'introducer_name' => $data['introducer_name'] ?? null,
                'introducer_phone' => $data['introducer_phone'] ?? null,
                'plan_copy_path' => $data['plan_copy_path'] ?? null,
                'status' => 'Feasibility_Pending',
                'approval_stage' => 'Draft',
                'created_by_user_id' => $actor->id,
            ]);

            if (! empty($data['landowner_name'])) {
                $owner = LandOwner::create([
                    'name' => $data['landowner_name'],
                    'phone' => $data['landowner_phone'] ?? null,
                    'nic' => $data['landowner_nic'] ?? null,
                ]);
                $project->landOwners()->attach($owner->id, ['ownership_share_pct' => 100]);
            }

            // Auto-populate the 21-section Sri Lanka cost template & Stamp Duty slabs
            ProjectFinancialCalculator::loadCostTemplateForProject($project);

            return $project->fresh(['costItems', 'feasibility']);
        });
    }
}
