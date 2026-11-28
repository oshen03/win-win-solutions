<?php

namespace App\Exports;

use App\Models\Project;
use App\Services\ProjectFinancialCalculator;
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
     * Generate structured 5-tab feasibility Excel workbook including live Budget-vs-Actuals.
     */
    public function exportToTempFile(): string
    {
        $project = $this->project;
        $report = ProjectFinancialCalculator::buildFiveTabFeasibilityReport($project);

        $templatePath = storage_path('app/templates/project_feasibility_template.xlsx');
        if (! file_exists($templatePath)) {
            $templatePath = 'G:\\PROJECTS\\Win Win Solutions\\Mailapitiya (1).xlsx';
        }

        if (file_exists($templatePath)) {
            $spreadsheet = IOFactory::load($templatePath);
        } else {
            $spreadsheet = new Spreadsheet();
            $spreadsheet->getActiveSheet()->setTitle('General');
            foreach (['Project Cost Estimate', 'Development Plan', 'sales', 'Financial report', 'Costing & Marketing'] as $tabTitle) {
                $sheet = $spreadsheet->createSheet();
                $sheet->setTitle($tabTitle);
            }
        }

        // 1. General Tab
        if ($sheetGeneral = $spreadsheet->getSheetByName('General')) {
            $sheetGeneral->setCellValue('D2', $project->name);
            $sheetGeneral->setCellValue('D5', $project->landowner_name ?: 'N/A');
            $sheetGeneral->setCellValue('D7', $project->landowner_address ?: 'N/A');
            $sheetGeneral->setCellValue('D9', $project->landowner_phone ?: 'N/A');
            $sheetGeneral->setCellValue('D12', $project->introducer_name ?: 'N/A');
            $sheetGeneral->setCellValue('D14', $project->introducer_address ?: 'N/A');
            $sheetGeneral->setCellValue('D16', $project->introducer_phone ?: 'N/A');
            $sheetGeneral->setCellValue('B20', (float) $project->acs);
            $sheetGeneral->setCellValue('C20', (float) $project->rds);
            $sheetGeneral->setCellValue('D20', (float) $project->pcs);
            $sheetGeneral->setCellValue('F22', (float) $project->total_perches);
            $sheetGeneral->setCellValue('F24', (float) $project->negotiated_price_per_perch);
            $sheetGeneral->setCellValue('F32', (float) $project->total_reservations_perches);
            $sheetGeneral->setCellValue('F34', (float) $project->saleable_perches);
        }

        // 2. Project Cost Estimate Tab (Updated 21 Sections + Budget vs Actual)
        if ($sheetCost = $spreadsheet->getSheetByName('Project Cost Estimate')) {
            $row = 2;
            $sheetCost->setCellValue("H{$row}", '21-Section Live Cost & Variance Ledger');
            $row++;
            $sheetCost->setCellValue("H{$row}", 'Category');
            $sheetCost->setCellValue("I{$row}", 'Item');
            $sheetCost->setCellValue("J{$row}", 'Budgeted (LKR)');
            $sheetCost->setCellValue("K{$row}", 'Actual (LKR)');
            $sheetCost->setCellValue("L{$row}", 'Variance (LKR)');
            $row++;

            foreach ($report['tab1_cost_estimate'] as $cat) {
                foreach ($cat['items'] as $item) {
                    $sheetCost->setCellValue("H{$row}", "{$cat['code']} {$cat['name']}");
                    $sheetCost->setCellValue("I{$row}", $item['item_name']);
                    $sheetCost->setCellValue("J{$row}", (float) $item['budgeted_amount']);
                    $sheetCost->setCellValue("K{$row}", (float) $item['actual_amount']);
                    $sheetCost->setCellValue("L{$row}", (float) $item['variance_amount']);
                    $row++;
                }
            }
        }

        // 3. Sales Tab
        if ($sheetSales = $spreadsheet->getSheetByName('sales')) {
            $sales = $report['tab3_sales_report'];
            $sheetSales->setCellValue('C5', $sales['reservations_perches']);
            $sheetSales->setCellValue('D5', $sales['saleable_perches']);
            $sheetSales->setCellValue('E5', $sales['total_perches']);
            $sheetSales->setCellValue('D8', $sales['total_estimated_cost']);
            $sheetSales->setCellValue('D9', $sales['avg_cost_per_perch']);
            $sheetSales->setCellValue('B14', $sales['saleable_perches']);
            $sheetSales->setCellValue('C14', $sales['avg_selling_price_per_perch']);
            $sheetSales->setCellValue('D14', $sales['total_selling_value']);
            $sheetSales->setCellValue('D19', $sales['avg_selling_price_per_perch']);
            $sheetSales->setCellValue('D21', $sales['total_selling_value']);
            $sheetSales->setCellValue('D22', $sales['total_estimated_cost']);
            $sheetSales->setCellValue('D23', $sales['gross_profit']);
            $sheetSales->setCellValue('D25', $sales['avg_profit_per_perch']);
        }

        // 4. Financial Report Tab
        if ($sheetFin = $spreadsheet->getSheetByName('Financial report')) {
            $fin = $report['tab4_financial_report'];
            $sheetFin->setCellValue('C15', (float) $project->total_projected_sales);
            $sheetFin->setCellValue('C17', (float) $project->total_estimated_cost);
            $sheetFin->setCellValue('C18', $fin['profit_before_finance']);
            $sheetFin->setCellValue('C24', $fin['profit_after_finance']);

            $sheetFin->setCellValue('B28', $fin['roi_before_finance']['on_cost_pct']);
            $sheetFin->setCellValue('C28', $fin['roi_before_finance']['on_sales_pct']);
            $sheetFin->setCellValue('D28', $fin['roi_before_finance']['monthly_on_cost_pct']);
            $sheetFin->setCellValue('E28', $fin['roi_before_finance']['monthly_on_sales_pct']);

            $sheetFin->setCellValue('B29', $fin['roi_after_finance']['on_cost_pct']);
            $sheetFin->setCellValue('C29', $fin['roi_after_finance']['on_sales_pct']);
            $sheetFin->setCellValue('D29', $fin['roi_after_finance']['monthly_on_cost_pct']);
            $sheetFin->setCellValue('E29', $fin['roi_after_finance']['monthly_on_sales_pct']);

            $ep = $fin['ep_summary'];
            $sheetFin->setCellValue('B32', $ep['ep_sales_amount']);
            $sheetFin->setCellValue('B33', $ep['ep_down_payment']);
            $sheetFin->setCellValue('D32', $ep['ep_investment_principal']);
            $sheetFin->setCellValue('D33', $ep['total_ep_interest_gross']);
            $sheetFin->setCellValue('F32', $ep['total_ep_rentals']);

            foreach ($fin['five_year_income_table'] as $idx => $yrRow) {
                $r = 37 + $idx;
                $sheetFin->setCellValue("B{$r}", $yrRow['real_estate_income']);
                $sheetFin->setCellValue("C{$r}", $yrRow['ep_income_rental']);
                $sheetFin->setCellValue("D{$r}", $yrRow['ep_income_interest']);
                $sheetFin->setCellValue("E{$r}", $yrRow['total']);
            }

            $sheetFin->setCellValue('C49', $ep['total_ep_interest_gross']);
            $sheetFin->setCellValue('C52', $ep['net_ep_interest']);
        }

        // 5. Costing & Marketing Summary Tab
        if ($sheetCM = $spreadsheet->getSheetByName('Costing & Marketing')) {
            $cm = $report['tab5_costing_marketing'];
            $sheetCM->setCellValue('C5', $project->name);
            $sheetCM->setCellValue('C6', $project->location ?: 'Sri Lanka');
            $sheetCM->setCellValue('C7', $project->date_of_purchase ? $project->date_of_purchase->format('Y-m-d') : '');
            $sheetCM->setCellValue('C8', $project->selling_start_date ? $project->selling_start_date->format('d/m/Y') : '');
            $sheetCM->setCellValue('D10', (float) ($project->commercial_extent_perches ?: $project->commercial_perches));
            $sheetCM->setCellValue('D11', (float) ($project->residential_extent_perches ?: $project->residential_perches ?: $project->saleable_perches));
            $sheetCM->setCellValue('D13', (float) $project->total_reservations_perches);
            $sheetCM->setCellValue('E13', (float) $project->saleable_perches);
            $sheetCM->setCellValue('F13', (float) $project->total_perches);

            $sheetCM->setCellValue('C14', (int) $project->project_period_months);
            $sheetCM->setCellValue('E14', (int) ($project->development_months ?: $project->development_period_months));
            $sheetCM->setCellValue('E15', (int) ($project->selling_months ?: $project->selling_period_months));

            $r = 18;
            foreach ($cm['cost_groups'] as $grp) {
                $sheetCM->setCellValue("B{$r}", $grp['label']);
                $sheetCM->setCellValue("C{$r}", $grp['budgeted_total']);
                $sheetCM->setCellValue("D{$r}", $grp['per_perch']);
                $sheetCM->setCellValue("E{$r}", $grp['actual_total']);
                $sheetCM->setCellValue("F{$r}", $grp['variance_amount']);
                $r++;
            }
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'winwin_feasibility_') . '.xlsx';
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($tempPath);

        return $tempPath;
    }
}
