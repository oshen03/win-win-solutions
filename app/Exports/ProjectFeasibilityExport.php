<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ProjectFeasibilityExport
{
    protected Project $project;

    public function __construct(Project $project)
    {
        $this->project = $project->load(['reservations', 'valuableItems', 'costItems.category', 'developmentPlans', 'lots', 'feasibility']);
    }

    /**
     * Generate spreadsheet by populating project data into the structured multi-sheet template
     * preserving all formulas, borders, alignments, and styling.
     */
    public function exportToTempFile(): string
    {
        $templatePath = storage_path('app/templates/project_feasibility_template.xlsx');
        if (!file_exists($templatePath)) {
            $templatePath = 'G:\\PROJECTS\\Win Win Solutions\\Mailapitiya (1).xlsx';
        }

        $spreadsheet = IOFactory::load($templatePath);
        $project = $this->project;

        // 1. General Tab
        $sheetGeneral = $spreadsheet->getSheetByName('General');
        if ($sheetGeneral) {
            // Project Name
            $sheetGeneral->setCellValue('D2', $project->name);
            // Owner
            $sheetGeneral->setCellValue('D5', $project->landowner_name ?: 'N/A');
            $sheetGeneral->setCellValue('D7', $project->landowner_address ?: 'N/A');
            $sheetGeneral->setCellValue('D9', $project->landowner_phone ?: 'N/A');
            // Introducer
            $sheetGeneral->setCellValue('D12', $project->introducer_name ?: 'N/A');
            $sheetGeneral->setCellValue('D14', $project->introducer_address ?: 'N/A');
            $sheetGeneral->setCellValue('D16', $project->introducer_phone ?: 'N/A');
            // Extent
            $sheetGeneral->setCellValue('B20', (float) $project->acs);
            $sheetGeneral->setCellValue('C20', (float) $project->rds);
            $sheetGeneral->setCellValue('D20', (float) $project->pcs);
            $sheetGeneral->setCellValue('F22', (float) $project->total_perches);
            $sheetGeneral->setCellValue('F24', (float) $project->negotiated_price_per_perch);
            
            // Reservations
            $resRoad = (float) $project->reservations()->where('reservation_type', 'Road')->sum('extent_pcs');
            $resDrain = (float) $project->reservations()->where('reservation_type', 'Drain')->sum('extent_pcs');
            $resOpen = (float) $project->reservations()->where('reservation_type', 'Open Space')->sum('extent_pcs');
            $resPublic = (float) $project->reservations()->where('reservation_type', 'Public Purpose')->sum('extent_pcs');
            $resCanal = (float) $project->reservations()->where('reservation_type', 'Canal')->sum('extent_pcs');
            $resHT = (float) $project->reservations()->where('reservation_type', 'High Tension Line')->sum('extent_pcs');
            
            $sheetGeneral->setCellValue('F26', $resRoad);
            $sheetGeneral->setCellValue('F27', $resDrain ?: '');
            $sheetGeneral->setCellValue('F28', $resOpen ?: '');
            $sheetGeneral->setCellValue('F29', $resPublic);
            $sheetGeneral->setCellValue('F30', $resCanal);
            $sheetGeneral->setCellValue('F31', $resHT);
            $sheetGeneral->setCellValue('F32', (float) $project->total_reservations_perches);
            $sheetGeneral->setCellValue('F34', (float) $project->saleable_perches);
        }

        // 2. Project Cost Estimate Tab
        $sheetCost = $spreadsheet->getSheetByName('Project Cost Estimate');
        if ($sheetCost) {
            // Update purchase price
            $sheetCost->setCellValue('F4', (float) $project->total_purchase_price);
            $sheetCost->setCellValue('F5', (float) ($project->total_purchase_price * 0.04));
            $sheetCost->setCellValue('F6', (float) ($project->total_purchase_price * 0.01));
            $sheetCost->setCellValue('F8', (float) $project->introducer_commission);
            
            // Populate budgeted amounts for specific known rows or summarize
            foreach ($project->costItems as $item) {
                // If item matches specific cells, update budgeted amount
                $name = strtolower($item->item_name);
                if (str_contains($name, 'earth cutting')) {
                    $sheetCost->setCellValue('F38', (float) $item->budgeted_amount);
                } elseif (str_contains($name, 'cabana') || str_contains($name, 'structure')) {
                    $sheetCost->setCellValue('F53', (float) $item->budgeted_amount);
                } elseif (str_contains($name, 'well water') || str_contains($name, 'water supply')) {
                    $sheetCost->setCellValue('F64', (float) $item->budgeted_amount);
                } elseif (str_contains($name, 'electricity')) {
                    $sheetCost->setCellValue('F67', (float) $item->budgeted_amount);
                }
            }
        }

        // 3. Sales Tab
        $sheetSales = $spreadsheet->getSheetByName('sales');
        if ($sheetSales) {
            $sheetSales->setCellValue('C5', (float) $project->total_reservations_perches);
            $sheetSales->setCellValue('D5', (float) $project->saleable_perches);
            $sheetSales->setCellValue('E5', (float) $project->total_perches);
            $sheetSales->setCellValue('D8', (float) $project->total_estimated_cost);
            $sheetSales->setCellValue('D9', (float) $project->cost_per_perch);

            // Pricing
            $sheetSales->setCellValue('B14', (float) $project->saleable_perches);
            $sheetSales->setCellValue('C14', (float) $project->avg_selling_price_per_perch);
            $sheetSales->setCellValue('D14', (float) $project->total_projected_sales);

            $sheetSales->setCellValue('D19', (float) $project->avg_selling_price_per_perch);
            $sheetSales->setCellValue('D21', (float) $project->total_projected_sales);
            $sheetSales->setCellValue('D22', (float) $project->total_estimated_cost);
            $sheetSales->setCellValue('D23', (float) $project->projected_profit);
            $sheetSales->setCellValue('D25', (float) $project->avg_profit_per_perch);
        }

        // 4. Financial Report Tab
        $sheetFin = $spreadsheet->getSheetByName('Financial report');
        if ($sheetFin) {
            $sheetFin->setCellValue('C15', (float) $project->total_projected_sales);
            $sheetFin->setCellValue('C17', (float) $project->total_estimated_cost);
            $sheetFin->setCellValue('C18', (float) $project->projected_profit);
            $sheetFin->setCellValue('C24', (float) $project->projected_profit);

            // ROI
            $sheetFin->setCellValue('B28', (float) $project->roi_on_cost);
            $sheetFin->setCellValue('C28', (float) $project->roi_on_sales);
            $sheetFin->setCellValue('D28', (float) $project->monthly_roi_on_cost);
            $sheetFin->setCellValue('E28', (float) $project->monthly_roi_on_sales);

            $sheetFin->setCellValue('B29', (float) $project->roi_on_cost);
            $sheetFin->setCellValue('C29', (float) $project->roi_on_sales);
            $sheetFin->setCellValue('D29', (float) $project->monthly_roi_on_cost);
            $sheetFin->setCellValue('E29', (float) $project->monthly_roi_on_sales);

            // Easy Payment section
            $feasibility = $project->feasibility;
            if ($feasibility) {
                $sheetFin->setCellValue('B32', (float) $feasibility->ep_sales_amount);
                $sheetFin->setCellValue('B33', (float) $feasibility->ep_down_payment_amount);
                $sheetFin->setCellValue('D32', (float) $feasibility->ep_investment_principal);
                $sheetFin->setCellValue('D33', (float) $feasibility->total_ep_interest);
                $sheetFin->setCellValue('F32', (float) $feasibility->total_ep_rentals);

                // Yearly breakdown
                $sheetFin->setCellValue('B37', (float) $feasibility->ep_down_payment_amount);
                $sheetFin->setCellValue('C37', (float) $feasibility->year_1_ep_principal);
                $sheetFin->setCellValue('D37', (float) $feasibility->year_1_ep_interest);

                $sheetFin->setCellValue('C38', (float) $feasibility->year_2_ep_principal);
                $sheetFin->setCellValue('D38', (float) $feasibility->year_2_ep_interest);

                $sheetFin->setCellValue('C39', (float) $feasibility->year_3_ep_principal);
                $sheetFin->setCellValue('D39', (float) $feasibility->year_3_ep_interest);

                $sheetFin->setCellValue('C40', (float) $feasibility->year_4_ep_principal);
                $sheetFin->setCellValue('D40', (float) $feasibility->year_4_ep_interest);

                $sheetFin->setCellValue('C41', (float) $feasibility->year_5_ep_principal);
                $sheetFin->setCellValue('D41', (float) $feasibility->year_5_ep_interest);

                $sheetFin->setCellValue('C44', (float) $project->avg_selling_price_per_perch);
                $sheetFin->setCellValue('C45', (float) $project->cost_per_perch);
                $sheetFin->setCellValue('C46', (float) $project->avg_profit_per_perch);
                $sheetFin->setCellValue('C49', (float) $feasibility->total_ep_interest);
                $sheetFin->setCellValue('C52', (float) $feasibility->total_ep_interest);
            }
        }

        // 5. Costing & Marketing Tab
        $sheetCM = $spreadsheet->getSheetByName('Costing & Marketing');
        if ($sheetCM) {
            $sheetCM->setCellValue('C5', $project->name);
            $sheetCM->setCellValue('C6', $project->location ?: 'Sri Lanka');
            $sheetCM->setCellValue('C7', $project->date_of_purchase ? $project->date_of_purchase->format('Y-m-d') : '');
            $sheetCM->setCellValue('C8', $project->selling_starts_on ? $project->selling_starts_on->format('d/m/Y') : '');
            $sheetCM->setCellValue('D10', (float) $project->commercial_perches);
            $sheetCM->setCellValue('D11', (float) $project->residential_perches ?: (float) $project->saleable_perches);
            $sheetCM->setCellValue('D13', (float) $project->total_reservations_perches);
            $sheetCM->setCellValue('E13', (float) $project->saleable_perches);
            $sheetCM->setCellValue('F13', (float) $project->total_perches);
            
            $sheetCM->setCellValue('C14', (int) $project->project_period_months);
            $sheetCM->setCellValue('E14', (int) $project->development_period_months);
            $sheetCM->setCellValue('E15', (int) $project->selling_period_months);

            // Item totals
            $sheetCM->setCellValue('C18', (float) $project->total_purchase_price);
            $sheetCM->setCellValue('D18', (float) $project->negotiated_price_per_perch);
            $sheetCM->setCellValue('C22', (float) $project->total_estimated_cost);
            $sheetCM->setCellValue('D22', (float) $project->cost_per_perch);
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'winwin_feasibility_') . '.xlsx';
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($tempPath);

        return $tempPath;
    }
}
