<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\PageMetaResource;
use App\Services\PortalCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class PageMetaController extends Controller
{
    public function show(Request $request, string $page, PortalCatalogService $catalogService): JsonResponse
    {
        try {
            $meta = $catalogService->getPageMeta($page);
        } catch (InvalidArgumentException) {
            return response()->json([
                'message' => "Metadata for page '{$page}' was not found.",
            ], 404);
        }

        return response()->json([
            'data' => (new PageMetaResource($meta))->resolve($request),
        ]);
    }
}
