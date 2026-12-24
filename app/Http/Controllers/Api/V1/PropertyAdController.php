<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\ListPropertyAdsAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\PropertyAdResource;
use App\Services\SystemSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyAdController extends Controller
{
    public function index(
        Request $request,
        ListPropertyAdsAction $action,
        SystemSettingsService $settings,
    ): JsonResponse {
        $result = $action->execute([
            'category' => is_string($request->query('category')) ? $request->query('category') : null,
            'search' => is_string($request->query('search')) ? $request->query('search') : null,
            'district' => is_string($request->query('district')) ? $request->query('district') : null,
        ]);

        return response()->json([
            'data' => PropertyAdResource::collection($result['ads'])->resolve($request),
            'meta' => [
                'total' => $result['ads']->count(),
                'categories' => $result['categories'],
                'districts' => $result['districts'],
                'brokerageFeePct' => $settings->getFloat('default_brokerage_fee_pct', 3.0),
            ],
        ]);
    }
}
