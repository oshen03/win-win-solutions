<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['id'],
            'number' => $this->resource['number'],
            'slug' => $this->resource['slug'],
            'title' => $this->resource['title'],
            'shortDescription' => $this->resource['shortDescription'],
            'icon' => $this->resource['icon'],
            'highlights' => array_values($this->resource['highlights'] ?? []),
        ];
    }
}
