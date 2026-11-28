<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreServiceQuoteRequest;
use App\Http\Resources\V1\InquiryResource;
use App\Models\BrokerageLead;
use App\Models\Customer;
use App\Services\NotificationDispatchService;
use App\Services\SystemSettingsService;
use Illuminate\Http\JsonResponse;

class ServiceQuoteController extends Controller
{
    public function store(
        StoreServiceQuoteRequest $request,
        SystemSettingsService $settings,
        NotificationDispatchService $notifier
    ): JsonResponse {
        $data = $request->validated();

        $customer = Customer::query()
            ->where('phone_primary', $data['phone'])
            ->when(! empty($data['email']), fn ($q) => $q->orWhere('email', $data['email']))
            ->first();

        $scopeLine = ! empty($data['estimatedScope']) ? "Scope: {$data['estimatedScope']}. " : '';
        $locLine = ! empty($data['location']) ? "Location: {$data['location']}. " : '';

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
