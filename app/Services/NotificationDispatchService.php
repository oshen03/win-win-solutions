<?php

namespace App\Services;

use App\Jobs\SendOutboundNotificationJob;
use App\Models\NotificationLog;
use Illuminate\Database\Eloquent\Model;

class NotificationDispatchService
{
    public function __construct(protected SystemSettingsService $settings)
    {
    }

    /**
     * Normalize Sri Lankan phone numbers (e.g. 0771234567, +94 77 123 4567) to 947XXXXXXXX.
     */
    public function normalizeSriLankanPhone(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if (! $digits) {
            return null;
        }

        if (str_starts_with($digits, '0094')) {
            $digits = '94' . substr($digits, 4);
        } elseif (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = '94' . substr($digits, 1);
        } elseif (! str_starts_with($digits, '94') && strlen($digits) === 9 && str_starts_with($digits, '7')) {
            $digits = '94' . $digits;
        }

        return strlen($digits) >= 11 ? $digits : null;
    }

    /**
     * Render template placeholders such as {customer_name}, {receipt_no}, {amount}.
     *
     * @param  array<string, string|int|float|null>  $placeholders
     */
    public function renderTemplate(string $template, array $placeholders): string
    {
        $replacements = [];
        foreach ($placeholders as $key => $val) {
            $replacements['{' . $key . '}'] = (string) ($val ?? '');
        }

        return strtr($template, $replacements);
    }

    /**
     * Queue an outbound SMS notification from a configurable SystemSettings template.
     *
     * @param  array<string, string|int|float|null>  $placeholders
     */
    public function sendSmsFromTemplate(
        string $eventType,
        string $templateKey,
        string $defaultTemplate,
        ?string $recipientPhone,
        ?string $recipientName = null,
        array $placeholders = [],
        ?Model $notifiable = null,
        ?string $toggleKey = null
    ): ?NotificationLog {
        if ($toggleKey && ! $this->settings->getBool($toggleKey, true)) {
            return null;
        }

        $normalized = $this->normalizeSriLankanPhone($recipientPhone);
        if (! $normalized) {
            return null;
        }

        $template = (string) $this->settings->get($templateKey, $defaultTemplate);
        $message = $this->renderTemplate($template !== '' ? $template : $defaultTemplate, $placeholders);

        return $this->dispatch('sms', $eventType, $normalized, $recipientName, null, $message, $notifiable);
    }

    /**
     * Queue an outbound SMS or Email notification directly.
     */
    public function dispatch(
        string $channel,
        string $eventType,
        string $recipientContact,
        ?string $recipientName,
        ?string $subject,
        string $messageBody,
        ?Model $notifiable = null
    ): NotificationLog {
        $log = NotificationLog::create([
            'channel' => $channel,
            'event_type' => $eventType,
            'recipient_name' => $recipientName,
            'recipient_contact' => $recipientContact,
            'subject' => $subject,
            'message_body' => $messageBody,
            'status' => 'Queued',
            'notifiable_type' => $notifiable ? $notifiable::class : null,
            'notifiable_id' => $notifiable?->getKey(),
        ]);

        SendOutboundNotificationJob::dispatch($log->id);

        return $log->fresh();
    }
}
