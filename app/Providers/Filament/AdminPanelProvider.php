<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\RequestPasswordReset;
use App\Filament\Resources\ProjectReservationResource;
use App\Filament\Widgets\LeadPipelineChartWidget;
use App\Filament\Widgets\MarketingRoiWidget;
use App\Filament\Widgets\ProjectProfitChartWidget;
use App\Filament\Widgets\ProjectProfitLossWidget;
use App\Filament\Widgets\RoleKpiStatsWidget;
use App\Filament\Widgets\RoleWorkQueueWidget;
use App\Filament\Widgets\SalesTeamPerformanceWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->passwordReset(RequestPasswordReset::class)
            ->profile(EditProfile::class, isSimple: false)
            ->brandName('Win Win Solutions')
            ->brandLogo(fn () => view('filament.components.brand-logo'))
            ->brandLogoHeight('2.8rem')
            ->favicon('/images/logo.png')
            ->font('Plus Jakarta Sans')
            ->colors([
                'primary' => Color::hex('#E53935'), // Win Win Crimson Red
                'danger' => Color::hex('#b71c1c'),
                'gray' => Color::Slate,
            ])
            ->darkMode(true)
            ->sidebarCollapsibleOnDesktop()
            ->unsavedChangesAlerts()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->navigationGroups([
                NavigationGroup::make('Sell'),
                NavigationGroup::make('Collect'),
                NavigationGroup::make('Projects'),
                NavigationGroup::make('After Sale'),
                NavigationGroup::make('Expenses'),
                NavigationGroup::make('Other Services')->collapsed(),
                NavigationGroup::make('Team')->collapsed(),
                NavigationGroup::make('Settings')->collapsed(),
            ])
            ->navigationItems([
                NavigationItem::make('New Sale')
                    ->group('Sell')
                    ->icon('heroicon-o-plus-circle')
                    ->sort(0)
                    ->visible(fn (): bool => ProjectReservationResource::canCreate())
                    ->url(fn (): string => ProjectReservationResource::getUrl('create')),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => view('filament.components.admin-theme-styles')->render(),
            )
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn (): string => view('filament.components.topbar-quick-actions')->render(),
            )
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\\Filament\\Clusters')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->widgets([
                RoleKpiStatsWidget::class,
                RoleWorkQueueWidget::class,
            ])
            ->livewireComponents([
                ProjectProfitLossWidget::class,
                ProjectProfitChartWidget::class,
                LeadPipelineChartWidget::class,
                MarketingRoiWidget::class,
                SalesTeamPerformanceWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->routes(function (): void {
                Route::redirect('/loan-accounts', '/admin/accounts/loan-accounts');
            });
    }
}
