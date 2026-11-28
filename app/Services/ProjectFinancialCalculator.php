<?php

namespace App\Services;

use App\Models\FinancialFeasibility;
use App\Models\Project;
use App\Models\ProjectCostItem;

class ProjectFinancialCalculator
{
    /**
     * Recalculate all cumulative costs, per-perch metrics, profits, and ROI for a project.
     */
    public static function calculateCumulativeAndPerPerch(Project $project): Project
    {
        // 1. Calculate Land Extent
        $totalPerches = LandExtentConverter::toPerches($project->acs, $project->rds, $project->pcs);
        $totalReservations = (float) $project->reservations()->sum('extent_pcs');
        $saleablePerches = max(0, round($totalPerches - $totalReservations, 4));

        $project->total_perches = $totalPerches;
        $project->total_reservations_perches = $totalReservations;
        $project->saleable_perches = $saleablePerches;

        // 2. Calculate Cost Items and Cumulative Ledger
        $costItems = $project->costItems()
            ->with('category')
            ->get()
            ->sortBy(function (ProjectCostItem $item) {
                $catOrder = $item->category?->sort_order ?? 999;
                return sprintf('%05d-%05d-%010d', $catOrder, $item->sort_order, $item->id);
            });

        $cumulativeCost = 0.0;
        $purchasePrice = 0.0;

        foreach ($costItems as $item) {
            $amount = (float) $item->budgeted_amount;

            // Detect Purchase Price for base land calculation
            if (stripos($item->item_name, 'purchases price') !== false || stripos($item->item_name, 'purchase price') !== false) {
                $purchasePrice = $amount;
            }

            $cumulativeCost += $amount;
            $costPerPc = $saleablePerches > 0 ? ($cumulativeCost / $saleablePerches) : 0.0;

            $item->cumulative_cache = round($cumulativeCost, 2);
            $item->cost_per_perch_cache = round($costPerPc, 2);
            $item->saveQuietly();
        }

        $project->total_purchase_price = $purchasePrice;
        $project->negotiated_price_per_perch = $totalPerches > 0 ? round($purchasePrice / $totalPerches, 2) : 0.0;
        $project->total_estimated_cost = round($cumulativeCost, 2);
        $project->cost_per_perch = $saleablePerches > 0 ? round($cumulativeCost / $saleablePerches, 2) : 0.0;

        // 3. Sales & Revenue Calculation
        $lotsCount = $project->lots()->count();
        if ($lotsCount > 0) {
            $totalSales = (float) $project->lots()->sum('total_price');
            $avgSellingPrice = $saleablePerches > 0 ? round($totalSales / $saleablePerches, 2) : 0.0;
        } else {
            // If lots are not yet entered, use project's defined selling price or existing projection
            $avgSellingPrice = (float) ($project->avg_selling_price_per_perch > 0 ? $project->avg_selling_price_per_perch : 0);
            $totalSales = $avgSellingPrice > 0 ? round($saleablePerches * $avgSellingPrice, 2) : (float) $project->total_projected_sales;
            if ($totalSales > 0 && $saleablePerches > 0 && $avgSellingPrice == 0) {
                $avgSellingPrice = round($totalSales / $saleablePerches, 2);
            }
        }

        $project->total_projected_sales = round($totalSales, 2);
        $project->avg_selling_price_per_perch = round($avgSellingPrice, 2);

        // 4. Profit & Profit per Perch
        $projectedProfit = round($totalSales - $cumulativeCost, 2);
        $avgProfitPerPerch = $saleablePerches > 0 ? round($projectedProfit / $saleablePerches, 2) : 0.0;

        $project->projected_profit = $projectedProfit;
        $project->avg_profit_per_perch = $avgProfitPerPerch;

        // 5. Return on Investment (ROI)
        $roiOnCost = $cumulativeCost > 0 ? round(($projectedProfit / $cumulativeCost) * 100, 4) : 0.0;
        $roiOnSales = $totalSales > 0 ? round(($projectedProfit / $totalSales) * 100, 4) : 0.0;

        $sellingMonths = max(1, (int) ($project->selling_period_months ?: 6));
        $monthlyRoiOnCost = round($roiOnCost / $sellingMonths, 4);
        $monthlyRoiOnSales = round($roiOnSales / $sellingMonths, 4);

        $project->roi_on_cost = $roiOnCost;
        $project->roi_on_sales = $roiOnSales;
        $project->monthly_roi_on_cost = $monthlyRoiOnCost;
        $project->monthly_roi_on_sales = $monthlyRoiOnSales;

        $project->saveQuietly();

        // 6. Synchronize Financial Feasibility record
        self::syncFinancialFeasibility($project);

        return $project;
    }

