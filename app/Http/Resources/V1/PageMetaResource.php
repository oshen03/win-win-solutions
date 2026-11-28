<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageMetaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'page' => $this->resource['page'],
            'title' => $this->resource['title'],
            'description' => $this->resource['description'],
            'keywords' => array_values($this->resource['keywords'] ?? []),
            'canonicalUrl' => $this->resource['canonicalUrl'],
            'robots' => $this->resource['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'openGraph' => $this->resource['openGraph'] ?? [],
            'structuredData' => array_values($this->resource['structuredData'] ?? []),
        ];
    }
}
