<?php

namespace App\Services;

use App\Models\DeedTransfer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DeedTransferPdfService
{
    public static function buildPdf(?int $projectId = null): \Barryvdh\DomPDF\PDF
    {
        $query = DeedTransfer::query()
            ->with(['project', 'lot', 'reservation', 'registeredByStaff', 'issuedByStaff'])
            ->latest('id');

        if ($projectId) {
            $query->where('project_id', $projectId);
        }

        return Pdf::loadView('pdf.deed_transfers_report', [
            'transfers' => $query->get(),
        ])
            ->setPaper('a4', 'landscape')
            ->setOption('isRemoteEnabled', true)
            ->setOption('defaultFont', 'Helvetica');
    }

    public static function download(?int $projectId = null): Response
    {
        $pdf = self::buildPdf($projectId);

        return $pdf->download('WinWin_Deed_Transfers_Report_' . now()->format('Ymd') . '.pdf');
    }

    public static function streamDownload(?int $projectId = null): StreamedResponse
    {
        $pdf = self::buildPdf($projectId);
        $fileName = 'WinWin_Deed_Transfers_Report_' . now()->format('Ymd') . '.pdf';

        return response()->streamDownload(static function () use ($pdf): void {
            echo $pdf->output();
        }, $fileName, ['Content-Type' => 'application/pdf']);
    }
}
