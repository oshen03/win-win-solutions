<?php

namespace App\Actions\V1;

use App\Models\PropertyAd;
use Illuminate\Database\Eloquent\Collection;

class ListPropertyAdsAction
{
    /**
     * @return array{ads: Collection<int, PropertyAd>, categories: list<string>}
     */
    public function execute(?string $category = null): array
    {
        $query = PropertyAd::query()
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc');

        if ($category !== null && trim($category) !== '' && strtolower(trim($category)) !== 'all') {
            $query->where('category', trim($category));
        }

        $categories = PropertyAd::query()
            ->where('is_active', true)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->values()
            ->all();

        return [
            'ads' => $query->get(),
            'categories' => $categories,
        ];
    }
}
