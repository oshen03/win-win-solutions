<?php

namespace App\Actions\V1;

use App\Models\BrokerageProperty;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListPropertiesAction
{
    /**
     * @param  array<string, mixed>  $filters
     * @return array{paginator: LengthAwarePaginator, facets: array<string, mixed>}
     */
    public function execute(array $filters = []): array
    {
        $query = BrokerageProperty::query()
            ->where('status', 'Published')
            ->with('media');

        if (! empty($filters['district'])) {
            $query->where('district', $filters['district']);
        }

        if (! empty($filters['property_type'])) {
            $query->where('property_type', $filters['property_type']);
        }

        if (! empty($filters['price_range'])) {
            match ($filters['price_range']) {
                'under_20m' => $query->where('asking_price', '<', 20_000_000),
                '20m_50m' => $query->whereBetween('asking_price', [20_000_000, 50_000_000]),
                'above_50m' => $query->where('asking_price', '>', 50_000_000),
                default => null,
            };
        }

        if (isset($filters['featured']) && $filters['featured'] !== null) {
            $query->where('is_featured', (bool) $filters['featured']);
        }

        if (! empty($filters['search'])) {
            $term = '%' . trim((string) $filters['search']) . '%';
            $query->where(static function ($subQuery) use ($term): void {
                $subQuery->where('title', 'like', $term)
                    ->orWhere('city', 'like', $term)
                    ->orWhere('district', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        $perPage = min(max((int) ($filters['per_page'] ?? 9), 1), 50);

        $paginator = $query->latest()->paginate($perPage)->withQueryString();

        $facets = [
            'districts' => BrokerageProperty::query()
                ->where('status', 'Published')
                ->whereNotNull('district')
                ->distinct()
                ->orderBy('district')
                ->pluck('district')
                ->values()
                ->all(),
            'propertyTypes' => BrokerageProperty::query()
                ->where('status', 'Published')
                ->whereNotNull('property_type')
                ->distinct()
                ->orderBy('property_type')
                ->pluck('property_type')
                ->values()
                ->all(),
            'priceRanges' => [
                ['value' => 'under_20m', 'label' => 'Under Rs. 20 Million'],
                ['value' => '20m_50m', 'label' => 'Rs. 20M - Rs. 50M'],
                ['value' => 'above_50m', 'label' => 'Above Rs. 50 Million'],
            ],
        ];

        return [
            'paginator' => $paginator,
            'facets' => $facets,
        ];
    }
}
