<?php

namespace App\Mail;

use App\Models\RfqRequest;
use App\Services\MailSettingsService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminRfqNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public RfqRequest $rfq)
    {
    }

    public function envelope(): Envelope
    {
        $fromAddress = MailSettingsService::fromAddress();
        $fromName = MailSettingsService::fromName();

        return new Envelope(
            from: $fromAddress !== '' ? new Address($fromAddress, $fromName) : null,
            replyTo: $this->rfq->customer_email
                ? [new Address($this->rfq->customer_email, $this->rfq->customer_name ?: 'Customer')]
                : [],
            subject: "[Commercial Inquiry] {$this->rfq->rfq_number} — {$this->rfq->customer_name} ({$this->rfq->company_name})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin_rfq_notification',
        );
    }
}
