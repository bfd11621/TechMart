<?php

namespace App\Mail;

use App\Models\Inquiry;
use App\Services\MailSettingsService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminInquiryNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Inquiry $inquiry,
        public string $reference,
    ) {
    }

    public function envelope(): Envelope
    {
        $fromAddress = MailSettingsService::fromAddress();
        $fromName = MailSettingsService::fromName();
        $isRegistration = $this->inquiry->type === 'registration';
        $label = $isRegistration ? 'Company registration' : 'Contact inquiry';

        return new Envelope(
            from: $fromAddress !== '' ? new Address($fromAddress, $fromName) : null,
            replyTo: $this->inquiry->email
                ? [new Address($this->inquiry->email, $this->inquiry->name ?: 'Customer')]
                : [],
            subject: "[{$label}] {$this->reference} — {$this->inquiry->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin_inquiry_notification',
        );
    }
}
