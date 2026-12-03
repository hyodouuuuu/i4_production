<?php

namespace App\Mail;

use App\Models\I4PrimeSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class I4PrimeSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public $submission;

    public function __construct(I4PrimeSubmission $submission)
    {
        $this->submission = $submission;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Artikel I4 Prime Berhasil Disubmit',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.i4prime_submitted',
        );
    }
}
