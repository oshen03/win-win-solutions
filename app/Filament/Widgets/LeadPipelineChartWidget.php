<?php

namespace App\Filament\Widgets;

use App\Models\BrokerageLead;
use Filament\Widgets\ChartWidget;

class LeadPipelineChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Brokerage Leads by Pipeline Stage';

    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected function getData(): array
    {
        $stages = [
            'New' => 'New Leads',
            'Inspection Scheduled' => 'Inspection Scheduled',
            'Negotiation' => 'Under Negotiation',
            'Closed - Deal Won' => 'Deal Won',
            'Lost' => 'Lost',
        ];

        $counts = [];
        $labels = [];
        foreach ($stages as $key => $label) {
            $labels[] = $label;
            $counts[] = BrokerageLead::where('stage', $key)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Leads Count',
                    'data' => $counts,
                    'backgroundColor' => [
                        '#78909c',
                        '#f57c00',
                        '#0288d1',
                        '#2e7d32',
                        '#c62828',
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    /**
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => ['display' => false],
                'y' => ['display' => false],
            ],
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
