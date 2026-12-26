<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\SubmitInquiryAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreInquiryRequest;
use App\Http\Resources\V1\InquiryResource;
use App\Mail\WebInquiryMail;
use App\Services\PrivacyConsentService;
use App\Services\RecaptchaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InquiryController extends Controller
{
    public function store(
        StoreInquiryRequest $request,
        SubmitInquiryAction $action,
        PrivacyConsentService $consents,
        RecaptchaService $recaptcha
    ): JsonResponse {
        if (! $recaptcha->verify($request->input('recaptchaToken'), $request->ip())) {
            throw ValidationException::withMessages([
                'recaptchaToken' => ['Please complete the reCAPTCHA verification.'],
            ]);
        }

        $consentData = $request->toConsentData();
        $inquiryData = $request->toInquiryData();

        $lead = DB::transaction(function () use ($request, $action, $consents, $consentData, $inquiryData) {
            $lead = $action->execute($inquiryData);

            $consents->record(
                (string) $consentData['form_source'],
                $consentData,
                $lead,
                $request
            );

            return $lead;
        });

        $lead->loadMissing('property');
        $isLotReservation = ($consentData['form_source'] ?? '') === 'lot_reservation';
        $heading = $isLotReservation
            ? "New Lot Reservation Inquiry — {$lead->customer_name}"
            : "New Property Inquiry — {$lead->customer_name}";

        $propertyLabel = $lead->property
            ? "{$lead->property->title} ({$lead->property->city})"
            : null;

        WebInquiryMail::sendInquiry(
            heading: $heading,
            summaryLine: 'A new inquiry was submitted through the website.',
            details: [
                'Type' => $isLotReservation ? 'Lot Reservation Request' : 'Site Visit / Property Inquiry',
                'Name' => (string) $lead->customer_name,
                'Phone' => (string) $lead->customer_phone,
                'Email' => $lead->customer_email,
                'Property' => $propertyLabel,
                'Budget (LKR)' => $lead->budget_max !== null ? 'Rs. ' . number_format((float) $lead->budget_max, 2) : null,
                'Message' => $lead->notes,
                'Submitted At' => now()->timezone('Asia/Colombo')->format('d M Y, h:i A') . ' (IST)',
            ],
            replyToEmail: $lead->customer_email,
            replyToName: $lead->customer_name,
        );

        return response()->json([
            'message' => 'Thank you! Your inquiry has been submitted. A Win Win Solutions property executive will contact you shortly.',
            'data' => (new InquiryResource($lead))->resolve($request),
        ], 201);
    }
}
