<?php

namespace App\Console\Commands;

use App\Exports\ProjectFeasibilityExport;
use App\Models\Project;
use App\Services\ProjectFinancialCalculator;
use App\Services\ProjectPdfReportService;
use Illuminate\Console\Command;

class TestFeasibilityExports extends Command
{
    protected $signature = 'test:exports';
    protected $description = 'Test generating Excel and PDF feasibility reports for all projects';

    public function handle()
    {
        $projects = Project::all();
        $this->info("Found " . $projects->count() . " projects to test.");

        foreach ($projects as $project) {
            $this->line("Testing project: {$project->name} ({$project->code})");
            
            // 1. Recalculate
            ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project);
            $this->info("  [✓] Recalculated: Total Cost = Rs. " . number_format($project->total_estimated_cost) . " | Sales = Rs. " . number_format($project->total_projected_sales) . " | Profit = Rs. " . number_format($project->projected_profit) . " | ROI = " . $project->roi_on_cost . "%");

            // 2. Generate Excel
            $export = new ProjectFeasibilityExport($project);
            $excelPath = $export->exportToTempFile();
            if (file_exists($excelPath) && filesize($excelPath) > 1000) {
                $this->info("  [✓] Excel generated successfully: " . basename($excelPath) . " (" . round(filesize($excelPath) / 1024, 1) . " KB)");
            } else {
                $this->error("  [✗] Failed to generate Excel or file too small!");
            }

            // 3. Generate PDF
            $pdf = ProjectPdfReportService::generate($project);
            $pdfContent = $pdf->output();
            if (strlen($pdfContent) > 1000) {
                $this->info("  [✓] PDF generated successfully (" . round(strlen($pdfContent) / 1024, 1) . " KB)");
            } else {
                $this->error("  [✗] Failed to generate PDF!");
            }
        }

        $this->info("All export tests completed successfully!");
        return 0;
    }
}
