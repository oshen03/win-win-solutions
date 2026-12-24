<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\SubmitInquiryAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreInquiryRequest;
use App\Http\Resources\V1\InquiryResource;
use App\Services\PrivacyConsentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class InquiryController extends Controller
{
    public function store(
        StoreInquiryRequest $request,
        SubmitInquiryAction $action,
        PrivacyConsentService $consents
    ): JsonResponse {
        $consentData = $request->toConsentData();

        $lead = DB::transaction(function () use ($request, $action, $consents, $consentData) {
            $lead = $action->execute($request->toInquiryData());

            $consents->record(
                (string) $consentData['form_source'],
                $consentData,
                $lead,
                $request
            );

            return $lead;
        });

        return response()->json([
            'message' => 'Thank you! Your inquiry has been submitted. A Win Win Solutions property executive will contact you shortly.',
            'data' => (new InquiryResource($lead))->resolve($request),
        ], 201);
    }
}
