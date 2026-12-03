<?php

namespace App\Mail;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventPublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Event $event,
        public string $recipientName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Informasi Event I4Indonesia: '.$this->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.events.published',
            with: [
                'event' => $this->event,
                'recipientName' => $this->recipientName,
            ],
        );
    }
}
