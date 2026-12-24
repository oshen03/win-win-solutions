<?php

namespace Tests\Feature\Api;

use App\Filament\Resources\PrivacyConsentResource;
use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\NotificationLog;
use App\Models\PrivacyConsent;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class PrivacyConsentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('inquiries|127.0.0.1');
    }

    public function test_inquiry_rejects_missing_or_false_privacy_acknowledged(): void
    {
        $this->postJson('/api/v1/inquiries', [
            'customerName' => 'Missing Consent Buyer',
            'customerPhone' => '077 000 1111',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['privacy_acknowledged']);

        $this->postJson('/api/v1/inquiries', [
            'customerName' => 'False Consent Buyer',
            'customerPhone' => '077 000 1112',
            'privacy_acknowledged' => false,
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['privacy_acknowledged']);

        $this->assertDatabaseMissing('brokerage_leads', ['customer_phone' => '077 000 1111']);
        $this->assertDatabaseMissing('brokerage_leads', ['customer_phone' => '077 000 1112']);
    }

    public function test_seller_submission_and_service_quote_reject_missing_privacy_acknowledged(): void
    {
        $this->postJson('/api/v1/seller-submissions', [
            'ownerName' => 'No Ack Owner',
            'phone' => '077 000 2222',
            'title' => 'Test Land',
            'district' => 'Kegalle',
            'city' => 'Kegalle',
            'propertyType' => 'Bare Land',
            'askingPrice' => 5000000,
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['privacy_acknowledged']);

        $this->postJson('/api/v1/service-quotes', [
            'customerName' => 'No Ack Quote',
            'phone' => '077 000 3333',
            'vertical' => 'Solar_Engineering',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['privacy_acknowledged']);
    }

    public function test_inquiry_succeeds_without_marketing_and_logs_consent_snapshot(): void
    {
        $phone = '077 444 5566';

        $response = $this->postJson('/api/v1/inquiries', [
            'customerName' => 'Consent Test Buyer',
            'customerPhone' => $phone,
            'customerEmail' => 'consent.buyer@example.lk',
            'privacyAcknowledged' => true,
            'marketingConsent' => false,
        ])->assertCreated();

        $leadId = $response->json('data.id');
        $consent = PrivacyConsent::query()
            ->where('subject_type', BrokerageLead::class)
            ->where('subject_id', $leadId)
            ->first();

        try {
            $this->assertNotNull($consent);
            $this->assertSame('property_inquiry', $consent->form_source);
            $this->assertTrue($consent->privacy_acknowledged);
            $this->assertFalse($consent->marketing_consent);
            $this->assertNull($consent->marketing_text);
            $this->assertSame(config('privacy.policy_version'), $consent->policy_version);
            $this->assertSame(
                config('privacy.acknowledgment_texts.property_inquiry'),
                $consent->acknowledgment_text
            );
            $this->assertNotNull($consent->consented_at);
            $this->assertNull($consent->withdrawn_at);
        } finally {
            $consent?->delete();
            BrokerageLead::where('id', $leadId)->forceDelete();
        }
    }

    public function test_seller_submission_with_marketing_consent_logs_form_specific_snapshot_and_supports_withdrawal(): void
    {
        $response = $this->postJson('/api/v1/seller-submissions', [
            'ownerName' => 'Consent Seller',
            'phone' => '077 555 6677',
            'email' => 'seller@example.lk',
            'title' => '30 Perch Consent Test Land',
            'district' => 'Kegalle',
            'city' => 'Kegalle',
            'propertyType' => 'Bare Land',
            'perches' => 30,
            'askingPrice' => 6000000,
            'privacyAcknowledged' => true,
            'marketingConsent' => true,
            'privacyPolicyVersion' => '2026-12-24',
        ])->assertCreated();

        $propertyId = $response->json('data.id');
        $consent = PrivacyConsent::query()
            ->where('subject_type', BrokerageProperty::class)
            ->where('subject_id', $propertyId)
            ->first();

        try {
            $this->assertNotNull($consent);
            $this->assertSame('seller_submission', $consent->form_source);
            $this->assertTrue($consent->marketing_consent);
            $this->assertTrue($consent->isMarketingActive());
            $this->assertSame(config('privacy.marketing_text'), $consent->marketing_text);
            $this->assertSame(
                config('privacy.acknowledgment_texts.seller_submission'),
                $consent->acknowledgment_text
            );

            $this->assertTrue($consent->markMarketingWithdrawn());
            $consent->refresh();
            $this->assertNotNull($consent->withdrawn_at);
            $this->assertFalse($consent->isMarketingActive());
            // Second call is a safe no-op
            $this->assertFalse($consent->markMarketingWithdrawn());
        } finally {
            $consent?->delete();
            NotificationLog::where('event_type', 'seller_submission')->where('notifiable_id', $propertyId)->delete();
            BrokerageProperty::where('id', $propertyId)->forceDelete();
        }
    }

    public function test_service_quote_logs_service_quote_snapshot(): void
    {
        $response = $this->postJson('/api/v1/service-quotes', [
            'customerName' => 'Quote Consent Tester',
            'phone' => '077 666 7788',
            'vertical' => 'Residential_Construction',
            'privacy_acknowledged' => true,
            'marketing_consent' => false,
        ])->assertCreated();

        $leadId = $response->json('data.id');
        $consent = PrivacyConsent::query()
            ->where('subject_type', BrokerageLead::class)
            ->where('subject_id', $leadId)
            ->first();

        try {
            $this->assertNotNull($consent);
            $this->assertSame('service_quote', $consent->form_source);
            $this->assertSame(
                config('privacy.acknowledgment_texts.service_quote'),
                $consent->acknowledgment_text
            );
        } finally {
            $consent?->delete();
            NotificationLog::where('event_type', 'service_quote')->where('notifiable_id', $leadId)->delete();
            BrokerageLead::where('id', $leadId)->forceDelete();
        }
    }

    public function test_privacy_consent_resource_is_read_only_and_role_restricted(): void
    {
        $dummy = new PrivacyConsent();

        $this->assertFalse(PrivacyConsentResource::canCreate());
        $this->assertFalse(PrivacyConsentResource::canEdit($dummy));
        $this->assertFalse(PrivacyConsentResource::canDelete($dummy));
        $this->assertFalse(PrivacyConsentResource::canDeleteAny());

        $director = User::where('email', 'director@winwinsolutions.lk')->first();
        if ($director) {
            $this->actingAs($director);
            $this->assertTrue(PrivacyConsentResource::canAccess());
        }
    }
}
