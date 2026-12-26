<?php

namespace App\Jobs;

use App\Models\NotificationLog;
use App\Services\SystemSettingsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOutboundNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $notificationLogId)
    {
    }

    public function handle(SystemSettingsService $settings): void
    {
        $log = NotificationLog::find($this->notificationLogId);
        if (! $log || in_array($log->status, ['Sent', 'Simulated'], true)) {
            return;
        }

        if ($log->channel === 'sms') {
            $driver = (string) $settings->get('sms_driver', 'log');

            if ($driver === 'log') {
                Log::info("[SMS SIMULATED] To {$log->recipient_contact} ({$log->event_type}): {$log->message_body}");
                $log->update([
                    'status' => 'Simulated',
                    'provider_response' => 'driver=log; simulated locally',
                    'sent_at' => now(),
                ]);

                return;
            }

            $endpoint = (string) $settings->get('sms_api_endpoint', '');
            $apiKey = (string) $settings->get('sms_api_key', '');
            $userId = (string) $settings->get('sms_user_id', '');
            $senderId = (string) $settings->get('sms_sender_id', 'WinWinSol');

            if ($endpoint === '' || $apiKey === '') {
                $log->update([
                    'status' => 'Failed',
                    'provider_response' => "Missing SMS endpoint or API key for driver {$driver}",
                ]);

                return;
            }

            try {
                $payload = match ($driver) {
                    'notify_lk' => [
                        'user_id' => $userId,
                        'api_key' => $apiKey,
                        'sender_id' => $senderId,
                        'to' => $log->recipient_contact,
                        'message' => $log->message_body,
                    ],
                    'text_lk' => [
                        'api_token' => $apiKey,
                        'recipient' => $log->recipient_contact,
                        'sender_id' => $senderId,
                        'message' => $log->message_body,
                    ],
                    default => [
                        'user_id' => $userId,
                        'api_key' => $apiKey,
                        'sender_id' => $senderId,
                        'to' => $log->recipient_contact,
                        'message' => $log->message_body,
                    ],
                };

                $response = Http::timeout(10)->post($endpoint, $payload);

                $log->update([
                    'status' => $response->successful() ? 'Sent' : 'Failed',
                    'provider_response' => "HTTP {$response->status()}: " . substr($response->body(), 0, 500),
                    'sent_at' => $response->successful() ? now() : null,
                ]);
            } catch (\Throwable $e) {
                $log->update([
                    'status' => 'Failed',
                    'provider_response' => $e->getMessage(),
                ]);
            }

            return;
        }

        // Email dispatch
        $mailer = (string) config('mail.default', 'log');
        if ($mailer === 'log') {
            Log::info("[EMAIL SIMULATED] To {$log->recipient_contact} | {$log->subject}: {$log->message_body}");
            $log->update([
                'status' => 'Simulated',
                'provider_response' => 'mailer=log; simulated locally',
                'sent_at' => now(),
            ]);

            return;
        }

        try {
            $subject = $log->subject ?: 'Win Win Solutions Notification';
            $fromAddress = (string) config('mail.noreply.address', 'noreply@winwinsolutions.lk');
            $fromName = (string) config('mail.noreply.name', 'Win Win Solutions');
            $noreplyMailer = config('mail.noreply.mailer');

            $sender = (is_string($noreplyMailer) && $noreplyMailer !== '')
                ? Mail::mailer($noreplyMailer)
                : Mail::getFacadeRoot();

            $sender->send('emails.notification', [
                'subjectLine' => $subject,
                'recipientName' => $log->recipient_name,
                'bodyText' => $log->message_body,
            ], function ($message) use ($log, $subject, $fromAddress, $fromName): void {
                $message->from($fromAddress, $fromName)
                    ->to($log->recipient_contact)
                    ->subject($subject);
            });

            $log->update([
                'status' => 'Sent',
                'provider_response' => "Sent via mailer={$mailer}",
                'sent_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $log->update([
                'status' => 'Failed',
                'provider_response' => $e->getMessage(),
            ]);
        }
    }
}
