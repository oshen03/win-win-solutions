<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectProfitChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Project Financial Comparison (Cost vs Sales vs Profit)';

    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected function getData(): array
    {
        $projects = Project::latest()->take(6)->get();

        $labels = [];
        $costData = [];
        $salesData = [];
        $profitData = [];

        foreach ($projects as $prj) {
            $labels[] = substr($prj->name, 0, 18);
            $costData[] = round((float) $prj->total_estimated_cost / 1000000, 2);
            $salesData[] = round((float) $prj->total_projected_sales / 1000000, 2);
            $profitData[] = round((float) $prj->projected_profit / 1000000, 2);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Cost (LKR Millions)',
                    'data' => $costData,
                    'backgroundColor' => '#b71c1c',
                ],
                [
                    'label' => 'Projected Sales (LKR Millions)',
                    'data' => $salesData,
                    'backgroundColor' => '#1565c0',
                ],
                [
                    'label' => 'Net Profit (LKR Millions)',
                    'data' => $profitData,
                    'backgroundColor' => '#2e7d32',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
