<?php

namespace App\Filament\Widgets;

use App\Models\BrokerageCommission;
use App\Models\Customer;
use App\Models\ExpenseVoucher;
use App\Models\ProjectReservation;
use Filament\Widgets\Widget;

class MarketingRoiWidget extends Widget
{
    protected static string $view = 'filament.widgets.marketing-roi-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected function getViewData(): array
    {
        $spendByChannel = ExpenseVoucher::query()
            ->whereNotNull('marketing_channel')
            ->whereIn('status', ['Approved', 'Paid'])
            ->selectRaw('marketing_channel, SUM(amount) as total_spend')
            ->groupBy('marketing_channel')
            ->pluck('total_spend', 'marketing_channel');

        $channelMetrics = [];
        foreach (ExpenseVoucher::MARKETING_CHANNELS as $channelKey => $channelLabel) {
            $spend = round((float) $spendByChannel->get($channelKey, 0.0), 2);
            $leadSourceMatch = match ($channelKey) {
                'Facebook' => 'Facebook',
                'ikman_lk' => 'ikman_lk',
                default => null,
            };

            $leads = $leadSourceMatch
                ? Customer::query()->where('lead_source', $leadSourceMatch)->count()
                : 0;

            $sales = $leadSourceMatch
                ? ProjectReservation::query()
                    ->salesContracts()
                    ->whereIn('status', ['Confirmed', 'Settled'])
                    ->whereHas('customer', fn ($q) => $q->where('lead_source', $leadSourceMatch))
                    ->count()
                : 0;

            if ($spend <= 0 && $leads === 0 && $sales === 0) {
                continue;
            }

            $channelMetrics[] = [
                'channel' => $channelLabel,
                'ad_spend' => $spend,
                'leads' => $leads,
                'sales' => $sales,
                'cpl' => $leads > 0 ? round($spend / $leads, 2) : null,
                'cps' => $sales > 0 ? round($spend / $sales, 2) : null,
            ];
        }

        $projectSpend = ExpenseVoucher::query()
            ->whereNotNull('project_id')
            ->whereIn('status', ['Approved', 'Paid'])
            ->with('project')
            ->selectRaw('project_id, SUM(amount) as total_spend')
            ->groupBy('project_id')
            ->get()
            ->map(function ($row): array {
                $salesCount = ProjectReservation::query()
                    ->salesContracts()
                    ->where('project_id', $row->project_id)
                    ->whereIn('status', ['Confirmed', 'Settled'])
                    ->count();
                $spend = round((float) $row->total_spend, 2);

                return [
                    'project_name' => $row->project?->name ?? 'Project #' . $row->project_id,
                    'ad_spend' => $spend,
                    'sales' => $salesCount,
                    'cps' => $salesCount > 0 ? round($spend / $salesCount, 2) : null,
                ];
            })
            ->all();

        $totalSpend = round((float) ExpenseVoucher::whereNotNull('marketing_channel')->whereIn('status', ['Approved', 'Paid'])->sum('amount'), 2);
        $totalLeads = Customer::count();
        $totalClosedSales = ProjectReservation::salesContracts()->whereIn('status', ['Confirmed', 'Settled'])->count()
            + BrokerageCommission::where('status', 'Paid')->count();

        return [
            'channelMetrics' => $channelMetrics,
            'projectSpend' => $projectSpend,
            'overall' => [
                'spend' => $totalSpend,
                'leads' => $totalLeads,
                'sales' => $totalClosedSales,
                'cpl' => $totalLeads > 0 ? round($totalSpend / $totalLeads, 2) : 0.0,
                'cps' => $totalClosedSales > 0 ? round($totalSpend / $totalClosedSales, 2) : 0.0,
            ],
        ];
    }
}
