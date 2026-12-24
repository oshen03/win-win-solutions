<?php

namespace App\Actions\V1;

use App\Models\PropertyAd;
use Illuminate\Database\Eloquent\Collection;

class ListPropertyAdsAction
{
    /**
     * Standalone marketing Property Ads listing (no relationship to BrokerageProperty).
     *
     * @param  array{category?: ?string, search?: ?string, district?: ?string}  $filters
     * @return array{ads: Collection<int, PropertyAd>, categories: list<string>, districts: list<string>}
     */
    public function execute(array $filters = []): array
    {
        $query = PropertyAd::query()
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc');

        $category = isset($filters['category']) ? trim((string) $filters['category']) : '';
        if ($category !== '' && strtolower($category) !== 'all') {
            $query->where('category', $category);
        }

        $district = isset($filters['district']) ? trim((string) $filters['district']) : '';
        if ($district !== '' && strtolower($district) !== 'all') {
            $query->where('location', 'like', '%' . $district . '%');
        }

        $search = isset($filters['search']) ? trim((string) $filters['search']) : '';
        if ($search !== '') {
            $term = '%' . $search . '%';
            $query->where(static function ($subQuery) use ($term): void {
                $subQuery->where('title', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('badge', 'like', $term);
            });
        }

        $allActive = PropertyAd::query()
            ->where('is_active', true)
            ->get(['category', 'location']);

        $categories = $allActive
            ->pluck('category')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();

        $districts = $allActive
            ->pluck('location')
            ->filter()
            ->map(static function (string $loc): string {
                $parts = array_map('trim', explode(',', $loc));

                return (string) end($parts);
            })
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();

        return [
            'ads' => $query->get(),
            'categories' => $categories,
            'districts' => $districts,
        ];
    }
}
