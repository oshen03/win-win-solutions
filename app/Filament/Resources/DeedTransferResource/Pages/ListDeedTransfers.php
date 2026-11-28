<?php

namespace App\Filament\Resources\DeedTransferResource\Pages;

use App\Exports\DeedTransfersExport;
use App\Filament\Resources\DeedTransferResource;
use App\Services\DeedTransferPdfService;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel;

class ListDeedTransfers extends ListRecords
{
    protected static string $resource = DeedTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export_excel')
                ->label('Export Excel (.xlsx)')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function () {
                    $projectId = $this->getFilteredProjectId();

                    return Excel::download(
                        new DeedTransfersExport($projectId),
                        'WinWin_Deed_Transfers_' . now()->format('Ymd') . '.xlsx'
                    );
                }),
            Actions\Action::make('export_pdf')
                ->label('Export PDF Report')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(fn () => DeedTransferPdfService::streamDownload($this->getFilteredProjectId())),
            Actions\CreateAction::make()->label('New Deed Folio'),
        ];
    }

    private function getFilteredProjectId(): ?int
    {
        $value = $this->tableFilters['project_id']['value'] ?? null;

        return is_numeric($value) ? (int) $value : null;
    }
}
