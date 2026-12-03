<?php

namespace App\Jobs;

use App\Mail\BroadcastEmail;
use App\Models\BroadcastMessage;
use App\Models\Message;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBroadcastChunk implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;
    public int $tries = 3;

    public function __construct(
        public int $broadcastId,
        public array $recipients,
    ) {
    }

    public function handle(): void
    {
        $broadcast = BroadcastMessage::findOrFail($this->broadcastId);
        $sent = 0;

        foreach ($this->recipients as $recipient) {
            try {
                Mail::to($recipient['email'])->send(new BroadcastEmail(
                    $broadcast->subject,
                    $broadcast->message,
                    $broadcast->from_name,
                    $broadcast->from_email,
                    $broadcast->image_url,
                ));
                $sent++;
            } catch (\Throwable $exception) {
                Log::error('Failed to send broadcast email', [
                    'broadcast_id' => $broadcast->id,
                    'email' => $recipient['email'],
                    'error' => $exception->getMessage(),
                ]);
            }

            if (!empty($recipient['username'])) {
                try {
                    Message::create([
                        'to_username' => $recipient['username'],
                        'from_name' => $broadcast->from_name,
                        'from_email' => $broadcast->from_email,
                        'subject' => $broadcast->subject,
                        'message' => $broadcast->message,
                        'is_read' => false,
                    ]);
                } catch (\Throwable $exception) {
                    Log::error('Failed to create internal broadcast message', [
                        'broadcast_id' => $broadcast->id,
                        'username' => $recipient['username'],
                        'error' => $exception->getMessage(),
                    ]);
                }
            }
        }

        if ($sent > 0) {
            BroadcastMessage::whereKey($broadcast->id)->increment('total_sent', $sent);
        }
    }
}
