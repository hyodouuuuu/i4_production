<?php

namespace App\Mail;

use App\Models\Member;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RewardProgramApprovedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $member;

    public function __construct(User $user, Member $member)
    {
        $this->user = $user;
        $this->member = $member;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pembayaran Reward Program Telah Disetujui Bendahara',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reward_program_approved',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}