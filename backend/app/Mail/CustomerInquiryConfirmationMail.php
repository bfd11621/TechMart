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

class CustomerInquiryConfirmationMail extends Mailable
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
        $from = $fromAddress !== '' ? new Address($fromAddress, $fromName) : null;
        $isRegistration = $this->inquiry->type === 'registration';

        return new Envelope(
            from: $from,
            replyTo: $from ? [$from] : [],
            subject: $isRegistration
                ? "Company registration received — {$this->reference}"
                : "We received your inquiry — {$this->reference}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.customer_inquiry_confirmation',
        );
    }
}
