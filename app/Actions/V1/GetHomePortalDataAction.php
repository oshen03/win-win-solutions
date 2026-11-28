<?php

namespace App\Actions\V1;

use App\Models\BrokerageProperty;
use App\Models\Project;
use App\Models\PropertyAd;
use App\Services\PortalCatalogService;
use Illuminate\Database\Eloquent\Collection;

class GetHomePortalDataAction
{
    public function __construct(
        private readonly PortalCatalogService $catalogService
    ) {}

    /**
     * @return array{
     *   propertyAds: Collection<int, PropertyAd>,
     *   featuredProperties: Collection<int, BrokerageProperty>,
     *   activeProjects: Collection<int, Project>,
     *   stats: array<string, float|int>,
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

        $featuredProperties = BrokerageProperty::query()
            ->where('status', 'Published')
            ->where('is_featured', true)
            ->with('media')
            ->latest()
            ->take(6)
            ->get();

        $activeProjects = Project::query()
            ->whereIn('status', ['Approved', 'Selling', 'In Development'])
            ->with(['lots', 'reservations', 'media', 'assistantManager', 'accountsManager', 'branchManager', 'director'])
            ->latest()
            ->take(3)
            ->get();

        return [
            'propertyAds' => $propertyAds,
            'featuredProperties' => $featuredProperties,
            'activeProjects' => $activeProjects,
            'stats' => [
                'totalPerches' => (float) Project::sum('total_perches'),
                'totalProjectValue' => (float) Project::sum('total_projected_sales'),
                'activeListingsCount' => BrokerageProperty::where('status', 'Published')->count(),
                'activePropertyAdsCount' => $propertyAds->count(),
                'activeProjectsCount' => Project::whereIn('status', ['Approved', 'Selling', 'In Development', 'Completed'])->count(),
            ],
            'services' => $this->catalogService->getServices(),
            'highlights' => $this->catalogService->getRealEstateHighlights(),
            'officeLocationGuide' => $this->catalogService->getOfficeLocationGuide(),
            'company' => $this->catalogService->getCompanyProfile(),
            'meta' => $this->catalogService->getPageMeta('home'),
        ];
    }
}
