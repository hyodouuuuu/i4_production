<?php

namespace App\Jobs;

use App\Mail\EventPublishedMail;
use App\Models\EventNotificationDelivery;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class SendEventNotification implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $uniqueFor = 3600;

    public function __construct(public int $deliveryId) {}

    public function uniqueId(): string
    {
        return (string) $this->deliveryId;
    }

    public function backoff(): array
    {
        return [30, 120];
    }

    public function handle(): void
    {
        $delivery = EventNotificationDelivery::with(['event', 'registration', 'user'])
            ->findOrFail($this->deliveryId);

        if ($delivery->status === EventNotificationDelivery::STATUS_SENT) {
            return;
        }

        if (! in_array($delivery->status, [
            EventNotificationDelivery::STATUS_PENDING,
            EventNotificationDelivery::STATUS_FAILED,
        ], true)) {
            return;
        }

        if (! $this->isAllowedInTestMode($delivery->recipient_email)) {
            $delivery->update([
                'status' => EventNotificationDelivery::STATUS_TEST_SKIPPED,
                'processed_at' => now(),
            ]);

            return;
        }

        $delivery->increment('attempts');

        try {
            $recipientName = $delivery->user?->name
                ?: $delivery->user?->username
                ?: $delivery->registration?->name
                ?: 'Member I4Indonesia';

            Mail::to($delivery->recipient_email)->send(
                new EventPublishedMail($delivery->event, $recipientName)
            );

            $delivery->update([
                'status' => EventNotificationDelivery::STATUS_SENT,
                'error' => null,
                'sent_at' => now(),
                'processed_at' => now(),
            ]);
        } catch (Throwable $exception) {
            $delivery->update([
                'status' => EventNotificationDelivery::STATUS_FAILED,
                'error' => Str::limit($exception->getMessage(), 2000),
                'processed_at' => now(),
            ]);

            Log::error('Gagal mengirim notifikasi publikasi event.', [
                'event_id' => $delivery->event_id,
                'registration_id' => $delivery->event_registration_id,
                'delivery_id' => $delivery->id,
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    public function failed(Throwable $exception): void
    {
        $delivery = EventNotificationDelivery::find($this->deliveryId);

        if (! $delivery || $delivery->status === EventNotificationDelivery::STATUS_SENT) {
            return;
        }

        $delivery->update([
            'status' => EventNotificationDelivery::STATUS_FAILED,
            'error' => Str::limit($exception->getMessage(), 2000),
            'processed_at' => now(),
        ]);
    }

    private function isAllowedInTestMode(?string $email): bool
    {
        if (! config('event_notifications.test_mode')) {
            return true;
        }

        $allowlist = config('event_notifications.test_recipients', []);

        return in_array(strtolower(trim((string) $email)), $allowlist, true);
    }
}
