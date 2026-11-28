<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PropertyCollection extends ResourceCollection
{
    public $collects = PropertyResource::class;

    /**
     * @param  mixed  $resource
     * @param  array<string, mixed>  $facets
     */
    public function __construct($resource, private readonly array $facets = [])
    {
        parent::__construct($resource);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        if ($this->facets === []) {
            return [];
        }

        return [
            'facets' => $this->facets,
        ];
    }

    /**
     * Normalize Laravel's default pagination keys to camelCase.
     *
     * @param  array<string, mixed>  $paginated
     * @param  array<string, mixed>  $default
     * @return array<string, mixed>
     */
    public function paginationInformation(Request $request, array $paginated, array $default): array
    {
        return [
            'meta' => [
                'currentPage' => $paginated['current_page'] ?? 1,
                'from' => $paginated['from'] ?? null,
                'lastPage' => $paginated['last_page'] ?? 1,
                'perPage' => $paginated['per_page'] ?? 9,
                'to' => $paginated['to'] ?? null,
                'total' => $paginated['total'] ?? 0,
            ],
            'links' => [
                'first' => $paginated['first_page_url'] ?? null,
                'last' => $paginated['last_page_url'] ?? null,
                'prev' => $paginated['prev_page_url'] ?? null,
                'next' => $paginated['next_page_url'] ?? null,
            ],
        ];
    }
}
