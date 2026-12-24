<?php

namespace App\Services;

use App\Models\ExpenseVoucher;
use App\Models\PaymentReceipt;
use App\Models\Project;
use App\Models\ProjectCostCategory;
use App\Models\ProjectCostItem;
use App\Models\ProjectOwnerPayment;
use App\Models\ProjectReservation;
use Illuminate\Support\Collection;

class ProjectProfitLossService
{
    /**
     * Summarize P&L metrics across all projects and return portfolio totals + per-project rows.
     *
     * @return array{portfolio: array<string, float|int>, projects: list<array<string, mixed>>}
     */
    public function summarizePortfolio(): array
    {
        $projects = Project::query()
            ->with(['lots', 'costItems.category', 'ownerPayments'])
            ->orderBy('name')
            ->get();

        $rows = [];
        $totals = [
            'project_count' => $projects->count(),
            'total_lots' => 0,
            'sold_lots' => 0,
            'reserved_lots' => 0,
            'available_lots' => 0,
            'budgeted_cost' => 0.0,
            'actual_spend' => 0.0,
            'projected_revenue' => 0.0,
            'contracted_sales' => 0.0,
            'cash_collected' => 0.0,
            'projected_profit' => 0.0,
            'cash_pnl' => 0.0,
            'avg_roi_pct' => 0.0,
        ];

        foreach ($projects as $project) {
            $summary = $this->summarizeProject($project);
            $rows[] = $summary;

            $totals['total_lots'] += $summary['total_lots'];
            $totals['sold_lots'] += $summary['sold_lots'];
            $totals['reserved_lots'] += $summary['reserved_lots'];
            $totals['available_lots'] += $summary['available_lots'];
            $totals['budgeted_cost'] += $summary['budgeted_cost'];
            $totals['actual_spend'] += $summary['actual_spend'];
            $totals['projected_revenue'] += $summary['projected_revenue'];
            $totals['contracted_sales'] += $summary['contracted_sales'];
            $totals['cash_collected'] += $summary['cash_collected'];
            $totals['projected_profit'] += $summary['projected_profit'];
            $totals['cash_pnl'] += $summary['cash_pnl'];
        }

        $totals['budgeted_cost'] = round($totals['budgeted_cost'], 2);
        $totals['actual_spend'] = round($totals['actual_spend'], 2);
        $totals['projected_revenue'] = round($totals['projected_revenue'], 2);
        $totals['contracted_sales'] = round($totals['contracted_sales'], 2);
        $totals['cash_collected'] = round($totals['cash_collected'], 2);
        $totals['projected_profit'] = round($totals['projected_profit'], 2);
        $totals['cash_pnl'] = round($totals['cash_pnl'], 2);
        $totals['avg_roi_pct'] = $totals['budgeted_cost'] > 0
            ? round(($totals['projected_profit'] / $totals['budgeted_cost']) * 100, 2)
            : 0.0;

        return [
            'portfolio' => $totals,
            'projects' => $rows,
        ];
    }

