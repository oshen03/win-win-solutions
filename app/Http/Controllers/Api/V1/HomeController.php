<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\GetHomePortalDataAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\PageMetaResource;
use App\Http\Resources\V1\ProjectResource;
use App\Http\Resources\V1\PropertyAdResource;
use App\Http\Resources\V1\PropertyResource;
use App\Http\Resources\V1\ServiceResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request, GetHomePortalDataAction $action): JsonResponse
    {
        $payload = $action->execute();

        return response()->json([
            'data' => [
                'propertyAds' => PropertyAdResource::collection($payload['propertyAds'])->resolve($request),
                'featuredProperties' => PropertyResource::collection($payload['featuredProperties'])->resolve($request),
                'activeProjects' => ProjectResource::collection($payload['activeProjects'])->resolve($request),
                'stats' => $payload['stats'],
                'brokerageFeePct' => $payload['brokerageFeePct'],
                'services' => ServiceResource::collection($payload['services'])->resolve($request),
                'highlights' => $payload['highlights'],
                'officeLocationGuide' => $payload['officeLocationGuide'],
                'company' => $payload['company'],
                'meta' => (new PageMetaResource($payload['meta']))->resolve($request),
            ],
        ]);
    }
}
