<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Exports\ProjectFeasibilityExport;
use App\Filament\Resources\ProjectResource;
use App\Services\ProjectPdfReportService;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('feasibility')
                ->label('5-Tab Feasibility & Variance')
                ->icon('heroicon-o-chart-bar')
                ->color('primary')
                ->url(fn (): string => ProjectResource::getUrl('feasibility', ['record' => $this->record])),
            Actions\Action::make('export_excel')
                ->label('Download Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function () {
                    $export = new ProjectFeasibilityExport($this->record);
                    $filePath = $export->exportToTempFile();
                    return response()->download($filePath, 'WinWin_Feasibility_' . $this->record->code . '.xlsx');
                }),
            Actions\Action::make('export_pdf')
                ->label('Print PDF Summary')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    return ProjectPdfReportService::download($this->record);
                }),
            Actions\EditAction::make(),
        ];
    }
}
