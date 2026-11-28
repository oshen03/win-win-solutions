<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Exports\ProjectFeasibilityExport;
use App\Filament\Resources\ProjectResource;
use App\Services\ProjectFinancialCalculator;
use App\Services\ProjectPdfReportService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('load_cost_template')
                ->label('Load 21-Section Cost Template')
                ->icon('heroicon-o-calculator')
                ->color('warning')
                ->requiresConfirmation()
                ->action(function (): void {
                    ProjectFinancialCalculator::loadCostTemplateForProject($this->record);
                    $this->refreshFormData(['costItems', 'total_estimated_cost', 'projected_profit']);
                    \Filament\Notifications\Notification::make()
                        ->title('21-Section Cost Template Loaded')
                        ->success()
                        ->send();
                }),
            Actions\Action::make('feasibility')
                ->label('5-Tab Feasibility & Variance')
                ->icon('heroicon-o-chart-bar')
                ->url(fn (): string => ProjectResource::getUrl('feasibility', ['record' => $this->record])),
            Actions\Action::make('export_excel')
                ->label('Download Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function () {
                    ProjectFinancialCalculator::calculateCumulativeAndPerPerch($this->record);
                    $export = new ProjectFeasibilityExport($this->record);
                    $filePath = $export->exportToTempFile();
                    return response()->download($filePath, 'WinWin_Feasibility_' . $this->record->code . '.xlsx');
                }),
            Actions\Action::make('export_pdf')
                ->label('Print PDF Summary')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    ProjectFinancialCalculator::calculateCumulativeAndPerPerch($this->record);
                    return ProjectPdfReportService::download($this->record);
                }),
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        ProjectFinancialCalculator::calculateCumulativeAndPerPerch($this->record);
    }
}
