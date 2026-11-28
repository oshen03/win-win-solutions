<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Exports\ProjectFeasibilityExport;
use App\Filament\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectFinancialCalculator;
use App\Services\ProjectPdfReportService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class ProjectFeasibilityPage extends Page
{
    use InteractsWithRecord;

    protected static string $resource = ProjectResource::class;

    protected static string $view = 'filament.resources.project-resource.pages.project-feasibility-page';

    protected static ?string $title = '5-Tab Feasibility & Budget-vs-Actual Variance';

    public string $activeTab = 'tab1';

    /** @var array<string, mixed> */
    public array $report = [];

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
        $this->refreshReport();
    }

    public function refreshReport(): void
    {
        /** @var Project $project */
        $project = $this->getRecord();
        ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project);
        $this->report = ProjectFinancialCalculator::buildFiveTabFeasibilityReport($project->fresh());
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('load_cost_template')
                ->label('Load 21-Section Cost Template')
                ->icon('heroicon-o-list-bullet')
                ->color('warning')
                ->requiresConfirmation()
                ->modalDescription('Clones all active 21-section Sri Lankan cost template items into this project, calculating Stamp Duty slabs (3% + 4%) and percentage-based fees automatically.')
                ->action(function (): void {
                    /** @var Project $project */
                    $project = $this->getRecord();
                    ProjectFinancialCalculator::loadCostTemplateForProject($project);
                    $this->refreshReport();
                    Notification::make()
                        ->title('21-Section Cost Template Loaded')
                        ->success()
                        ->send();
                }),
            Actions\Action::make('export_excel')
                ->label('Download 5-Tab Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function () {
                    /** @var Project $project */
                    $project = $this->getRecord();
                    ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project);
                    $export = new ProjectFeasibilityExport($project);
                    $filePath = $export->exportToTempFile();

                    return response()->download($filePath, 'WinWin_Feasibility_' . $project->code . '.xlsx');
                }),
            Actions\Action::make('export_pdf')
                ->label('Executive PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    /** @var Project $project */
                    $project = $this->getRecord();

                    return ProjectPdfReportService::download($project);
                }),
            Actions\Action::make('edit_project')
                ->label('Edit Project')
                ->url(fn (): string => ProjectResource::getUrl('edit', ['record' => $this->getRecord()])),
        ];
    }
}
