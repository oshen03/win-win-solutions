<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\SubmitInquiryAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreInquiryRequest;
use App\Http\Resources\V1\InquiryResource;
use Illuminate\Http\JsonResponse;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request, SubmitInquiryAction $action): JsonResponse
    {
        $lead = $action->execute($request->toInquiryData());

        return response()->json([
            'message' => 'Thank you! Your inquiry has been submitted. A Win Win Solutions property executive will contact you shortly.',
            'data' => (new InquiryResource($lead))->resolve($request),
        ], 201);
    }
}
