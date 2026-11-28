<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\GetPropertyDetailAction;
use App\Actions\V1\ListPropertiesAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\FilterPropertiesRequest;
use App\Http\Resources\V1\PropertyCollection;
use App\Http\Resources\V1\PropertyResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(FilterPropertiesRequest $request, ListPropertiesAction $action): PropertyCollection
    {
        $result = $action->execute($request->validated());

        return new PropertyCollection($result['paginator'], $result['facets']);
    }

    public function show(Request $request, string $slug, GetPropertyDetailAction $action): JsonResponse
    {
        $result = $action->execute($slug);

        return response()->json([
            'data' => (new PropertyResource($result['property']))->resolve($request),
            'relatedProperties' => PropertyResource::collection($result['relatedProperties'])->resolve($request),
        ]);
    }
}
