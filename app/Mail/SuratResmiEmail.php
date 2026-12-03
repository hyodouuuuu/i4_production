<?php

namespace App\Mail;

use App\Models\SuratDokumen;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class SuratResmiEmail extends Mailable
{
    use Queueable, SerializesModels;

    public SuratDokumen $document;

    public function __construct(SuratDokumen $document)
    {
        $this->document = $document;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Dokumen Resmi I4: ' . $this->document->perihal . ' (' . $this->document->nomor_surat . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.surat-resmi',
            with: [
                'document' => $this->document,
            ],
        );
    }

    public function attachments(): array
    {
        if ($this->document->file_signed && Storage::disk('public')->exists($this->document->file_signed)) {
            $fullPath = Storage::disk('public')->path($this->document->file_signed);
            $cleanName = 'Surat_I4_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $this->document->nomor_surat) . '_verified.pdf';

            return [
                Attachment::fromPath($fullPath)
                    ->as($cleanName)
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
