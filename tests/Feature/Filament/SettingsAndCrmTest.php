<?php

namespace Tests\Feature\Filament;

use App\Filament\Pages\SystemSettingsPage;
use App\Filament\Resources\ActivityLogResource;
use App\Filament\Resources\ActivityLogResource\Pages\ListActivityLogs;
use App\Filament\Resources\BranchResource\Pages\ManageBranches;
use App\Filament\Resources\BrokerageLeadResource\Pages\EditBrokerageLead;
use App\Filament\Resources\BrokerageLeadResource\Pages\ListBrokerageLeads;
use App\Filament\Resources\CustomerResource\Pages\CreateCustomer;
use App\Filament\Resources\CustomerResource\Pages\ViewCustomer;
use App\Filament\Resources\ProjectCostCategoryResource\Pages\ListProjectCostCategories;
use App\Models\Branch;
use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\Customer;
use App\Models\DeedType;
use App\Models\District;
use App\Models\LocalAuthority;
use App\Models\ProjectCostCategory;
use App\Models\ProjectCostTemplateItem;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\ReservationPricingCalculator;
use App\Services\SystemSettingsService;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class SettingsAndCrmTest extends TestCase
{
    private User $director;

    protected function setUp(): void
    {
        parent::setUp();

        $this->director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($this->director);
    }

    public function test_stamp_duty_calculation_cache_invalidation_and_inline_split_validation(): void
    {
        /** @var SystemSettingsService $settings */
        $settings = app(SystemSettingsService::class);
        $originalTier2 = $settings->getFloat('stamp_duty_tier2_pct', 4.0);

        try {
            // Default: 3% on first Rs. 100,000 (3,000) + 4% on balance Rs. 3,700,000 (148,000) = 151,000.00
            $this->assertSame(151000.0, $settings->calculateSriLankaStampDuty(3800000.0));

            // Update via service and ensure cache invalidates immediately
            $settings->set('stamp_duty_tier2_pct', 5.0);
            $this->assertSame(188000.0, $settings->calculateSriLankaStampDuty(3800000.0));

            // Test inline validation on SystemSettingsPage when commission splits != 100%
            Livewire::test(SystemSettingsPage::class)
                ->fillForm([
                    'commission_split_company_pct' => 50,
                    'commission_split_listing_officer_pct' => 10,
                    'commission_split_closing_officer_pct' => 10,
                    'commission_split_introducer_pct' => 10, // Total = 80%, should fail
                ])
                ->call('save')
                ->assertHasErrors(['data.commission_split_company_pct']);

            // Valid 100% split should succeed and clear stamp_duty_tier2_pct back to 4.0
            Livewire::test(SystemSettingsPage::class)
                ->fillForm([
                    'stamp_duty_tier2_pct' => 4.0,
                    'commission_split_company_pct' => 70,
                    'commission_split_listing_officer_pct' => 10,
                    'commission_split_closing_officer_pct' => 10,
                    'commission_split_introducer_pct' => 10,
                ])
                ->call('save')
                ->assertHasNoErrors();

            $this->assertSame(151000.0, $settings->calculateSriLankaStampDuty(3800000.0));
        } finally {
            $settings->set('stamp_duty_tier2_pct', $originalTier2);
        }
    }

    public function test_reservation_calculator_and_portal_services_reflect_dynamic_system_settings(): void
    {
        /** @var SystemSettingsService $settings */
        $settings = app(SystemSettingsService::class);
        $originalVat = $settings->getFloat('vat_rate_pct', 18.0);
        $originalDownPayment = $settings->getFloat('default_down_payment_pct', 25.0);

        try {
            $settings->set('vat_rate_pct', 20.0);
            $settings->set('default_down_payment_pct', 30.0);

            $result = ReservationPricingCalculator::calculate(
                landExtent: 10,
                perchPrice: 100000,
                laTaxPct: 0,
                vatPct: null,
                otherTax: 0,
                discountAmount: 0,
                downPaymentPct: null
            );

            $this->assertEquals(1000000.0, $result['base_price']);
            $this->assertEquals(200000.0, $result['vat_amount']);
            $this->assertEquals(1200000.0, $result['net_selling_price']);
            $this->assertEquals(360000.0, $result['minimum_down_payment']);

            $this->getJson('/api/v1/services')
                ->assertOk()
                ->assertJsonStructure(['data']);
        } finally {
            $settings->set('vat_rate_pct', $originalVat);
            $settings->set('default_down_payment_pct', $originalDownPayment);
        }
    }

    public function test_master_lookups_and_21_cost_templates_are_seeded_and_accessible(): void
    {
        $this->assertGreaterThanOrEqual(25, District::count());
        $this->assertGreaterThanOrEqual(4, Branch::count());
        $this->assertGreaterThanOrEqual(10, LocalAuthority::count());
        $this->assertGreaterThanOrEqual(5, DeedType::count());
        $this->assertGreaterThanOrEqual(21, ProjectCostCategory::count());
        $this->assertGreaterThanOrEqual(50, ProjectCostTemplateItem::count());

        Livewire::test(ManageBranches::class)->assertSuccessful();
        Livewire::test(ListProjectCostCategories::class)->assertSuccessful();
    }

    public function test_customer_crm_auto_code_unique_nic_view_and_lead_conversion(): void
    {
        $uniqueNic = '91' . random_int(10000000, 99999999) . 'V';
        $uniquePhone = '077' . random_int(1000000, 9999999);

        Livewire::test(CreateCustomer::class)
            ->fillForm([
                'title' => 'Mr',
                'full_name' => 'Test CRM Buyer',
                'nic_or_passport' => $uniqueNic,
                'phone_primary' => $uniquePhone,
                'email' => 'crm.buyer@example.com',
                'permanent_address' => 'No. 42, Highlevel Road, Maharagama',
                'customer_type' => 'Individual',
                'lead_source' => 'Walk_In',
                'status' => 'Prospect',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $customer = Customer::where('nic_or_passport', $uniqueNic)->firstOrFail();
        $this->assertMatchesRegularExpression('/^CUS-\d{4,}$/', $customer->customer_code);

        // Enforce unique NIC at database level
        $duplicateFailed = false;
        try {
            Customer::create([
                'full_name' => 'Duplicate NIC Person',
                'nic_or_passport' => $uniqueNic,
                'phone_primary' => '0710000000',
                'permanent_address' => 'Test Address',
            ]);
        } catch (QueryException) {
            $duplicateFailed = true;
        }
        $this->assertTrue($duplicateFailed, 'Duplicate nic_or_passport must fail unique constraint');

        Livewire::test(ViewCustomer::class, ['record' => $customer->getRouteKey()])
            ->assertSuccessful();

        // Lead-to-Customer conversion flow
        $property = BrokerageProperty::firstOrFail();
        $leadNic = '94' . random_int(10000000, 99999999) . 'V';
        $leadPhone = '076' . random_int(1000000, 9999999);

        $lead = BrokerageLead::create([
            'property_id' => $property->id,
            'customer_name' => 'Lead Conversion Prospect',
            'customer_phone' => $leadPhone,
            'customer_email' => 'lead.convert@example.com',
            'stage' => 'New',
            'inquiry_date' => now()->toDateString(),
            'assigned_to_user_id' => $this->director->id,
        ]);

        try {
            Livewire::test(ListBrokerageLeads::class)
                ->callTableAction('convert_to_customer', $lead, data: [
                    'full_name' => 'Lead Conversion Prospect',
                    'nic_or_passport' => $leadNic,
                    'phone_primary' => $leadPhone,
                    'email' => 'lead.convert@example.com',
                    'permanent_address' => 'Kandy Road, Kegalle',
                ])
                ->assertHasNoTableActionErrors();

            $lead->refresh();
            $this->assertNotNull($lead->customer_id);
            $this->assertSame('Inspection Scheduled', $lead->stage);

            $convertedCustomer = Customer::findOrFail($lead->customer_id);
            $this->assertSame($leadNic, $convertedCustomer->nic_or_passport);

            // Clean up created records
            $lead->delete();
            $convertedCustomer->forceDelete();
        } finally {
            $customer->forceDelete();
        }
    }

    public function test_activity_log_records_changes_and_restricts_access_to_directors(): void
    {
        $nic = '88' . random_int(10000000, 99999999) . 'V';
        $customer = Customer::create([
            'full_name' => 'Audit Log Subject',
            'nic_or_passport' => $nic,
            'phone_primary' => '075' . random_int(1000000, 9999999),
            'permanent_address' => 'Original Audit Address',
            'status' => 'Prospect',
        ]);

        try {
            $customer->update(['status' => 'Active_Buyer', 'full_name' => 'Audit Log Subject Updated']);

            $activity = Activity::query()
                ->where('subject_type', Customer::class)
                ->where('subject_id', $customer->id)
                ->where('event', 'updated')
                ->latest('id')
                ->first();

            $this->assertNotNull($activity);
            $this->assertSame('Prospect', $activity->properties['old']['status'] ?? null);
            $this->assertSame('Active_Buyer', $activity->properties['attributes']['status'] ?? null);

            // Director can view Audit Log and it is strictly read-only
            $this->assertTrue(ActivityLogResource::canAccess());
            $this->assertFalse(ActivityLogResource::canCreate());
            $this->assertFalse(ActivityLogResource::canEdit($activity));
            $this->assertFalse(ActivityLogResource::canDelete($activity));

            Livewire::test(ListActivityLogs::class)->assertSuccessful();

            // Non-director user (Brokering Agent) is denied access
            $agent = User::whereHas('roles', fn ($q) => $q->where('name', 'Brokering Agent'))->first();
            if ($agent) {
                $this->actingAs($agent);
                $this->assertFalse(ActivityLogResource::canAccess());
                $this->assertFalse(SystemSettingsPage::canAccess());
                Livewire::test(ListActivityLogs::class)->assertForbidden();
            }
        } finally {
            $this->actingAs($this->director);
            Activity::where('subject_type', Customer::class)->where('subject_id', $customer->id)->delete();
            $customer->forceDelete();
        }
    }
}
