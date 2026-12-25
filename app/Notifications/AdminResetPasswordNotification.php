<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Synchronous branded password reset notification for Win Win Solutions ERP.
 *
 * Intentionally does NOT implement ShouldQueue so password resets deliver
 * immediately on shared hosting environments without a persistent queue worker.
 */
class AdminResetPasswordNotification extends Notification
{
    public function __construct(
        public readonly string $token,
        public readonly string $url,
        public readonly bool $initiatedByAdmin = false,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $fromAddress = (string) config('mail.noreply.address', 'noreply@winwinsolutions.lk');
        $fromName = (string) config('mail.noreply.name', 'Win Win Solutions');
        $expireMinutes = (int) config('auth.passwords.' . config('auth.defaults.passwords', 'users') . '.expire', 60);

        $message = (new MailMessage)
            ->from($fromAddress, $fromName)
            ->subject('Reset Your Win Win Solutions ERP Password')
            ->view(
                ['emails.auth.password-reset', 'emails.auth.password-reset-text'],
                [
                    'recipientName' => (string) ($notifiable->name ?? ''),
                    'recipientEmail' => (string) ($notifiable->email ?? ''),
                    'resetUrl' => $this->url,
                    'expireMinutes' => $expireMinutes,
                    'initiatedByAdmin' => $this->initiatedByAdmin,
                ],
            );

        $noreplyMailer = config('mail.noreply.mailer');
        if (is_string($noreplyMailer) && $noreplyMailer !== '') {
            $message->mailer($noreplyMailer);
        }

        return $message;
    }
}
