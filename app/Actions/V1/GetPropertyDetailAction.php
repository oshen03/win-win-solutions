<?php

namespace App\Actions\V1;

use App\Models\BrokerageProperty;
use Illuminate\Database\Eloquent\Collection;

class GetPropertyDetailAction
{
    /**
     * @return array{property: BrokerageProperty, relatedProperties: Collection<int, BrokerageProperty>}
     */
    public function execute(string $slug): array
    {
        $property = BrokerageProperty::query()
            ->where('slug', $slug)
            ->where('status', 'Published')
            ->with('media')
            ->firstOrFail();

        $relatedProperties = BrokerageProperty::query()
            ->where('district', $property->district)
            ->where('id', '!=', $property->id)
            ->where('status', 'Published')
            ->with('media')
            ->latest()
            ->take(3)
            ->get();

        return [
            'property' => $property,
            'relatedProperties' => $relatedProperties,
        ];
    }
}
