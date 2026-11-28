<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ServiceResource;
use App\Services\PortalCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request, PortalCatalogService $catalogService): JsonResponse
    {
        $services = $catalogService->getServices();

        return response()->json([
            'data' => ServiceResource::collection($services)->resolve($request),
            'meta' => [
                'total' => count($services),
            ],
        ]);
    }
}