    /**
     * Full P&L breakdown for a single project (revenue by mode, cost by category, variance, cash recovery).
     *
     * @return array<string, mixed>
     */
    public function summarizeProject(Project $project): array
    {
        $lots = $project->lots;
        $totalLots = $lots->count();
        $soldLots = $lots->where('status', 'Sold')->count();
        $reservedLots = $lots->where('status', 'Reserved')->count();
        $availableLots = $lots->where('status', 'Available')->count();
        $unsoldInventoryValue = round((float) $lots->where('status', 'Available')->sum(fn ($l) => (float) ($l->total_price ?: ((float) $l->lot_extent * (float) $l->perch_price))), 2);

        $activeSales = ProjectReservation::query()
            ->salesContracts()
            ->where('project_id', $project->id)
            ->whereNotIn('status', ['Cancelled', 'Resold'])
            ->get();

        $contractedSales = round((float) $activeSales->sum('net_selling_price'), 2);

        $postedReceipts = round((float) PaymentReceipt::query()
            ->where('project_id', $project->id)
            ->where('status', 'Posted')
            ->sum('amount'), 2);

        // Include legacy recorded payments if no posted receipts exist yet for seeded data
        $cashCollected = $postedReceipts > 0
            ? $postedReceipts
            : round((float) $activeSales->sum(fn ($s) => max((float) $s->current_payment, (float) $s->down_payment_paid)), 2);

        $receivables = round(max(0.0, $contractedSales - $cashCollected), 2);

        $landCost = (float) ($project->total_land_price ?: $project->total_purchase_price);
        $costItemsBudget = (float) $project->costItems->sum('estimated_cost');
        $budgetedCost = round((float) ($project->total_estimated_cost > 0 ? $project->total_estimated_cost : ($landCost + $costItemsBudget)), 2);

        $vouchers = ExpenseVoucher::query()
            ->where('project_id', $project->id)
            ->whereIn('status', ['Approved', 'Paid'])
            ->with('costCategory')
            ->get();

        $actualVoucherSpend = round((float) $vouchers->sum('amount'), 2);
        $costItemsActual = round((float) $project->costItems->sum('actual_cost'), 2);
        $actualSpend = round(max($actualVoucherSpend, $costItemsActual), 2);

        $projectedRevenue = round((float) ($project->total_projected_sales > 0 ? $project->total_projected_sales : ($contractedSales + $unsoldInventoryValue)), 2);
        $projectedProfit = round((float) ($project->projected_profit != 0 ? $project->projected_profit : ($projectedRevenue - $budgetedCost)), 2);
        $roiOnCostPct = $budgetedCost > 0 ? round(($projectedProfit / $budgetedCost) * 100, 2) : (float) $project->roi_on_cost;

        $contractedProfit = round($contractedSales - $budgetedCost, 2);
        $cashPnl = round($cashCollected - $actualSpend, 2);
        $budgetVariance = round($budgetedCost - $actualSpend, 2); // positive = under budget
        $costRecoveryPct = $budgetedCost > 0 ? round(min(999.9, ($cashCollected / $budgetedCost) * 100), 1) : 0.0;
        $soldPct = $totalLots > 0 ? round((($soldLots + $reservedLots) / $totalLots) * 100, 1) : 0.0;

        // Revenue by payment mode
        $revenueByMode = [];
        foreach (ProjectReservation::PURCHASE_MODES as $modeKey => $modeLabel) {
            $modeSales = $activeSales->where('purchase_mode', $modeKey);
            $modeContracted = round((float) $modeSales->sum('net_selling_price'), 2);
            $modeCollected = round((float) $modeSales->sum(fn ($s) => $s->total_paid_effective), 2);
            $revenueByMode[] = [
                'mode' => $modeLabel,
                'count' => $modeSales->count(),
                'contracted' => $modeContracted,
                'collected' => $modeCollected,
                'receivable' => round(max(0.0, $modeContracted - $modeCollected), 2),
            ];
        }

        // Cost breakdown by category (Budget vs Actual Vouchers)
        $categoryMap = [];
        foreach ($project->costItems as $item) {
            $catName = $item->category?->name ?? 'General Development';
            if (! isset($categoryMap[$catName])) {
                $categoryMap[$catName] = ['category' => $catName, 'budget' => 0.0, 'actual' => 0.0];
            }
            $categoryMap[$catName]['budget'] += (float) $item->estimated_cost;
            $categoryMap[$catName]['actual'] += (float) $item->actual_cost;
        }

        foreach ($vouchers as $voucher) {
            $catName = $voucher->costCategory?->name ?? 'Uncategorized Expense Vouchers';
            if (! isset($categoryMap[$catName])) {
                $categoryMap[$catName] = ['category' => $catName, 'budget' => 0.0, 'actual' => 0.0];
            }
            $categoryMap[$catName]['actual'] = max(
                $categoryMap[$catName]['actual'],
                (float) $vouchers->filter(fn ($v) => ($v->costCategory?->name ?? 'Uncategorized Expense Vouchers') === $catName)->sum('amount')
            );
        }

        if ($landCost > 0 && ! isset($categoryMap['Purchases Consideration'])) {
            $ownerDisbursed = (float) $project->ownerPayments->where('status', 'Disbursed')->sum('amount');
            $categoryMap['Purchases Consideration'] = [
                'category' => 'Purchases Consideration',
                'budget' => $landCost,
                'actual' => $ownerDisbursed,
            ];
        }

        $costBreakdown = collect($categoryMap)
            ->map(function (array $row): array {
                $budget = round($row['budget'], 2);
                $actual = round($row['actual'], 2);

                return [
                    'category' => $row['category'],
                    'budget' => $budget,
                    'actual' => $actual,
                    'variance' => round($budget - $actual, 2),
                ];
            })
            ->filter(fn (array $row): bool => $row['budget'] > 0 || $row['actual'] > 0)
            ->sortByDesc('budget')
            ->values()
            ->all();

        $ownerScheduled = round((float) $project->ownerPayments->where('status', '!=', 'Cancelled')->sum('amount'), 2);
        $ownerDisbursed = round((float) $project->ownerPayments->where('status', 'Disbursed')->sum('amount'), 2);

        return [
            'id' => $project->id,
            'code' => $project->code,
            'name' => $project->name,
            'branch' => $project->branch,
            'stage' => Project::STAGES[$project->lifecycle_stage] ?? (string) $project->lifecycle_stage,
            'total_lots' => $totalLots,
            'sold_lots' => $soldLots,
            'reserved_lots' => $reservedLots,
            'available_lots' => $availableLots,
            'sold_pct' => $soldPct,
            'unsold_inventory_value' => $unsoldInventoryValue,
            'land_cost' => round($landCost, 2),
            'budgeted_cost' => $budgetedCost,
            'actual_spend' => $actualSpend,
            'budget_variance' => $budgetVariance,
            'projected_revenue' => $projectedRevenue,
            'contracted_sales' => $contractedSales,
            'cash_collected' => $cashCollected,
            'receivables' => $receivables,
            'projected_profit' => $projectedProfit,
            'roi_on_cost_pct' => $roiOnCostPct,
            'contracted_profit' => $contractedProfit,
            'cash_pnl' => $cashPnl,
            'cost_recovery_pct' => $costRecoveryPct,
            'owner_scheduled' => $ownerScheduled,
            'owner_disbursed' => $ownerDisbursed,
            'revenue_by_mode' => $revenueByMode,
            'cost_breakdown' => $costBreakdown,
        ];
    }
}
