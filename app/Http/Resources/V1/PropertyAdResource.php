<?php

namespace App\Http\Resources\V1;

use App\Support\MediaUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyAdResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'category' => $this->category,
            'badge' => $this->badge,
            'aspectRatio' => $this->aspect_ratio ?: 'portrait',
            'imageUrl' => MediaUrl::absolute($this->image_url),
            'priceText' => $this->price_text,
            'specs' => [
                'perches' => $this->perches !== null ? (float) $this->perches : null,
                'beds' => $this->beds !== null ? (int) $this->beds : null,
                'baths' => $this->baths !== null ? (int) $this->baths : null,
                'summary' => $this->specs_summary ?: 'Prime Property',
            ],
            'location' => $this->location,
            'googleMapsUrl' => $this->google_maps_url,
            'description' => $this->description,
            'contactPhone' => $this->contact_phone ?: '+94742586690',
            'whatsappNumber' => $this->whatsapp_number ?: '94742586690',
            'whatsappUrl' => $this->whatsapp_url,
            'isFeatured' => (bool) $this->is_featured,
            'sortOrder' => (int) $this->sort_order,
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
