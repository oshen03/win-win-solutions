<?php

namespace App\Http\Resources\V1;

use App\Support\MediaUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Public API resource for Land Development Projects.
 * Strictly strips landowner/introducer PII and private acquisition purchase prices.
 */
class ProjectResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $lotsLoaded = $this->relationLoaded('lots');
        $lotsCount = $lotsLoaded
            ? $this->lots->count()
            : ($this->lots_count ?? 0);
        $availableLotsCount = $lotsLoaded
            ? $this->lots->where('status', 'Available')->count()
            : ($this->available_lots_count ?? null);

        $gallery = $this->getMedia('photos')->map(static fn ($media): array => [
            'id' => $media->id,
            'url' => MediaUrl::absolute($media->getFullUrl()),
            'name' => $media->name,
        ])->values()->all();

        $lotMaps = $this->getMedia('lot_maps')->map(static fn ($media): array => [
            'id' => $media->id,
            'url' => MediaUrl::absolute($media->getFullUrl()),
            'name' => $media->name,
        ])->values()->all();

        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'location' => $this->location,
            'branch' => $this->branch,
            'status' => $this->status,
            'approvalStage' => $this->approval_stage,
            'timeline' => [
                'dateOfPurchase' => $this->date_of_purchase?->toDateString(),
                'sellingStartsOn' => $this->selling_starts_on?->toDateString(),
                'projectPeriodMonths' => (int) $this->project_period_months,
                'developmentPeriodMonths' => (int) $this->development_period_months,
                'sellingPeriodMonths' => (int) $this->selling_period_months,
            ],
            'extent' => [
                'acres' => (float) $this->acs,
                'roods' => (float) $this->rds,
                'perches' => (float) $this->pcs,
                'totalPerches' => (float) $this->total_perches,
                'reservationsPerches' => (float) $this->total_reservations_perches,
                'saleablePerches' => (float) $this->saleable_perches,
                'commercialPerches' => (float) $this->commercial_perches,
                'residentialPerches' => (float) $this->residential_perches,
            ],
            'financials' => [
                'currency' => 'LKR',
                'totalEstimatedCost' => (float) $this->total_estimated_cost,
                'costPerPerch' => (float) $this->cost_per_perch,
                'totalProjectedSales' => (float) $this->total_projected_sales,
                'avgSellingPricePerPerch' => (float) $this->avg_selling_price_per_perch,
                'projectedProfit' => (float) $this->projected_profit,
                'avgProfitPerPerch' => (float) $this->avg_profit_per_perch,
                'roiOnCost' => (float) $this->roi_on_cost,
                'roiOnSales' => (float) $this->roi_on_sales,
                'monthlyRoiOnCost' => (float) $this->monthly_roi_on_cost,
                'monthlyRoiOnSales' => (float) $this->monthly_roi_on_sales,
            ],
            'notes' => $this->notes,
            'lotsCount' => (int) $lotsCount,
            'availableLotsCount' => $availableLotsCount !== null ? (int) $availableLotsCount : null,
            'lots' => ProjectLotResource::collection($this->whenLoaded('lots')),
            'reservations' => ProjectReservationResource::collection($this->whenLoaded('reservations')),
            'valuableItems' => ProjectValuableItemResource::collection($this->whenLoaded('valuableItems')),
            'governance' => [
                'assistantManager' => [
                    'role' => 'Assistant Manager',
                    'name' => $this->whenLoaded('assistantManager', fn () => $this->assistantManager?->name) ?? 'Verified',
                    'approvedAt' => $this->assistant_manager_approved_at?->toIso8601String(),
                    'isApproved' => $this->assistant_manager_approved_at !== null,
                ],
                'accountsManager' => [
                    'role' => 'Manager Accounts',
                    'name' => $this->whenLoaded('accountsManager', fn () => $this->accountsManager?->name) ?? 'Accounts Audit',
                    'approvedAt' => $this->accounts_manager_approved_at?->toIso8601String(),
                    'isApproved' => $this->accounts_manager_approved_at !== null,
                ],
                'branchManager' => [
                    'role' => 'Branch Manager',
                    'name' => $this->whenLoaded('branchManager', fn () => $this->branchManager?->name) ?? 'Branch Review',
                    'approvedAt' => $this->branch_manager_approved_at?->toIso8601String(),
                    'isApproved' => $this->branch_manager_approved_at !== null,
                ],
                'director' => [
                    'role' => 'Director Board',
                    'name' => $this->whenLoaded('director', fn () => $this->director?->name) ?? 'Board Authorization',
                    'approvedAt' => $this->director_approved_at?->toIso8601String(),
                    'isApproved' => $this->director_approved_at !== null,
                ],
            ],
            'reports' => [
                'pdfUrl' => url('/api/v1/projects/' . rawurlencode($this->code) . '/reports/pdf'),
                'excelUrl' => url('/api/v1/projects/' . rawurlencode($this->code) . '/reports/excel'),
            ],
            'gallery' => $gallery,
            'lotMaps' => $lotMaps,
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