    /**
     * Synchronize or update the FinancialFeasibility entity.
     */
    public static function syncFinancialFeasibility(Project $project): FinancialFeasibility
    {
        $feasibility = $project->feasibility ?: new FinancialFeasibility(['project_id' => $project->id]);

        $feasibility->total_sales_value = $project->total_projected_sales;
        $feasibility->total_cost = $project->total_estimated_cost;
        $feasibility->profit_before_finance = $project->projected_profit;

        $financeCost = (float) $feasibility->finance_cost_land_bank + (float) $feasibility->finance_cost_branch;
        $feasibility->profit_after_finance = round($project->projected_profit - $financeCost, 2);

        $feasibility->roi_on_cost = $project->roi_on_cost;
        $feasibility->roi_on_sales = $project->roi_on_sales;
        $feasibility->monthly_roi_on_cost = $project->monthly_roi_on_cost;
        $feasibility->monthly_roi_on_sales = $project->monthly_roi_on_sales;

        // Easy Payment distribution if EP percentage > 0
        $settings = app(SystemSettingsService::class);
        $epPct = (float) ($feasibility->ep_pct > 0 ? $feasibility->ep_pct : 25.0);
        $epSales = round($project->total_projected_sales * ($epPct / 100), 2);
        $dpPct = $settings->getFloat('default_down_payment_pct', 30.0);
        $annualInterestPct = $settings->getFloat('ep_default_annual_interest_pct', 18.0);
        $epDownPayment = round($epSales * ($dpPct / 100), 2);
        $epPrincipal = round($epSales - $epDownPayment, 2);

        $epScheduleCalc = EasyPaymentCalculator::amortize($epSales, $dpPct, 60, $annualInterestPct);

        $feasibility->ep_sales_amount = $epSales;
        $feasibility->ep_down_payment_amount = $epDownPayment;
        $feasibility->ep_investment_principal = $epPrincipal;
        $feasibility->total_ep_interest = $epScheduleCalc['total_interest'];
        $feasibility->total_ep_rentals = $epScheduleCalc['total_rentals'];

        $feasibility->year_1_ep_principal = $epScheduleCalc['yearly'][1]['principal'];
        $feasibility->year_1_ep_interest = $epScheduleCalc['yearly'][1]['interest'];
        $feasibility->year_2_ep_principal = $epScheduleCalc['yearly'][2]['principal'];
        $feasibility->year_2_ep_interest = $epScheduleCalc['yearly'][2]['interest'];
        $feasibility->year_3_ep_principal = $epScheduleCalc['yearly'][3]['principal'];
        $feasibility->year_3_ep_interest = $epScheduleCalc['yearly'][3]['interest'];
        $feasibility->year_4_ep_principal = $epScheduleCalc['yearly'][4]['principal'];
        $feasibility->year_4_ep_interest = $epScheduleCalc['yearly'][4]['interest'];
        $feasibility->year_5_ep_principal = $epScheduleCalc['yearly'][5]['principal'];
        $feasibility->year_5_ep_interest = $epScheduleCalc['yearly'][5]['interest'];

        $feasibility->save();

        return $feasibility;
    }
}
