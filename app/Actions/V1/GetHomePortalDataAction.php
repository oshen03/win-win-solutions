<?php

namespace App\Actions\V1;

use App\Models\PropertyAd;
use App\Services\PortalCatalogService;
use App\Services\SystemSettingsService;
use Illuminate\Database\Eloquent\Collection;

class GetHomePortalDataAction
{
    public function __construct(
        private readonly PortalCatalogService $catalogService,
        private readonly SystemSettingsService $settings
    ) {}

    /**
     * Public homepage payload.
     * Standalone Artwork & Property Ads drive public verified listings (no coupling to BrokerageProperty or internal Projects ERP).
     *
     * @return array{
     *   propertyAds: Collection<int, PropertyAd>,
     *   featuredProperties: Collection<int, \App\Models\BrokerageProperty>,
     *   activeProjects: Collection<int, \App\Models\Project>,
     *   stats: array<string, float|int>,
     *   brokerageFeePct: float,
     *   services: list<array<string, mixed>>,
     *   highlights: list<array<string, string>>,
     *   officeLocationGuide: list<array<string, mixed>>,
     *   company: array<string, mixed>,
     *   meta: array<string, mixed>
     * }
     */
    public function execute(): array
    {
        $propertyAds = PropertyAd::query()
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return [
            'propertyAds' => $propertyAds,
            'featuredProperties' => new Collection(),
            'activeProjects' => new Collection(),
            'stats' => [
                'totalPerches' => 0,
                'totalProjectValue' => 0,
                'activeListingsCount' => $propertyAds->count(),
                'activePropertyAdsCount' => $propertyAds->count(),
                'activeProjectsCount' => 0,
            ],
            'brokerageFeePct' => $this->settings->getFloat('default_brokerage_fee_pct', 3.0),
            'services' => $this->catalogService->getServices(),
            'highlights' => $this->catalogService->getRealEstateHighlights(),
            'officeLocationGuide' => $this->catalogService->getOfficeLocationGuide(),
            'company' => $this->catalogService->getCompanyProfile(),
            'meta' => $this->catalogService->getPageMeta('home'),
        ];
    }
}
