<?php

namespace App\Filament\Widgets;

use App\Services\ProjectProfitLossService;
use Filament\Widgets\Widget;

class ProjectProfitLossWidget extends Widget
{
    protected static string $view = 'filament.widgets.project-profit-loss-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    public ?int $selectedProjectId = null;

    public function selectProject(int $projectId): void
    {
        $this->selectedProjectId = $projectId;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $data = app(ProjectProfitLossService::class)->summarizePortfolio();
        $projects = $data['projects'];

        if ($this->selectedProjectId === null && ! empty($projects)) {
            $this->selectedProjectId = (int) $projects[0]['id'];
        }

        $selected = collect($projects)->firstWhere('id', $this->selectedProjectId)
            ?? ($projects[0] ?? null);

        return [
            'portfolio' => $data['portfolio'],
            'projects' => $projects,
            'selected' => $selected,
        ];
    }
}
