<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMemberMail extends Mailable
{
    use Queueable, SerializesModels;

    public $fromName;
    public $fromEmail;
    public $messageContent;
    public $targetName;

    public function __construct($fromName, $fromEmail, $messageContent, $targetName)
    {
        $this->fromName = $fromName;
        $this->fromEmail = $fromEmail;
        $this->messageContent = $messageContent;
        $this->targetName = $targetName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pesan Baru dari Anggota I4 Indonesia',
            replyTo: [new Address($this->fromEmail, $this->fromName)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact_member',
        );
    }
}

