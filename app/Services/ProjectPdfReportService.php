<?php

namespace App\Services;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ProjectPdfReportService
{
    /**
     * Generate printable PDF Executive Summary for a project.
     */
    public static function generate(Project $project): \Barryvdh\DomPDF\PDF
    {
        $project->load([
            'reservations',
            'valuableItems',
            'costItems.category',
            'developmentPlans',
            'lots',
            'feasibility',
            'assistantManager',
            'accountsManager',
            'branchManager',
            'director',
        ]);

        return Pdf::loadView('pdf.project_executive_summary', [
            'project' => $project,
        ])->setPaper('a4', 'portrait')
          ->setOption('isRemoteEnabled', true)
          ->setOption('defaultFont', 'Helvetica');
    }

    /**
     * Download the PDF report directly.
     */
    public static function download(Project $project): Response
    {
        $pdf = self::generate($project);
        $fileName = 'WinWin_Feasibility_' . str_replace(' ', '_', $project->code) . '.pdf';

        return $pdf->download($fileName);
    }
}
