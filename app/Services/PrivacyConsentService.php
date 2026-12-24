<?php

namespace App\Services;

use App\Models\PrivacyConsent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PrivacyConsentService
{
    private const MAX_USER_AGENT_LENGTH = 512;

    /**
     * Record a PDPA Schedule III consent & privacy acknowledgment audit entry.
     *
     * @param  array{
     *     full_name?: string|null,
     *     email?: string|null,
     *     phone?: string|null,
     *     privacy_acknowledged: bool,
     *     marketing_consent?: bool,
     *     policy_version?: string|null,
     * }  $data
     */
    public function record(
        string $formSource,
        array $data,
        ?Model $subject = null,
        ?Request $request = null
    ): PrivacyConsent {
        $normalizedSource = $this->normalizeSource($formSource);
        $policyVersion = trim((string) ($data['policy_version'] ?? ''));
        if ($policyVersion === '') {
            $policyVersion = (string) config('privacy.policy_version', '2026-12-24');
        }

        $acknowledgmentText = $this->acknowledgmentTextFor($normalizedSource);
        $marketingConsent = (bool) ($data['marketing_consent'] ?? false);
        $marketingText = $marketingConsent
            ? (string) config('privacy.marketing_text')
            : null;

        $userAgent = $request?->userAgent();
        if (is_string($userAgent) && strlen($userAgent) > self::MAX_USER_AGENT_LENGTH) {
            $userAgent = substr($userAgent, 0, self::MAX_USER_AGENT_LENGTH);
        }

        return PrivacyConsent::create([
            'form_source' => $normalizedSource,
            'subject_type' => $subject ? $subject->getMorphClass() : null,
            'subject_id' => $subject?->getKey(),
            'full_name' => $data['full_name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'privacy_acknowledged' => (bool) $data['privacy_acknowledged'],
            'marketing_consent' => $marketingConsent,
            'policy_version' => $policyVersion,
            'acknowledgment_text' => $acknowledgmentText,
            'marketing_text' => $marketingText,
            'ip_address' => $request?->ip(),
            'user_agent' => $userAgent,
            'consented_at' => now(),
            'withdrawn_at' => null,
        ]);
    }

    public function acknowledgmentTextFor(string $formSource): string
    {
        $texts = (array) config('privacy.acknowledgment_texts', []);

        return (string) ($texts[$formSource] ?? config('privacy.default_acknowledgment_text'));
    }

    private function normalizeSource(string $formSource): string
    {
        $allowed = array_keys((array) config('privacy.acknowledgment_texts', []));

        return in_array($formSource, $allowed, true) ? $formSource : 'property_inquiry';
    }
}
