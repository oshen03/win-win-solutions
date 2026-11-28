<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\ListPropertyAdsAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\PropertyAdResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyAdController extends Controller
{
    public function index(Request $request, ListPropertyAdsAction $action): JsonResponse
    {
        $category = $request->query('category');
        $result = $action->execute(is_string($category) ? $category : null);

        return response()->json([
            'data' => PropertyAdResource::collection($result['ads'])->resolve($request),
            'meta' => [
                'total' => $result['ads']->count(),
                'categories' => $result['categories'],
            ],
        ]);
    }
}
