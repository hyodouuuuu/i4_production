<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaperSubmissionStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $paperTitle,
        public string $submissionCode,
        public string $status,
        public string $nextStep,
        public ?string $comments = null,
        public ?string $digitalLibraryUrl = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pembaruan paper '.$this->submissionCode.': '.$this->status,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.paper-submission-status',
            with: [
                'paperTitle' => $this->paperTitle,
                'submissionCode' => $this->submissionCode,
                'status' => $this->status,
                'nextStep' => $this->nextStep,
                'comments' => $this->comments,
                'digitalLibraryUrl' => $this->digitalLibraryUrl,
            ],
        );
    }
}
