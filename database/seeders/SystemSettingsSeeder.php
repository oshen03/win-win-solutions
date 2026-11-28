<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use App\Services\SystemSettingsService;
use Illuminate\Database\Seeder;

class SystemSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // 1. taxes_statutory
            ['taxes_statutory', 'vat_rate_pct', '18.0', 'float', 'VAT Rate (%)', 'Standard Sri Lanka Value Added Tax rate applied to taxable land/property sales.'],
            ['taxes_statutory', 'sscl_rate_pct', '2.5', 'float', 'SSCL Rate (%)', 'Social Security Contribution Levy percentage.'],
            ['taxes_statutory', 'local_authority_tax_pct', '1.0', 'float', 'Local Authority Tax (%)', 'Standard 1% Local Authority / Pradeshiya Sabha tax on land sales.'],
            ['taxes_statutory', 'stamp_duty_tier1_limit', '100000', 'float', 'Stamp Duty Tier 1 Limit (LKR)', 'Upper threshold for first stamp duty slab (default Rs. 100,000).'],
            ['taxes_statutory', 'stamp_duty_tier1_pct', '3.0', 'float', 'Stamp Duty Tier 1 Rate (%)', 'Stamp duty rate applied up to Tier 1 limit (default 3%).'],
            ['taxes_statutory', 'stamp_duty_tier2_pct', '4.0', 'float', 'Stamp Duty Tier 2 Rate (%)', 'Stamp duty rate applied on balance above Tier 1 limit (default 4%).'],
            ['taxes_statutory', 'receipt_stamp_threshold', '25000', 'float', 'Receipt Stamp Threshold (LKR)', 'Minimum receipt amount requiring revenue stamp.'],
            ['taxes_statutory', 'receipt_stamp_fee', '25', 'float', 'Receipt Stamp Fee (LKR)', 'Statutory stamp fee on qualifying cash receipts.'],
            ['taxes_statutory', 'default_legal_fee_pct', '1.0', 'float', 'Default Legal Fee (%)', 'Default notary/legal fee percentage on land purchase price.'],
            ['taxes_statutory', 'default_introducer_commission_pct', '1.0', 'float', 'Default Introducer Commission (%)', 'Default introducer commission percentage on land acquisition.'],

            // 2. brokerage_commissions
            ['brokerage_commissions', 'default_brokerage_fee_pct', '3.0', 'float', 'Default Brokerage Fee (%)', 'Standard Win Win Solutions brokering commission percentage.'],
            ['brokerage_commissions', 'min_brokerage_fee_lkr', '25000', 'float', 'Minimum Brokerage Fee (LKR)', 'Minimum commission fee floor per closed deal.'],
            ['brokerage_commissions', 'rental_brokerage_months', '1.0', 'float', 'Rental Brokerage (Months)', 'Standard rental brokerage fee expressed in months of rent.'],
            ['brokerage_commissions', 'commission_split_company_pct', '50.0', 'float', 'Company Split (%)', 'Company retention share of brokerage commission.'],
            ['brokerage_commissions', 'commission_split_listing_officer_pct', '20.0', 'float', 'Listing Officer Split (%)', 'Commission share allocated to listing officer.'],
            ['brokerage_commissions', 'commission_split_closing_officer_pct', '20.0', 'float', 'Closing Officer Split (%)', 'Commission share allocated to closing sales officer.'],
            ['brokerage_commissions', 'commission_split_introducer_pct', '10.0', 'float', 'Introducer Split (%)', 'Commission share allocated to property introducer.'],

            // 3. sales_easy_payment
            ['sales_easy_payment', 'default_down_payment_pct', '30.0', 'float', 'Default Down Payment (%)', 'Minimum down payment percentage for land reservations.'],
            ['sales_easy_payment', 'default_non_refundable_deposit', '25000', 'float', 'Default Non-Refundable Deposit (LKR)', 'Standard non-refundable reservation booking advance.'],
            ['sales_easy_payment', 'reservation_validity_days', '14', 'integer', 'Reservation Validity (Days)', 'Number of days a reservation hold remains valid for down payment.'],
            ['sales_easy_payment', 'ep_default_annual_interest_pct', '18.0', 'float', 'EP Default Annual Interest (%)', 'Nominal annual interest rate for Easy Payment financing plans.'],
            ['sales_easy_payment', 'ep_grace_period_days', '7', 'integer', 'EP Grace Period (Days)', 'Grace period after instalment due date before delay penalties apply.'],
            ['sales_easy_payment', 'ep_delay_interest_monthly_pct', '2.0', 'float', 'EP Monthly Delay Penalty (%)', 'Monthly overdue delay penalty percentage applied on arrears.'],
            ['sales_easy_payment', 'ep_dp_distribution_json', json_encode([
                ['dp_pct' => 50, 'sales_pct' => 20],
                ['dp_pct' => 40, 'sales_pct' => 20],
                ['dp_pct' => 30, 'sales_pct' => 60],
            ]), 'json', 'EP Down Payment Distribution (%)', 'Feasibility sales mix distribution across down payment tiers (must sum to 100%).'],
            ['sales_easy_payment', 'ep_tenure_distribution_json', json_encode([
                ['months' => 12, 'pct' => 30],
                ['months' => 24, 'pct' => 20],
                ['months' => 36, 'pct' => 10],
                ['months' => 48, 'pct' => 10],
                ['months' => 60, 'pct' => 30],
            ]), 'json', 'EP Tenure Distribution (%)', 'Feasibility portfolio distribution across 12–60 month EP tenures (must sum to 100%).'],

            // 4. company_numbering
            ['company_numbering', 'company_legal_name', 'Win Win Solutions Com (Pvt) Ltd', 'string', 'Company Legal Name', 'Registered corporate entity name for letters, reports, and SEO.'],
            ['company_numbering', 'company_reg_no', 'PV 00357665', 'string', 'Company Registration No', 'Registrar of Companies PV registration number.'],
            ['company_numbering', 'company_address', 'Jubilee Building, Kegalle, Sri Lanka', 'string', 'Head Office Address', 'Primary corporate street address.'],
            ['company_numbering', 'company_hotline', '077 732 8472', 'string', 'Company Hotline', 'Primary public customer hotline.'],
            ['company_numbering', 'company_whatsapp', '94777328472', 'string', 'Company WhatsApp Number', 'International format WhatsApp number without + sign.'],
            ['company_numbering', 'company_email', 'info@winwinsolutions.lk', 'string', 'Company Official Email', 'Primary inquiry and corporate correspondence email.'],
            ['company_numbering', 'company_bank_accounts_json', json_encode([
                [
                    'bank_name' => 'Commercial Bank of Ceylon PLC',
                    'branch' => 'Kegalle Branch',
                    'account_name' => 'Win Win Solutions Com (Pvt) Ltd',
                    'account_number' => '1000458921',
                ],
                [
                    'bank_name' => 'Bank of Ceylon',
                    'branch' => 'Kegalle Super Grade',
                    'account_name' => 'Win Win Solutions Com (Pvt) Ltd',
                    'account_number' => '0089412570',
                ],
            ]), 'json', 'Company Bank Accounts', 'Official collection bank accounts printed on customer notices and invoices.'],
            ['company_numbering', 'prefix_customer', 'CUS-', 'string', 'Customer Code Prefix', 'Auto-numbering prefix for unified CRM customer codes.'],
            ['company_numbering', 'prefix_reservation', 'RES-', 'string', 'Reservation Code Prefix', 'Auto-numbering prefix for sales reservations.'],
            ['company_numbering', 'prefix_receipt', 'RCP-', 'string', 'Receipt Number Prefix', 'Auto-numbering prefix for cashier receipts.'],
            ['company_numbering', 'prefix_invoice', 'INV-', 'string', 'Invoice Number Prefix', 'Auto-numbering prefix for brokerage/sales invoices.'],
            ['company_numbering', 'prefix_quotation', 'QUO-', 'string', 'Quotation Number Prefix', 'Auto-numbering prefix for construction & service quotations.'],
            ['company_numbering', 'prefix_project', 'WWS-', 'string', 'Project Code Prefix', 'Auto-numbering prefix for new land development projects.'],

            // 5. website_cms
            ['website_cms', 'site_meta_title', 'Win Win Solutions | Real Estate, Land Sales & Construction in Sri Lanka', 'string', 'Website SEO Title', 'Default homepage meta title served via /api/v1/meta/home.'],
            ['website_cms', 'site_meta_description', 'Win Win Solutions offers premium land sales, property brokering, real estate, house construction, architecture, and engineering services in Kegalle, Sri Lanka. Contact our trusted experts today.', 'text', 'Website SEO Description', 'Default homepage meta description served via /api/v1/meta/home.'],
            ['website_cms', 'hero_headline', 'Premium Land Sales, Brokering & Construction', 'string', 'Hero Headline', 'Primary landing page headline.'],
            ['website_cms', 'hero_subheadline', "Sri Lanka's Trusted Real Estate & Construction Partner", 'string', 'Hero Subheadline', 'Hero badge / tagline copy.'],
            ['website_cms', 'office_hours', 'Mon – Sat: 8:30 AM – 5:30 PM', 'string', 'Office Hours', 'Public office operating hours.'],
            ['website_cms', 'services_catalog_json', json_encode([
                [
                    'id' => 1,
                    'number' => '01',
                    'slug' => 'real-estate-land-sales',
                    'title' => 'Real Estate & Land Sales',
                    'shortDescription' => 'Premium land plots, verified property brokering, and full legal documentation across Sri Lanka.',
                    'icon' => 'building',
                    'highlights' => [
                        'Land Sale & Brokerage',
                        'Land Development & Maintenance',
                        'Comprehensive Documentation',
                        'Expert Property Law Advice',
                    ],
                ],
                [
                    'id' => 2,
                    'number' => '02',
                    'slug' => 'house-construction-architecture',
                    'title' => 'House Construction & Architecture',
                    'shortDescription' => 'End-to-end architectural design, BOQ estimation, and turnkey residential construction.',
                    'icon' => 'hard-hat',
                    'highlights' => [
                        'Custom House Plan Designing',
                        'Full Residential Construction',
                        'Accurate Estimations (BOQ)',
                    ],
                ],
                [
                    'id' => 3,
                    'number' => '03',
                    'slug' => 'engineering-energy',
                    'title' => 'Engineering & Energy',
                    'shortDescription' => 'Solar energy installations, certified electrical wiring, and civil water/road infrastructure.',
                    'icon' => 'solar-panel',
                    'highlights' => [
                        'Solar Panel Installation',
                        'Professional Electrical Wiring',
                        'Water & Road Engineering',
                    ],
                ],
                [
                    'id' => 4,
                    'number' => '04',
                    'slug' => 'digital-growth',
                    'title' => 'Digital & Growth',
                    'shortDescription' => 'Modern web engineering and targeted digital marketing for growing enterprises.',
                    'icon' => 'laptop-code',
                    'highlights' => [
                        'Professional Web Development',
                        'Strategic Advertising Services',
                    ],
                ],
            ]), 'json', 'Public Services Catalog', 'Service pillars exposed via /api/v1/services and /api/v1/home.'],
        ];

        foreach ($settings as [$group, $key, $value, $type, $label, $description]) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $value,
                    'type' => $type,
                    'label' => $label,
                    'description' => $description,
                ]
            );
        }

        app(SystemSettingsService::class)->clearCache();
    }
}
