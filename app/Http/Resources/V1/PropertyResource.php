<?php

namespace App\Http\Resources\V1;

use App\Support\MediaUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Public API resource for BrokerageProperty.
 * Strictly excludes internal seller PII and brokerage commission terms.
 */
class PropertyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $mediaItems = $this->getMedia('property_photos');

        $gallery = $mediaItems->map(static fn ($media): array => [
            'id' => $media->id,
            'url' => MediaUrl::absolute($media->getFullUrl()),
            'name' => $media->name,
        ])->values()->all();

        $primaryImageUrl = $gallery[0]['url']
            ?? MediaUrl::absolute('img/Jubilee Building Kegalle.jpeg');

        $heroImageUrl = $gallery[0]['url']
            ?? MediaUrl::absolute('img/Main Road POV from Entrance.jpeg');

        $acres = (float) $this->extent_acres;
        $roods = (float) $this->extent_roods;
        $perches = (float) $this->extent_perches;

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'propertyType' => $this->property_type,
            'status' => $this->status,
            'isFeatured' => (bool) $this->is_featured,
            'location' => [
                'province' => $this->province,
                'district' => $this->district,
                'city' => $this->city,
                'address' => $this->address ?: trim(implode(', ', array_filter([$this->city, $this->district]))),
                'googleMapsPin' => $this->google_maps_pin,
                'coordinates' => [
                    'latitude' => $this->latitude !== null ? (float) $this->latitude : null,
                    'longitude' => $this->longitude !== null ? (float) $this->longitude : null,
                ],
            ],
            'extent' => [
                'acres' => $acres,
                'roods' => $roods,
                'perches' => $perches,
                'totalPerches' => (float) $this->total_extent_perches,
                'formatted' => sprintf(
                    '%sA %sR %sP',
                    rtrim(rtrim(number_format($acres, 2, '.', ''), '0'), '.'),
                    rtrim(rtrim(number_format($roods, 2, '.', ''), '0'), '.'),
                    rtrim(rtrim(number_format($perches, 2, '.', ''), '0'), '.')
                ),
            ],
            'pricing' => [
                'currency' => 'LKR',
                'priceType' => $this->price_type,
                'askingPrice' => $this->asking_price !== null ? (float) $this->asking_price : null,
                'pricePerPerch' => $this->price_per_perch !== null ? (float) $this->price_per_perch : null,
            ],
            'legal' => [
                'deedType' => $this->deed_type,
                'surveyPlanNumber' => $this->survey_plan_number,
                'surveyDate' => $this->survey_date?->toDateString(),
                'surveyorName' => $this->surveyor_name,
            ],
            'description' => $this->description,
            'features' => array_values(is_array($this->features) ? $this->features : []),
            'primaryImageUrl' => $primaryImageUrl,
            'heroImageUrl' => $heroImageUrl,
            'gallery' => $gallery,
            'whatsappUrl' => sprintf(
                'https://wa.me/94742586690?text=%s',
                urlencode('Hello Win Win Solutions, I am interested in ' . $this->title)
            ),
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
