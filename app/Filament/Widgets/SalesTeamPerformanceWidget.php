<?php

namespace App\Filament\Widgets;

use App\Models\CommissionPayoutSplit;
use App\Models\ProjectReservation;
use App\Models\StaffProfile;
use Filament\Widgets\Widget;

class SalesTeamPerformanceWidget extends Widget
{
    protected static string $view = 'filament.widgets.sales-team-performance-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected function getViewData(): array
    {
        $month = now()->format('Y-m');
        $staffRows = StaffProfile::query()
            ->where('status', 'Active')
            ->whereHas('salesTargets', fn ($q) => $q->where('target_month', $month))
            ->orWhere(function ($q): void {
                $q->where('status', 'Active')->where('department', 'Real_Estate_Sales');
            })
            ->with(['salesTargets' => fn ($q) => $q->where('target_month', $month)])
            ->get()
            ->map(function (StaffProfile $staff): array {
                $targetValue = (float) ($staff->salesTargets->first()?->target_sales_value ?? 0);
                $actualSales = $staff->user_id
                    ? round((float) ProjectReservation::salesContracts()
                        ->where('sales_officer_id', $staff->user_id)
                        ->whereIn('status', ['Confirmed', 'Settled'])
                        ->whereYear('reservation_date', now()->year)
                        ->whereMonth('reservation_date', now()->month)
                        ->sum('net_selling_price'), 2)
                    : 0.0;
                $commissions = $staff->user_id
                    ? round((float) CommissionPayoutSplit::where('user_id', $staff->user_id)
                        ->whereIn('status', ['Approved', 'Paid'])
                        ->sum('payout_amount'), 2)
                    : 0.0;

                return [
                    'employee_code' => $staff->employee_code,
                    'name' => $staff->full_name,
                    'designation' => $staff->designation,
                    'target_value' => $targetValue,
                    'actual_sales' => $actualSales,
                    'achievement_pct' => $targetValue > 0 ? round(($actualSales / $targetValue) * 100, 1) : 0.0,
                    'commissions' => $commissions,
                ];
            })
            ->sortByDesc('actual_sales')
            ->values()
            ->all();

        return [
            'month' => $month,
            'leaderboard' => $staffRows,
        ];
    }
}
