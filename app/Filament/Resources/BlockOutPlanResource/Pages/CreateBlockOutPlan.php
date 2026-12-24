<?php

namespace App\Filament\Resources\BlockOutPlanResource\Pages;

use App\Filament\Resources\BlockOutPlanResource;
use App\Models\Project;
use Filament\Resources\Pages\CreateRecord;

class CreateBlockOutPlan extends CreateRecord
{
    protected static string $resource = BlockOutPlanResource::class;

    public function mount(): void
    {
        parent::mount();

        if ($projectId = request()->integer('project_id')) {
            if ($project = Project::find($projectId)) {
                $this->form->fill(array_merge($this->data ?? [], [
                    'project_id' => $project->id,
                    'salable_area_perch' => (float) $project->saleable_perches,
                    'common_area_perch' => (float) $project->total_reservations_perches,
                ]));
            }
        }
    }
}
