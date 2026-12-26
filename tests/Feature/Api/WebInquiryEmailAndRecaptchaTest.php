<?php

namespace Tests\Feature\Api;

use App\Mail\WebInquiryMail;
use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\PrivacyConsent;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class WebInquiryEmailAndRecaptchaTest extends TestCase
{
    public function test_inquiry_endpoints_send_minimalist_email_from_noreply_to_services_gmail(): void
    {
        Mail::fake();
        Config::set('services.recaptcha.enabled', false);
        Config::set('mail.noreply.address', 'noreply@winwinsolutions.lk');
        Config::set('mail.inquiry_to', 'winwinsolutions.services@gmail.com');

        $uniquePhone = '077' . random_int(1000000, 9999999);

        try {
            $response = $this->postJson('/api/v1/inquiries', [
                'customerName' => 'Minimalist Email Tester',
                'customerPhone' => $uniquePhone,
                'customerEmail' => 'tester@example.com',
                'budget' => 15000000,
                'notes' => 'Interested in visiting this Saturday.',
                'privacy_acknowledged' => true,
            ]);

            $response->assertCreated();

            Mail::assertSent(WebInquiryMail::class, function (WebInquiryMail $mail): bool {
                $envelope = $mail->envelope();
                $rendered = $mail->render();

                $this->assertSame('noreply@winwinsolutions.lk', $envelope->from->address);
                $this->assertTrue($mail->hasTo('winwinsolutions.services@gmail.com'));
                $this->assertTrue($mail->hasReplyTo('tester@example.com'));

                // Contains contact name & submitted details
                $this->assertStringContainsString('Minimalist Email Tester', $rendered);
                $this->assertStringContainsString('Interested in visiting this Saturday.', $rendered);

                // Minimalist header & footer check
                $this->assertStringContainsString('Win Win Solutions', $rendered);
                $this->assertStringContainsString('No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri Lanka', $rendered);
                $this->assertStringContainsString('+94 74 258 6690', $rendered);
                $this->assertStringContainsString('+94 76 251 0250', $rendered);
                $this->assertStringContainsString('+94 70 150 4210', $rendered);

                // Must NOT mention full legal registration name or internal system names
                $this->assertStringNotContainsString('Com (Pvt) Ltd', $rendered);
                $this->assertStringNotContainsString('COM (PVT) LTD', $rendered);
                $this->assertStringNotContainsString('PV 00357665', $rendered);
                $this->assertStringNotContainsString('ERP', $rendered);
                $this->assertStringNotContainsString('Brokering Portal', $rendered);

                return true;
            });
        } finally {
            $leadIds = BrokerageLead::where('customer_phone', $uniquePhone)->pluck('id');
            PrivacyConsent::where('phone', $uniquePhone)->delete();
            BrokerageLead::whereIn('id', $leadIds)->delete();
        }
    }

    public function test_recaptcha_rejects_missing_or_invalid_token_and_accepts_valid_token(): void
    {
        Mail::fake();
        Config::set('services.recaptcha.enabled', true);
        Config::set('services.recaptcha.secret_key', 'test-secret-key');

        $uniquePhone = '071' . random_int(1000000, 9999999);

        try {
            // 1. Missing token -> 422
            $this->postJson('/api/v1/inquiries', [
                'customerName' => 'No Captcha User',
                'customerPhone' => $uniquePhone,
                'privacy_acknowledged' => true,
            ])->assertStatus(422)
                ->assertJsonValidationErrors(['recaptchaToken']);

            Mail::assertNothingSent();

            // 2. Invalid token -> 422, then 3. Valid token -> 201 & email sent
            Http::fake([
                'https://www.google.com/recaptcha/api/siteverify' => Http::sequence()
                    ->push(['success' => false], 200)
                    ->push(['success' => true], 200),
            ]);

            $this->postJson('/api/v1/inquiries', [
                'customerName' => 'Bad Captcha User',
                'customerPhone' => $uniquePhone,
                'privacy_acknowledged' => true,
                'recaptchaToken' => 'bad-token',
            ])->assertStatus(422)
                ->assertJsonValidationErrors(['recaptchaToken']);

            Mail::assertNothingSent();

            $this->postJson('/api/v1/service-quotes', [
                'customerName' => 'Verified Quote Client',
                'phone' => $uniquePhone,
                'vertical' => 'Solar_Engineering',
                'estimatedScope' => '5kW Hybrid System',
                'privacy_acknowledged' => true,
                'recaptchaToken' => 'valid-token',
            ])->assertCreated();

            Mail::assertSent(WebInquiryMail::class, fn (WebInquiryMail $mail) => $mail->hasTo('winwinsolutions.services@gmail.com'));
        } finally {
            PrivacyConsent::where('phone', $uniquePhone)->delete();
            BrokerageLead::where('customer_phone', $uniquePhone)->delete();
        }
    }

    public function test_password_reset_template_is_minimalist(): void
    {
        $html = view('emails.auth.password-reset', [
            'recipientName' => 'Oshen',
            'recipientEmail' => 'test@winwinsolutions.lk',
            'resetUrl' => 'https://winwinsolutions.lk/reset?token=abc',
            'expireMinutes' => 60,
            'initiatedByAdmin' => false,
        ])->render();

        $text = view('emails.auth.password-reset-text', [
            'recipientName' => 'Oshen',
            'recipientEmail' => 'test@winwinsolutions.lk',
            'resetUrl' => 'https://winwinsolutions.lk/reset?token=abc',
            'expireMinutes' => 60,
            'initiatedByAdmin' => false,
        ])->render();

        foreach ([$html, $text] as $content) {
            $this->assertStringContainsString('Win Win Solutions', $content);
            $this->assertStringContainsString('No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle 71000, Sri Lanka', $content);
            $this->assertStringContainsString('+94 74 258 6690', $content);
            $this->assertStringNotContainsString('Com (Pvt) Ltd', $content);
            $this->assertStringNotContainsString('COM (PVT) LTD', $content);
            $this->assertStringNotContainsString('PV 00357665', $content);
            $this->assertStringNotContainsString('ERP', $content);
        }
    }
}
