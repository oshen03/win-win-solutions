<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    public function isEnabled(): bool
    {
        $configured = config('services.recaptcha.enabled');
        $secret = trim((string) config('services.recaptcha.secret_key', ''));

        if ($configured !== null && $configured !== '') {
            return filter_var($configured, FILTER_VALIDATE_BOOLEAN);
        }

        // Automatically enforce whenever a secret key is configured.
        return $secret !== '';
    }

    /**
     * Verify a Google reCAPTCHA v2 response token.
     */
    public function verify(?string $token, ?string $remoteIp = null): bool
    {
        if (! $this->isEnabled()) {
            return true;
        }

        $token = trim((string) $token);
        if ($token === '') {
            return false;
        }

        $secret = trim((string) config('services.recaptcha.secret_key', ''));
        if ($secret === '') {
            Log::warning('reCAPTCHA verification is enabled but RECAPTCHA_SECRET_KEY is missing.');

            return false;
        }

        $verifyUrl = (string) config('services.recaptcha.verify_url', 'https://www.google.com/recaptcha/api/siteverify');

        try {
            $payload = [
                'secret' => $secret,
                'response' => $token,
            ];

            if ($remoteIp) {
                $payload['remoteip'] = $remoteIp;
            }

            $response = Http::asForm()->timeout(8)->post($verifyUrl, $payload);

            if (! $response->successful()) {
                Log::warning('reCAPTCHA verification HTTP failure.', ['status' => $response->status()]);

                return false;
            }

            return (bool) $response->json('success', false);
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verification request failed.', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
