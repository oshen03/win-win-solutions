<?php

namespace App\Services;

use App\Models\ExpenseVoucher;
use App\Models\FinancialFeasibility;
use App\Models\Project;
use App\Models\ProjectCostCategory;
use App\Models\ProjectCostItem;
use App\Models\ProjectCostTemplateItem;

class ProjectFinancialCalculator
{
    /**
     * Clone all active 21-section ProjectCostTemplateItem rows into a project's budget ledger,
     * auto-computing Sri Lanka Stamp Duty slabs, percentage-of-purchase-price fees, and per-perch items.
     */
    public static function loadCostTemplateForProject(Project $project, bool $replaceExisting = false): void
    {
        $settings = app(SystemSettingsService::class);
        $totalPerches = (float) ($project->total_perches > 0
            ? $project->total_perches
            : LandExtentConverter::toPerches($project->acs, $project->rds, $project->pcs));
        $purchasePrice = (float) ($project->total_land_price ?: $project->total_purchase_price);

        if ($replaceExisting) {
            $project->costItems()->delete();
        }

        $templates = ProjectCostTemplateItem::query()
            ->with('category')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        foreach ($templates as $template) {
            if (! $replaceExisting && $project->costItems()->where('cost_template_item_id', $template->id)->exists()) {
                continue;
            }

            $templateName = (string) ($template->name ?? $template->item_name ?? 'Cost Item');
            $amount = 0.0;
            $ratePct = $template->default_rate_pct !== null ? (float) $template->default_rate_pct : null;

            if (
                stripos($templateName, 'Purchases Price') !== false
                || stripos($templateName, 'Purchase Price') !== false
                || stripos($templateName, 'Purchase Consideration') !== false
            ) {
                $amount = $purchasePrice;
            } elseif ($template->calculation_basis === 'stamp_duty_slab') {
                $amount = $settings->calculateSriLankaStampDuty($purchasePrice);
                $ratePct = $settings->getFloat('stamp_duty_tier2_pct', 4.0);
            } elseif ($template->calculation_basis === 'pct_of_purchase_price') {
                $resolvedRate = match (true) {
                    stripos($templateName, 'Legal') !== false => $settings->getFloat('default_legal_fee_pct', (float) ($ratePct ?? 1.0)),
                    stripos($templateName, 'Introducer') !== false => $settings->getFloat('default_introducer_commission_pct', (float) ($ratePct ?? 1.0)),
                    stripos($templateName, 'Local Authority') !== false => $settings->getFloat('local_authority_tax_pct', (float) ($ratePct ?? 1.0)),
                    default => (float) ($ratePct ?? 0.0),
                };
                $ratePct = $resolvedRate;
                $amount = round($purchasePrice * ($resolvedRate / 100), 2);
            } elseif ($template->calculation_basis === 'per_perch') {
                $amount = round($totalPerches * (float) $template->default_amount, 2);
            } else {
                $amount = (float) $template->default_amount;
            }

            ProjectCostItem::create([
                'project_id' => $project->id,
                'category_id' => $template->cost_category_id,
                'cost_template_item_id' => $template->id,
                'item_name' => $templateName,
                'rate' => $ratePct,
                'rate_pct' => $ratePct,
                'budgeted_amount' => $amount,
                'amount' => $amount,
                'actual_amount' => 0,
                'sort_order' => $template->sort_order,
            ]);
        }

        self::calculateCumulativeAndPerPerch($project->fresh());
    }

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

        // 2. Sync Actual approved/paid Expense Vouchers per cost item
        $approvedVoucherTotals = ExpenseVoucher::query()
            ->where('project_id', $project->id)
            ->whereIn('status', ['Approved', 'Paid'])
            ->whereNotNull('cost_item_id')
            ->selectRaw('cost_item_id, SUM(amount) as total_actual')
            ->groupBy('cost_item_id')
            ->pluck('total_actual', 'cost_item_id');

