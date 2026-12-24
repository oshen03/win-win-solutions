<?php

namespace Tests\Feature\Api;

use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\ContractMilestone;
use App\Models\Customer;
use App\Models\DeedTransfer;
use App\Models\EasyPaymentSchedule;
use App\Models\LoanRepaymentEntry;
use App\Models\NotificationLog;
use App\Models\PaymentReceipt;
use App\Models\Project;
use App\Models\ProjectLot;
use App\Models\ProjectReservation;
use App\Models\ServiceContract;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\CashierService;
use App\Services\SystemSettingsService;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalAndNotificationsTest extends TestCase
{
    public function test_public_config_returns_safe_calculators_and_excludes_secrets(): void
    {
        $response = $this->getJson('/api/v1/public-config');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'company' => ['legalName', 'regNo', 'address', 'hotline', 'whatsapp', 'email', 'officeHours'],
                    'calculators' => [
                        'vatRatePct',
                        'ssclRatePct',
                        'stampDutyTier1Limit',
                        'stampDutyTier1Pct',
                        'stampDutyTier2Pct',
                        'defaultDownPaymentPct',
                        'epDefaultAnnualInterestPct',
                    ],
                    'districts',
                    'deedTypes',
                ],
            ]);

        $rawJson = json_encode($response->json());
        $this->assertStringNotContainsString('sms_api_key', (string) $rawJson);
        $this->assertStringNotContainsString('commission_split', (string) $rawJson);
        $this->assertGreaterThanOrEqual(25, count($response->json('data.districts')));
    }

    public function test_seller_submission_creates_pending_review_property_and_logs_notification(): void
    {
        $payload = [
            'ownerName' => 'Nimal Perera',
            'phone' => '0771234567',
            'email' => 'nimal@example.com',
            'title' => '45 Perch Scenic Land Near Kegalle Town',
            'district' => 'Kegalle',
            'city' => 'Kegalle',
            'propertyType' => 'Bare Land',
            'acres' => 0,
            'roods' => 1,
            'perches' => 5, // 45 perches
            'askingPrice' => 4500000,
            'deedType' => 'Sinnakkara',
            'notes' => '15ft wide concrete access road.',
            'privacy_acknowledged' => true,
            'marketing_consent' => false,
            'privacy_policy_version' => '2026-12-24',
        ];

        $response = $this->postJson('/api/v1/seller-submissions', $payload);
        $response->assertCreated()
            ->assertJsonPath('data.status', 'Pending_Review')
            ->assertJsonPath('data.totalExtentPerches', 45);

        $property = BrokerageProperty::findOrFail($response->json('data.id'));

        try {
            $this->assertSame('Pending_Review', $property->status);
            $this->assertEquals(45.0, (float) $property->total_extent_perches);
            $this->assertTrue(
                NotificationLog::where('event_type', 'seller_submission')
                    ->where('notifiable_id', $property->id)
                    ->where('status', 'Simulated')
                    ->exists()
            );
        } finally {
            \App\Models\PrivacyConsent::where('subject_type', BrokerageProperty::class)->where('subject_id', $property->id)->delete();
            NotificationLog::where('event_type', 'seller_submission')->where('notifiable_id', $property->id)->delete();
            $property->forceDelete();
        }
    }

    public function test_service_quote_endpoint_creates_tagged_lead(): void
    {
        $response = $this->postJson('/api/v1/service-quotes', [
            'customerName' => 'Kamal Wijesinghe',
            'phone' => '0712223344',
            'email' => 'kamal@example.com',
            'district' => 'Kandy',
            'location' => 'Peradeniya',
            'vertical' => 'Solar_Engineering',
            'estimatedScope' => '10 kW Net Accounting',
            'estimatedBudget' => 1950000,
            'notes' => 'Three-phase rooftop array.',
            'privacy_acknowledged' => true,
            'marketing_consent' => false,
            'privacy_policy_version' => '2026-12-24',
        ]);

        $response->assertCreated();
        $lead = BrokerageLead::findOrFail($response->json('data.id'));

        try {
            $this->assertSame('Solar_Engineering', $lead->service_vertical);
            $this->assertSame('Solar_Engineering', $lead->preferred_property_type);
        } finally {
            \App\Models\PrivacyConsent::where('subject_type', BrokerageLead::class)->where('subject_id', $lead->id)->delete();
            NotificationLog::where('event_type', 'service_quote')->where('notifiable_id', $lead->id)->delete();
            $lead->forceDelete();
        }
    }

    public function test_cashier_receipt_and_ep_reminder_command_create_simulated_logs_without_duplicates(): void
    {
        /** @var SystemSettingsService $settings */
        $settings = app(SystemSettingsService::class);
        $origDriver = $settings->get('sms_driver', 'log');
        $settings->set('sms_driver', 'log');

        $customer = Customer::create([
            'full_name' => 'SMS Test Customer',
            'nic_or_passport' => '90' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '0779876543',
            'permanent_address' => 'Kegalle',
        ]);

        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $schedule = EasyPaymentSchedule::create([
            'loan_number' => 'LN-SMS-' . random_int(1000, 9999),
            'project_id' => $project->id,
            'customer_id' => $customer->id,
            'plan_name' => 'SMS Reminder Plan',
            'down_payment_pct' => 30,
            'tenure_months' => 12,
            'interest_rate_pct' => 18,
            'total_amount' => 1000000,
            'down_payment_amount' => 300000,
            'principal_amount' => 700000,
            'total_interest' => 100000,
            'monthly_rental' => 50000,
            'start_date' => now()->subMonth()->toDateString(),
            'status' => 'Active',
        ]);

        LoanRepaymentEntry::create([
            'easy_payment_schedule_id' => $schedule->id,
            'instalment_number' => 1,
            'scheduled_rental' => 50000,
            'scheduled_capital' => 42000,
            'scheduled_interest' => 8000,
            'due_date' => now()->addDays(3)->toDateString(),
            'status' => 'Pending',
        ]);

        $receipt = null;

        try {
            // 1. Receipt SMS simulation
            $receipt = app(CashierService::class)->recordReceipt([
                'receipt_type' => 'Other',
                'customer_id' => $customer->id,
                'project_id' => $project->id,
                'amount' => 35000,
                'payment_method' => 'Cash',
            ]);

            $receiptLog = NotificationLog::where('event_type', 'receipt_posted')
                ->where('notifiable_id', $receipt->id)
                ->first();

            $this->assertNotNull($receiptLog);
            $this->assertSame('Simulated', $receiptLog->status);
            $this->assertSame('94779876543', $receiptLog->recipient_contact);

            // 2. EP Reminder Command queues once & deduplicates within 5 days
            $this->artisan('winwin:send-ep-reminders')->assertSuccessful();
            $firstCount = NotificationLog::where('event_type', 'ep_reminder')
                ->where('notifiable_id', $schedule->id)
                ->count();
            $this->assertSame(1, $firstCount);

            $this->artisan('winwin:send-ep-reminders')->assertSuccessful();
            $secondCount = NotificationLog::where('event_type', 'ep_reminder')
                ->where('notifiable_id', $schedule->id)
                ->count();
            $this->assertSame(1, $secondCount);
        } finally {
            $settings->set('sms_driver', $origDriver);
            if ($receipt) {
                NotificationLog::where('notifiable_id', $receipt->id)->where('notifiable_type', PaymentReceipt::class)->delete();
                $receipt->forceDelete();
            }
            NotificationLog::where('notifiable_id', $schedule->id)->where('notifiable_type', EasyPaymentSchedule::class)->delete();
            $schedule->repaymentEntries()->delete();
            $schedule->delete();
            $customer->forceDelete();
        }
    }

    public function test_customer_portal_auth_ownership_isolation_and_disabled_gate(): void
    {
        $director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();

        $custA = Customer::create([
            'full_name' => 'Portal Owner A',
            'nic_or_passport' => '91' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '0771110001',
            'email' => 'portal.a@example.com',
            'permanent_address' => 'Kandy',
            'portal_enabled' => true,
            'portal_password' => Hash::make('Secret@123'),
        ]);

        $custB = Customer::create([
            'full_name' => 'Portal Owner B (Disabled)',
            'nic_or_passport' => '92' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '0771110002',
            'email' => 'portal.b@example.com',
            'permanent_address' => 'Colombo',
            'portal_enabled' => false,
            'portal_password' => Hash::make('Secret@123'),
        ]);

        $project = Project::where('code', 'PRJ-HER-001')->firstOrFail();
        $resA = ProjectReservation::create([
            'project_id' => $project->id,
            'customer_id' => $custA->id,
            'customer_name' => $custA->full_name,
            'customer_nic' => $custA->nic_or_passport,
            'customer_phone' => $custA->phone_primary,
            'land_extent' => 10,
            'perch_price' => 100000,
            'la_tax_pct' => 0,
            'vat_pct' => 0,
            'purchase_mode' => 'Outright',
            'status' => 'Confirmed',
        ]);

        $receiptA = PaymentReceipt::create([
            'receipt_date' => now()->toDateString(),
            'receipt_type' => 'Reservation_Deposit',
            'customer_id' => $custA->id,
            'project_id' => $project->id,
            'project_reservation_id' => $resA->id,
            'payer_name' => $custA->full_name,
            'amount' => 100000,
            'payment_method' => 'Cash',
            'status' => 'Posted',
            'received_by_id' => $director->id,
        ]);

        $receiptB = PaymentReceipt::create([
            'receipt_date' => now()->toDateString(),
            'receipt_type' => 'Other',
            'customer_id' => $custB->id,
            'payer_name' => $custB->full_name,
            'amount' => 50000,
            'payment_method' => 'Cash',
            'status' => 'Posted',
            'received_by_id' => $director->id,
        ]);

        try {
            // Disabled customer receives 403 Forbidden
            $this->postJson('/api/v1/portal/login', [
                'identifier' => $custB->nic_or_passport,
                'password' => 'Secret@123',
            ])->assertForbidden();

            // Enabled customer logs in cleanly
            $loginResp = $this->postJson('/api/v1/portal/login', [
                'identifier' => $custA->nic_or_passport,
                'password' => 'Secret@123',
            ])->assertOk();

            $token = $loginResp->json('data.accessToken');
            $this->assertNotEmpty($token);

            // Customer token CANNOT hit staff /api/v1/auth/me
            $this->withToken($token)
                ->getJson('/api/v1/auth/me')
                ->assertForbidden();

            // Dashboard & Reservations return only Customer A records
            $this->withToken($token)
                ->getJson('/api/v1/portal/dashboard')
                ->assertOk()
                ->assertJsonPath('data.kpis.activeReservationsCount', 1);

            $this->withToken($token)
                ->getJson('/api/v1/portal/reservations')
                ->assertOk()
                ->assertJsonCount(1, 'data');

            // Can stream own receipt PDF, CANNOT stream Customer B's receipt PDF (403)
            $ownPdf = $this->withToken($token)
                ->get("/api/v1/portal/receipts/{$receiptA->receipt_no}/pdf");
            $ownPdf->assertOk();
            $this->assertStringStartsWith('%PDF', $ownPdf->getContent());

            $this->withToken($token)
                ->getJson("/api/v1/portal/receipts/{$receiptB->receipt_no}/pdf")
                ->assertForbidden();
        } finally {
            $receiptA->forceDelete();
            $receiptB->forceDelete();
            $resA->delete();
            $custA->tokens()->delete();
            $custA->forceDelete();
            $custB->forceDelete();
        }
    }
}
