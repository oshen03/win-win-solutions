<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\LeadPipelineChartWidget;
use App\Filament\Widgets\MarketingRoiWidget;
use App\Filament\Widgets\ProjectProfitChartWidget;
use App\Filament\Widgets\ProjectProfitLossWidget;
use App\Filament\Widgets\SalesTeamPerformanceWidget;
use App\Support\RoleAccess;
use Filament\Pages\Page;

class ReportsPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static ?string $navigationLabel = 'Reports & Analytics';

    protected static ?string $title = 'Reports & Analytics';

    protected static ?string $slug = 'reports';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.reports-page';

    public static function canAccess(): bool
    {
        return RoleAccess::hasAny(auth()->user(), RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::ACCOUNTS));
    }

    /**
     * @return array<int, class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            ProjectProfitLossWidget::class,
            ProjectProfitChartWidget::class,
            LeadPipelineChartWidget::class,
            MarketingRoiWidget::class,
            SalesTeamPerformanceWidget::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|string|array
    {
        return 2;
    }
}
