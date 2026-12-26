<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreServiceQuoteRequest;
use App\Http\Resources\V1\InquiryResource;
use App\Mail\WebInquiryMail;
use App\Models\BrokerageLead;
use App\Models\Customer;
use App\Services\NotificationDispatchService;
use App\Services\PrivacyConsentService;
use App\Services\RecaptchaService;
use App\Services\SystemSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ServiceQuoteController extends Controller
{
    public function store(
        StoreServiceQuoteRequest $request,
        SystemSettingsService $settings,
        NotificationDispatchService $notifier,
        PrivacyConsentService $consents,
        RecaptchaService $recaptcha
    ): JsonResponse {
        if (! $recaptcha->verify($request->input('recaptchaToken'), $request->ip())) {
            throw ValidationException::withMessages([
                'recaptchaToken' => ['Please complete the reCAPTCHA verification.'],
            ]);
        }

        $data = $request->validated();

        $customer = Customer::query()
            ->where('phone_primary', $data['phone'])
            ->when(! empty($data['email']), fn ($q) => $q->orWhere('email', $data['email']))
            ->first();

        $scopeLine = ! empty($data['estimatedScope']) ? "Scope: {$data['estimatedScope']}. " : '';
        $locLine = ! empty($data['location']) ? "Location: {$data['location']}. " : '';

        $lead = DB::transaction(function () use ($data, $customer, $scopeLine, $locLine, $consents, $request): BrokerageLead {
            $lead = BrokerageLead::create([
                'customer_id' => $customer?->id,
                'customer_name' => $data['customerName'],
                'customer_phone' => $data['phone'],
                'customer_email' => $data['email'] ?? null,
                'preferred_district' => $data['district'] ?? null,
                'preferred_property_type' => $data['vertical'],
                'service_vertical' => $data['vertical'],
                'budget_max' => isset($data['estimatedBudget']) ? (float) $data['estimatedBudget'] : null,
                'stage' => 'New',
                'inquiry_date' => now()->toDateString(),
                'notes' => trim($scopeLine . $locLine . ($data['notes'] ?? '')),
            ]);

            $consents->record(
                'service_quote',
                [
                    'full_name' => $data['customerName'],
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'],
                    'privacy_acknowledged' => true,
                    'marketing_consent' => (bool) ($data['marketing_consent'] ?? false),
                    'policy_version' => $data['privacy_policy_version'] ?? null,
                ],
                $lead,
                $request
            );

            return $lead;
        });

        $verticalLabel = str_replace('_', ' ', (string) $data['vertical']);
        WebInquiryMail::sendInquiry(
            heading: "New Service Quote Request — {$verticalLabel}",
            summaryLine: 'A visitor requested a quotation through the website.',
            details: [
                'Service' => $verticalLabel,
                'Name' => (string) $data['customerName'],
                'Phone' => (string) $data['phone'],
                'Email' => $data['email'] ?? null,
                'District' => $data['district'] ?? null,
                'Site Location' => $data['location'] ?? null,
                'Scope / Size' => $data['estimatedScope'] ?? null,
                'Estimated Budget (LKR)' => isset($data['estimatedBudget']) ? 'Rs. ' . number_format((float) $data['estimatedBudget'], 2) : null,
                'Notes' => $data['notes'] ?? null,
                'Submitted At' => now()->timezone('Asia/Colombo')->format('d M Y, h:i A') . ' (IST)',
            ],
            replyToEmail: $data['email'] ?? null,
            replyToName: $data['customerName'],
        );

        if ($settings->getBool('notify_on_web_inquiry', true)) {
            $adminPhone = (string) $settings->get('company_hotline', '0777328472');
            $normalized = $notifier->normalizeSriLankanPhone($adminPhone);
            if ($normalized) {
                $notifier->dispatch(
                    'sms',
                    'service_quote',
                    $normalized,
                    'Engineering / Sales Desk',
                    null,
                    "New {$data['vertical']} Quote Request from {$data['customerName']} ({$data['phone']}).",
                    $lead
                );
            }
        }

        return response()->json([
            'message' => 'Your service quotation request has been logged. Our engineering & sales desk will contact you shortly.',
            'data' => (new InquiryResource($lead))->resolve($request),
        ], 201);
    }
}
