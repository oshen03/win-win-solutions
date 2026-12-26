<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class WebInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, string|null>  $details
     */
    public function __construct(
        public readonly string $heading,
        public readonly string $summaryLine,
        public readonly array $details,
        public readonly ?string $replyToEmail = null,
        public readonly ?string $replyToName = null,
    ) {}

    public function envelope(): Envelope
    {
        $fromAddress = (string) config('mail.noreply.address', 'noreply@winwinsolutions.lk');
        $fromName = (string) config('mail.noreply.name', 'Win Win Solutions');

        $replyTo = [];
        if ($this->replyToEmail && filter_var($this->replyToEmail, FILTER_VALIDATE_EMAIL)) {
            $replyTo[] = new Address($this->replyToEmail, $this->replyToName ?: '');
        }

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            replyTo: $replyTo,
            subject: $this->heading,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.web-inquiry',
            text: 'emails.web-inquiry-text',
        );
    }

    /**
     * Dispatch immediately to winwinsolutions.services@gmail.com from noreply@winwinsolutions.lk.
     *
     * @param  array<string, string|null>  $details
     */
    public static function sendInquiry(
        string $heading,
        string $summaryLine,
        array $details,
        ?string $replyToEmail = null,
        ?string $replyToName = null,
    ): bool {
        $recipient = (string) config('mail.inquiry_to', 'winwinsolutions.services@gmail.com');
        $mailable = new self($heading, $summaryLine, $details, $replyToEmail, $replyToName);

        try {
            $noreplyMailer = config('mail.noreply.mailer');
            if (is_string($noreplyMailer) && $noreplyMailer !== '') {
                Mail::mailer($noreplyMailer)->to($recipient)->send($mailable);
            } else {
                Mail::to($recipient)->send($mailable);
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Failed to send web inquiry email.', [
                'heading' => $heading,
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
