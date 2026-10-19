<?php

namespace App\Filament\Widgets;

use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalProjects = Project::count();
        $totalPerches = Project::sum('total_perches');
        $totalSales = Project::sum('total_projected_sales');
        $totalProfit = Project::sum('projected_profit');
        $avgRoi = Project::where('roi_on_cost', '>', 0)->avg('roi_on_cost') ?: 0;

        $activeListings = BrokerageProperty::where('status', 'Published')->count();
        $activeLeads = BrokerageLead::whereIn('stage', ['New', 'Inspection Scheduled', 'Negotiation'])->count();

        return [
            Stat::make('Land Projects Portfolio', $totalProjects . ' Projects (' . number_format($totalPerches, 1) . ' Pcs)')
                ->description('Total Land Development Projects')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('primary'),

            Stat::make('Projected Sales Portfolio', 'Rs. ' . number_format($totalSales / 1000000, 2) . ' M')
                ->description('Estimated Gross Development Revenue')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),

            Stat::make('Projected Net Profit', 'Rs. ' . number_format($totalProfit / 1000000, 2) . ' M')
                ->description('Avg ROI on Cost: ' . number_format($avgRoi, 2) . '%')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('success'),

            Stat::make('Real Estate Brokering', $activeListings . ' Active Properties')
                ->description($activeLeads . ' Active Buyer Leads in Pipeline')
                ->descriptionIcon('heroicon-m-home-modern')
                ->color('warning'),
        ];
    }
}
