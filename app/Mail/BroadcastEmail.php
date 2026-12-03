<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BroadcastEmail extends Mailable
{
    use Queueable, SerializesModels;

    public string $broadcastSubject;
    public string $broadcastMessage;
    public string $fromName;
    public string $fromEmail;
    public ?string $imageUrl;

    public function __construct(string $subject, string $message, string $fromName, string $fromEmail, ?string $imageUrl = null)
    {
        $this->broadcastSubject = $subject;
        $this->broadcastMessage = $message;
        $this->fromName = $fromName;
        $this->fromEmail = $fromEmail;
        $this->imageUrl = $imageUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->broadcastSubject,
            replyTo: [new Address($this->fromEmail, $this->fromName)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.broadcast',
            with: [
                'subject' => $this->broadcastSubject,
                'broadcastBody' => $this->broadcastMessage,
                'fromName' => $this->fromName,
                'imageUrl' => $this->imageUrl,
            ],
        );
    }
}
