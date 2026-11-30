<?php

namespace App\Mail;

use App\Models\ContactRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewContactNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactRequest $contactRequest,
        public ?string $service = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->service ? 'Nowe zapytanie: '.$this->service : 'Nowe Zapytanie',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-contact',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
