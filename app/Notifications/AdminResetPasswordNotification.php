<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Synchronous password reset notification for Win Win Solutions ERP.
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
            ->greeting('Hello' . (! empty($notifiable->name) ? ' ' . $notifiable->name : '') . ',')
            ->line(
                $this->initiatedByAdmin
                    ? 'A Super Administrator has initiated a password reset for your Win Win Solutions ERP account.'
                    : 'You are receiving this email because we received a password reset request for your Win Win Solutions ERP account.'
            )
            ->action('Reset Password', $this->url)
            ->line("This password reset link will expire in {$expireMinutes} minutes.")
            ->line('If you did not request a password reset, no further action is required and your password remains unchanged.');

        $noreplyMailer = config('mail.noreply.mailer');
        if (is_string($noreplyMailer) && $noreplyMailer !== '') {
            $message->mailer($noreplyMailer);
        }

        return $message;
    }
}
