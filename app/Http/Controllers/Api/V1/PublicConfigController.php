<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\DeedType;
use App\Models\District;
use App\Services\SystemSettingsService;
use Illuminate\Http\JsonResponse;

class PublicConfigController extends Controller
{
    public function __invoke(SystemSettingsService $settings): JsonResponse
    {
        return response()->json([
            'data' => [
                'company' => [
                    'legalName' => (string) $settings->get('company_legal_name', 'Win Win Solutions Com (Pvt) Ltd'),
                    'regNo' => (string) $settings->get('company_reg_no', 'PV 00357665'),
                    'address' => (string) $settings->get('company_address', 'NO 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri Lanka'),
                    'hotline' => (string) $settings->get('company_hotline', '+94 77 732 8472'),
                    'whatsapp' => (string) $settings->get('company_whatsapp', '+94 74 258 6690'),
                    'email' => (string) $settings->get('company_email', 'winwinsolutions.services@gmail.com'),
                    'officeHours' => (string) $settings->get('office_hours', 'Mon–Sat 8:30 AM – 5:30 PM'),
                ],
                'calculators' => [
                    'vatRatePct' => $settings->getFloat('vat_rate_pct', 18.0),
                    'ssclRatePct' => $settings->getFloat('sscl_rate_pct', 2.5),
                    'stampDutyTier1Limit' => $settings->getFloat('stamp_duty_tier1_limit', 100000.0),
                    'stampDutyTier1Pct' => $settings->getFloat('stamp_duty_tier1_pct', 3.0),
                    'stampDutyTier2Pct' => $settings->getFloat('stamp_duty_tier2_pct', 4.0),
                    'defaultDownPaymentPct' => $settings->getFloat('default_down_payment_pct', 30.0),
                    'epDefaultAnnualInterestPct' => $settings->getFloat('ep_default_annual_interest_pct', 18.0),
                    'defaultLegalFeePct' => $settings->getFloat('default_legal_fee_pct', 1.0),
                    'brokerageFeePct' => $settings->getFloat('default_brokerage_fee_pct', 3.0),
                ],
                'brokerageFeePct' => $settings->getFloat('default_brokerage_fee_pct', 3.0),
                'districts' => District::query()->orderBy('name')->get(['id', 'name', 'province']),
                'deedTypes' => DeedType::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            ],
        ]);
    }
}
