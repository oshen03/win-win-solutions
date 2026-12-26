<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreSellerSubmissionRequest;
use App\Mail\WebInquiryMail;
use App\Models\BrokerageProperty;
use App\Services\LandExtentConverter;
use App\Services\NotificationDispatchService;
use App\Services\PrivacyConsentService;
use App\Services\RecaptchaService;
use App\Services\SystemSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SellerSubmissionController extends Controller
{
    public function store(
        StoreSellerSubmissionRequest $request,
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

        $acs = (float) ($data['acres'] ?? 0);
        $rds = (float) ($data['roods'] ?? 0);
        $pcs = (float) ($data['perches'] ?? 0);
        $totalPerches = LandExtentConverter::toPerches($acs, $rds, $pcs);

        $deedType = in_array($data['deedType'] ?? 'Sinnakkara', ['Sinnakkara', 'Bim Saviya Class 1', 'Bim Saviya Class 2', 'Special Grant', 'Other'], true)
            ? ($data['deedType'] ?? 'Sinnakkara')
            : 'Other';

        $property = DB::transaction(function () use ($data, $request, $settings, $consents, $acs, $rds, $pcs, $totalPerches, $deedType): BrokerageProperty {
            $property = BrokerageProperty::create([
                'title' => $data['title'],
                'property_type' => $data['propertyType'],
                'district' => $data['district'],
                'city' => $data['city'],
                'extent_acres' => $acs,
                'extent_roods' => $rds,
                'extent_perches' => $pcs,
                'total_extent_perches' => $totalPerches,
                'price_type' => 'Total Price',
                'asking_price' => (float) $data['askingPrice'],
                'expected_net_price' => (float) $data['askingPrice'],
                'agreed_commission_pct' => $settings->getFloat('default_brokerage_fee_pct', 3.0),
                'deed_type' => $deedType,
                'seller_name' => $data['ownerName'],
                'seller_phone' => $data['phone'],
                'seller_address' => $data['email'] ?? null,
                'description' => $data['notes'] ?? null,
                'status' => 'Pending_Review',
            ]);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $file) {
                    $property->addMedia($file)->toMediaCollection('property_photos');
                }
            }

            $consents->record(
                'seller_submission',
                [
                    'full_name' => $data['ownerName'],
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'],
                    'privacy_acknowledged' => true,
                    'marketing_consent' => (bool) ($data['marketing_consent'] ?? false),
                    'policy_version' => $data['privacy_policy_version'] ?? null,
                ],
                $property,
                $request
            );

            return $property;
        });

        WebInquiryMail::sendInquiry(
            heading: "New Property Submission — {$property->title}",
            summaryLine: 'A property owner submitted a listing for review through the website.',
            details: [
                'Owner Name' => (string) $data['ownerName'],
                'Phone' => (string) $data['phone'],
                'Email' => $data['email'] ?? null,
                'Property Title' => (string) $property->title,
                'Property Type' => (string) $property->property_type,
                'District / City' => "{$property->district}, {$property->city}",
                'Land Extent' => sprintf('%.2f Acres, %.2f Roods, %.2f Perches (Total: %.2f Perches)', $acs, $rds, $pcs, $totalPerches),
                'Asking Price (LKR)' => 'Rs. ' . number_format((float) $property->asking_price, 2),
                'Deed Type' => $deedType,
                'Notes' => $data['notes'] ?? null,
                'Submitted At' => now()->timezone('Asia/Colombo')->format('d M Y, h:i A') . ' (IST)',
            ],
            replyToEmail: $data['email'] ?? null,
            replyToName: $data['ownerName'],
        );

        if ($settings->getBool('notify_on_web_inquiry', true)) {
            $adminPhone = (string) $settings->get('company_hotline', '0777328472');
            $normalized = $notifier->normalizeSriLankanPhone($adminPhone);
            if ($normalized) {
                $notifier->dispatch(
                    'sms',
                    'seller_submission',
                    $normalized,
                    'Brokerage Admin',
                    null,
                    "New Seller Submission: {$property->title} ({$property->city}) by {$data['ownerName']} ({$data['phone']}). Status: Pending_Review.",
                    $property
                );
            }
        }

        return response()->json([
            'message' => 'Thank you! Your property submission has been received for verification by our brokerage team.',
            'data' => [
                'id' => $property->id,
                'title' => $property->title,
                'status' => $property->status,
                'totalExtentPerches' => (float) $property->total_extent_perches,
            ],
        ], 201);
    }
}