        // 3. Calculate Cost Items and Cumulative Ledger
        $costItems = $project->costItems()
            ->with('category')
            ->get()
            ->sortBy(function (ProjectCostItem $item) {
                $catOrder = $item->category?->sort_order ?? 999;

                return sprintf('%05d-%05d-%010d', $catOrder, $item->sort_order, $item->id);
            });

        $cumulativeCost = 0.0;
        $purchasePrice = (float) ($project->total_land_price ?: $project->total_purchase_price);

        foreach ($costItems as $item) {
            $amount = (float) $item->budgeted_amount;

            if (stripos($item->item_name, 'purchases price') !== false || stripos($item->item_name, 'purchase price') !== false) {
                if ($amount > 0) {
                    $purchasePrice = $amount;
                }
            }

            if ($approvedVoucherTotals->has($item->id)) {
                $item->actual_amount = round((float) $approvedVoucherTotals->get($item->id), 2);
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

        // 4. Sales & Revenue Calculation
        $lotsCount = $project->lots()->count();
        if ($lotsCount > 0) {
            $totalSales = (float) $project->lots()->sum('total_price');
            $avgSellingPrice = $saleablePerches > 0 ? round($totalSales / $saleablePerches, 2) : 0.0;
        } else {
            $avgSellingPrice = (float) ($project->avg_selling_price_per_perch > 0 ? $project->avg_selling_price_per_perch : 0);
            $totalSales = $avgSellingPrice > 0 ? round($saleablePerches * $avgSellingPrice, 2) : (float) $project->total_projected_sales;
            if ($totalSales > 0 && $saleablePerches > 0 && $avgSellingPrice == 0) {
                $avgSellingPrice = round($totalSales / $saleablePerches, 2);
            }
        }

        $project->total_projected_sales = round($totalSales, 2);
        $project->avg_selling_price_per_perch = round($avgSellingPrice, 2);

        // 5. Profit & Profit per Perch
        $projectedProfit = round($totalSales - $cumulativeCost, 2);
        $avgProfitPerPerch = $saleablePerches > 0 ? round($projectedProfit / $saleablePerches, 2) : 0.0;

        $project->projected_profit = $projectedProfit;
        $project->avg_profit_per_perch = $avgProfitPerPerch;

        // 6. Return on Investment (ROI)
        $roiOnCost = $cumulativeCost > 0 ? round(($projectedProfit / $cumulativeCost) * 100, 4) : 0.0;
        $roiOnSales = $totalSales > 0 ? round(($projectedProfit / $totalSales) * 100, 4) : 0.0;

        $sellingMonths = max(1, (int) ($project->selling_months ?: $project->selling_period_months ?: 6));
        $monthlyRoiOnCost = round($roiOnCost / $sellingMonths, 4);
        $monthlyRoiOnSales = round($roiOnSales / $sellingMonths, 4);

        $project->roi_on_cost = $roiOnCost;
        $project->roi_on_sales = $roiOnSales;
        $project->monthly_roi_on_cost = $monthlyRoiOnCost;
        $project->monthly_roi_on_sales = $monthlyRoiOnSales;

        $project->saveQuietly();

        // 7. Synchronize Financial Feasibility record
        self::syncFinancialFeasibility($project);

        return $project;
    }

    /**
     * Synchronize or update the FinancialFeasibility entity.
     */
    public static function syncFinancialFeasibility(Project $project): FinancialFeasibility
    {
        $feasibility = $project->feasibility ?: new FinancialFeasibility(['project_id' => $project->id]);
        $settings = app(SystemSettingsService::class);

        $feasibility->outright_sales_pct = (float) ($project->expected_outright_pct ?: $feasibility->outright_sales_pct ?: 75.0);
        $feasibility->bank_loan_pct = (float) ($project->expected_bank_loan_pct ?: $feasibility->bank_loan_pct ?: 0.0);
        $feasibility->ep_pct = (float) ($project->expected_ep_pct ?: $feasibility->ep_pct ?: 25.0);

        $feasibility->total_sales_value = $project->total_projected_sales;
        $feasibility->total_cost = $project->total_estimated_cost;
        $feasibility->profit_before_finance = $project->projected_profit;

        $landBankInterest = (float) ($project->land_bank_interest ?: $feasibility->land_bank_interest ?: $feasibility->finance_cost_land_bank);
        $bridgingInterest = (float) ($project->bridging_interest ?: $feasibility->bridging_interest ?: $feasibility->finance_cost_branch);
        $financeCost = $landBankInterest + $bridgingInterest;

        $feasibility->finance_cost_land_bank = $landBankInterest;
        $feasibility->finance_cost_branch = $bridgingInterest;
        $feasibility->land_bank_interest = $landBankInterest;
        $feasibility->bridging_interest = $bridgingInterest;
        $feasibility->profit_after_finance = round($project->projected_profit - $financeCost, 2);

        $feasibility->roi_on_cost = $project->roi_on_cost;
        $feasibility->roi_on_sales = $project->roi_on_sales;
        $feasibility->monthly_roi_on_cost = $project->monthly_roi_on_cost;
        $feasibility->monthly_roi_on_sales = $project->monthly_roi_on_sales;

        $feasibility->ep_dp_distribution_json = $project->ep_dp_distribution_json ?: $settings->getArray('ep_dp_distribution_json', []);
        $feasibility->ep_tenure_distribution_json = $project->ep_tenure_distribution_json ?: $settings->getArray('ep_tenure_distribution_json', []);
        $feasibility->monthly_sales_plan_json = $project->monthly_sales_plan_json ?: [];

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

    /**
     * Build the full 5-Tab Feasibility & Budget-vs-Actual Variance payload matching the REBS workbook.
     *
     * @return array<string, mixed>
     */
    public static function buildFiveTabFeasibilityReport(Project $project): array
    {
        $project = $project->loadMissing([
            'costItems.category',
            'developmentPlans',
            'reservations',
            'lots',
            'feasibility',
        ]);

        $feasibility = $project->feasibility ?: self::syncFinancialFeasibility($project);
        $settings = app(SystemSettingsService::class);
        $saleablePerches = max(0.0, (float) $project->saleable_perches);

        // Actual Approved/Paid Expense Vouchers grouped by category & item
        $vouchers = ExpenseVoucher::query()
            ->where('project_id', $project->id)
            ->whereIn('status', ['Approved', 'Paid'])
            ->get();

        $actualByCategory = $vouchers->groupBy('cost_category_id')
            ->map(fn ($group) => round((float) $group->sum('amount'), 2));
        $actualByItem = $vouchers->whereNotNull('cost_item_id')
            ->groupBy('cost_item_id')
            ->map(fn ($group) => round((float) $group->sum('amount'), 2));
        $unmappedActual = round((float) $vouchers->whereNull('cost_category_id')->sum('amount'), 2);

        // TAB 1: Cost Estimate + Variance
        $categories = ProjectCostCategory::query()->orderBy('sort_order')->get();
        $itemsByCategory = $project->costItems->groupBy('category_id');
        $tab1Categories = [];
        $totalBudgeted = 0.0;
        $totalActual = 0.0;

        foreach ($categories as $category) {
            $catItems = $itemsByCategory->get($category->id, collect());
            $catBudget = round((float) $catItems->sum('budgeted_amount'), 2);
            $catActualFromVouchers = (float) $actualByCategory->get($category->id, 0.0);
            $catActual = round($catActualFromVouchers > 0 ? $catActualFromVouchers : (float) $catItems->sum('actual_amount'), 2);

            if ($catItems->isEmpty() && $catBudget == 0.0 && $catActual == 0.0) {
                continue;
            }

            $totalBudgeted += $catBudget;
            $totalActual += $catActual;

            $variance = round($catBudget - $catActual, 2);
            $variancePct = $catBudget > 0 ? round(($variance / $catBudget) * 100, 2) : 0.0;

            $tab1Categories[] = [
                'category_id' => $category->id,
                'code' => $category->code,
                'name' => $category->name,
                'cost_group' => $category->cost_group ?? 'development',
                'budgeted_total' => $catBudget,
                'actual_total' => $catActual,
                'variance_amount' => $variance,
                'variance_pct' => $variancePct,
                'cost_per_perch' => $saleablePerches > 0 ? round($catBudget / $saleablePerches, 2) : 0.0,
                'items' => $catItems->map(function (ProjectCostItem $item) use ($actualByItem) {
                    $budget = (float) $item->budgeted_amount;
                    $actual = (float) ($actualByItem->get($item->id) ?? $item->actual_amount);

                    return [
                        'id' => $item->id,
                        'item_name' => $item->item_name,
                        'rate_pct' => $item->rate_pct !== null ? (float) $item->rate_pct : null,
                        'budgeted_amount' => round($budget, 2),
                        'actual_amount' => round($actual, 2),
                        'variance_amount' => round($budget - $actual, 2),
                        'cumulative_cache' => (float) $item->cumulative_cache,
                        'cost_per_perch_cache' => (float) $item->cost_per_perch_cache,
                    ];
                })->values()->all(),
            ];
        }

        $totalActual += $unmappedActual;
        $totalBudgeted = round($totalBudgeted, 2);
        $totalActual = round($totalActual, 2);
        $totalVariance = round($totalBudgeted - $totalActual, 2);
        $totalVariancePct = $totalBudgeted > 0 ? round(($totalVariance / $totalBudgeted) * 100, 2) : 0.0;

        // TAB 2: Development Plan (Monthly % & Cash Outflows)
        $monthsCount = max(1, (int) ($project->project_period_months ?: 9));
        $plansByRow = $project->developmentPlans->groupBy(fn ($p) => ($p->category_id ?? 0) . ':' . ($p->cost_item_id ?? 0));
        $monthlyOutflows = array_fill(1, $monthsCount, 0.0);
        $tab2Rows = [];

        foreach ($plansByRow as $key => $entries) {
            $first = $entries->first();
            $cat = $categories->firstWhere('id', $first->category_id);
            $itemBudget = $first->cost_item_id
                ? (float) ($project->costItems->firstWhere('id', $first->cost_item_id)?->budgeted_amount ?? 0)
                : (float) $project->costItems->where('category_id', $first->category_id)->sum('budgeted_amount');

            $monthPercentages = [];
            $rowPctSum = 0.0;

            for ($m = 1; $m <= $monthsCount; $m++) {
                $pct = (float) ($entries->firstWhere('month_number', $m)?->percentage ?? 0.0);
                $monthPercentages[$m] = $pct;
                $rowPctSum += $pct;
                $monthlyOutflows[$m] = round($monthlyOutflows[$m] + ($itemBudget * ($pct / 100)), 2);
            }

            $tab2Rows[] = [
                'title' => $first->item_title ?: ($cat?->name ?? 'Development Activity'),
                'budgeted_amount' => round($itemBudget, 2),
                'months' => $monthPercentages,
                'total_pct' => round($rowPctSum, 2),
                'is_valid_100' => abs($rowPctSum - 100.0) <= 0.05,
            ];
        }

        // TAB 3: Sales Report
        $lotCount = $project->lots->count();
        $soldLots = $project->lots->where('status', 'Sold')->count();
        $reservedLots = $project->lots->where('status', 'Reserved')->count();
        $availableLots = $project->lots->where('status', 'Available')->count();

        $tab3Sales = [
            'total_perches' => (float) $project->total_perches,
            'reservations_perches' => (float) $project->total_reservations_perches,
            'saleable_perches' => $saleablePerches,
            'commercial_extent_perches' => (float) ($project->commercial_extent_perches ?: $project->commercial_perches),
            'residential_extent_perches' => (float) ($project->residential_extent_perches ?: $project->residential_perches),
            'total_estimated_cost' => (float) $project->total_estimated_cost,
            'avg_cost_per_perch' => (float) $project->cost_per_perch,
            'total_selling_value' => (float) $project->total_projected_sales,
            'avg_selling_price_per_perch' => (float) $project->avg_selling_price_per_perch,
            'gross_profit' => (float) $project->projected_profit,
            'avg_profit_per_perch' => (float) $project->avg_profit_per_perch,
            'lot_summary' => [
                'total_lots' => $lotCount,
                'available' => $availableLots,
                'reserved' => $reservedLots,
                'sold' => $soldLots,
            ],
        ];

        // TAB 4: Financial Report (5-Year Income & ROI)
        $outrightPct = (float) ($feasibility->outright_sales_pct ?? 75.0);
        $bankLoanPct = (float) ($feasibility->bank_loan_pct ?? 0.0);
        $epPct = (float) ($feasibility->ep_pct ?? 25.0);
        $totalSales = (float) $project->total_projected_sales;

        $outrightSales = round($totalSales * ($outrightPct / 100), 2);
        $bankLoanSales = round($totalSales * ($bankLoanPct / 100), 2);
        $epSales = (float) $feasibility->ep_sales_amount;

        $financeLandBank = (float) ($feasibility->land_bank_interest ?: $feasibility->finance_cost_land_bank);
        $financeBridging = (float) ($feasibility->bridging_interest ?: $feasibility->finance_cost_branch);
        $totalFinanceCost = round($financeLandBank + $financeBridging, 2);

        $year1RealEstateInc = round($outrightSales + $bankLoanSales + (float) $feasibility->ep_down_payment_amount, 2);
        $fiveYearTable = [
            1 => [
                'year' => 1,
                'real_estate_income' => $year1RealEstateInc,
                'ep_income_rental' => (float) $feasibility->year_1_ep_principal,
                'ep_income_interest' => (float) $feasibility->year_1_ep_interest,
            ],
            2 => [
                'year' => 2,
                'real_estate_income' => 0.0,
                'ep_income_rental' => (float) $feasibility->year_2_ep_principal,
                'ep_income_interest' => (float) $feasibility->year_2_ep_interest,
            ],
            3 => [
                'year' => 3,
                'real_estate_income' => 0.0,
                'ep_income_rental' => (float) $feasibility->year_3_ep_principal,
                'ep_income_interest' => (float) $feasibility->year_3_ep_interest,
            ],
            4 => [
                'year' => 4,
                'real_estate_income' => 0.0,
                'ep_income_rental' => (float) $feasibility->year_4_ep_principal,
                'ep_income_interest' => (float) $feasibility->year_4_ep_interest,
            ],
            5 => [
                'year' => 5,
                'real_estate_income' => 0.0,
                'ep_income_rental' => (float) $feasibility->year_5_ep_principal,
                'ep_income_interest' => (float) $feasibility->year_5_ep_interest,
            ],
        ];

        foreach ($fiveYearTable as $yr => $row) {
            $fiveYearTable[$yr]['total'] = round($row['real_estate_income'] + $row['ep_income_rental'] + $row['ep_income_interest'], 2);
        }

        $grossEpInterest = (float) $feasibility->total_ep_interest;
        $netEpInterest = round($grossEpInterest - $financeLandBank, 2);

        $profitBeforeFin = (float) $project->projected_profit;
        $profitAfterFin = round($profitBeforeFin - $totalFinanceCost, 2);
        $sellingMonths = max(1, (int) ($project->selling_months ?: $project->selling_period_months ?: 6));
        $afterRoiCost = $totalBudgeted > 0 ? round(($profitAfterFin / $totalBudgeted) * 100, 4) : 0.0;
        $afterRoiSales = $totalSales > 0 ? round(($profitAfterFin / $totalSales) * 100, 4) : 0.0;

        $tab4Financial = [
            'outright_sales' => $outrightSales,
            'bank_loan_sales' => $bankLoanSales,
            'ep_sales' => $epSales,
            'profit_before_finance' => $profitBeforeFin,
            'profit_after_finance' => $profitAfterFin,
            'roi_before_finance' => [
                'on_cost_pct' => (float) $project->roi_on_cost,
                'on_sales_pct' => (float) $project->roi_on_sales,
                'monthly_on_cost_pct' => (float) $project->monthly_roi_on_cost,
                'monthly_on_sales_pct' => (float) $project->monthly_roi_on_sales,
            ],
            'roi_after_finance' => [
                'on_cost_pct' => $afterRoiCost,
                'on_sales_pct' => $afterRoiSales,
                'monthly_on_cost_pct' => round($afterRoiCost / $sellingMonths, 4),
                'monthly_on_sales_pct' => round($afterRoiSales / $sellingMonths, 4),
            ],
            'ep_summary' => [
                'ep_sales_amount' => $epSales,
                'ep_down_payment' => (float) $feasibility->ep_down_payment_amount,
                'ep_investment_principal' => (float) $feasibility->ep_investment_principal,
                'total_ep_interest_gross' => $grossEpInterest,
                'total_ep_rentals' => (float) $feasibility->total_ep_rentals,
                'land_bank_interest' => $financeLandBank,
                'bridging_interest' => $financeBridging,
                'net_ep_interest' => $netEpInterest,
            ],
            'five_year_income_table' => array_values($fiveYearTable),
        ];

        // TAB 5: Costing & Marketing Summary (5 High-Level Cost Groups + Mix + Sales Plan)
        $groupLabels = ProjectCostCategory::COST_GROUPS;
        $groupSummary = [];
        foreach ($groupLabels as $groupKey => $groupLabel) {
            $matching = collect($tab1Categories)->where('cost_group', $groupKey);
            $budget = round((float) $matching->sum('budgeted_total'), 2);
            $actual = round((float) $matching->sum('actual_total'), 2);

            if ($groupKey === 'financing' && $budget == 0.0 && $totalFinanceCost > 0.0) {
                $budget = $totalFinanceCost;
            }

            $groupSummary[$groupKey] = [
                'label' => $groupLabel,
                'budgeted_total' => $budget,
                'actual_total' => $actual,
                'variance_amount' => round($budget - $actual, 2),
                'per_perch' => $saleablePerches > 0 ? round($budget / $saleablePerches, 2) : 0.0,
            ];
        }

        $monthlySalesPlan = $feasibility->monthly_sales_plan_json ?: [];

        return [
            'summary' => [
                'total_budgeted_cost' => $totalBudgeted > 0 ? $totalBudgeted : (float) $project->total_estimated_cost,
                'total_actual_cost' => $totalActual,
                'total_variance_amount' => $totalVariance,
                'total_variance_pct' => $totalVariancePct,
                'selling_months' => $sellingMonths,
                'development_months' => (int) ($project->development_months ?: $project->development_period_months ?: 3),
            ],
            'tab1_cost_estimate' => $tab1Categories,
            'tab2_development_plan' => [
                'months_count' => $monthsCount,
                'rows' => $tab2Rows,
                'monthly_cash_outflows' => $monthlyOutflows,
            ],
            'tab3_sales_report' => $tab3Sales,
            'tab4_financial_report' => $tab4Financial,
            'tab5_costing_marketing' => [
                'cost_groups' => $groupSummary,
                'expected_sales_mix' => [
                    'outright_pct' => $outrightPct,
                    'bank_loan_pct' => $bankLoanPct,
                    'ep_pct' => $epPct,
                ],
                'ep_dp_distribution' => $feasibility->ep_dp_distribution_json ?: $settings->getArray('ep_dp_distribution_json', []),
                'ep_tenure_distribution' => $feasibility->ep_tenure_distribution_json ?: $settings->getArray('ep_tenure_distribution_json', []),
                'monthly_sales_plan' => $monthlySalesPlan,
            ],
        ];
    }
}
