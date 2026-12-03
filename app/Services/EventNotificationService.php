<?php

namespace App\Services;

use App\Jobs\SendEventNotification;
use App\Models\Event;
use App\Models\EventNotificationDelivery;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class EventNotificationService
{
    public function queuePublicationNotifications(Event $event): int
    {
        if (! $event->is_active) {
            return 0;
        }

        $registrationsByEmail = $event->registrations()
            ->where('role', 'participant')
            ->orderBy('id_registration')
            ->get()
            ->keyBy(static fn ($registration): string => strtolower(trim($registration->email)));
        $seenEmails = [];
        $queued = 0;

        $members = User::query()
            ->where('status', 'aktif')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->whereHas('member', static function ($query): void {
                $query->where('aktivasi', 'yes')
                    ->whereNotNull('nomeranggota')
                    ->where('nomeranggota', '!=', '')
                    ->where('nomeranggota', '!=', '-');
            })
            ->with('member')
            ->orderBy('id_anggota')
            ->get();

        foreach ($members as $member) {
            $email = strtolower(trim((string) $member->email));
            $registration = $registrationsByEmail->get($email);
            $delivery = EventNotificationDelivery::query()
                ->where('event_id', $event->id_event)
                ->where('recipient_user_id', $member->getKey())
                ->first();

            if (! $delivery && $registration) {
                $delivery = EventNotificationDelivery::query()
                    ->where('event_id', $event->id_event)
                    ->where('event_registration_id', $registration->id_registration)
                    ->first();

                if ($delivery && ! $delivery->recipient_user_id) {
                    $delivery->update(['recipient_user_id' => $member->getKey()]);
                } elseif ($delivery && $delivery->recipient_user_id !== $member->getKey()) {
                    $delivery = null;
                    $registration = null;
                }
            }

            $wasRecentlyCreated = false;
            if (! $delivery) {
                $delivery = EventNotificationDelivery::create([
                    'event_id' => $event->id_event,
                    'event_registration_id' => $registration?->id_registration,
                    'recipient_user_id' => $member->getKey(),
                    'recipient_email' => $email !== '' ? $email : null,
                    'status' => EventNotificationDelivery::STATUS_PENDING,
                ]);
                $wasRecentlyCreated = true;
            }

            if (! $wasRecentlyCreated) {
                continue;
            }

            if (! Validator::make(['email' => $email], ['email' => 'required|email'])->passes()) {
                $delivery->update([
                    'status' => EventNotificationDelivery::STATUS_INVALID,
                    'error' => 'Format email tidak valid.',
                    'processed_at' => now(),
                ]);

                continue;
            }

            if (isset($seenEmails[$email])) {
                $delivery->update([
                    'status' => EventNotificationDelivery::STATUS_DUPLICATE,
                    'error' => 'Alamat email duplikat; notifikasi hanya dikirim satu kali.',
                    'processed_at' => now(),
                ]);

                continue;
            }

            $seenEmails[$email] = true;

            if (! $this->isAllowedInTestMode($email)) {
                $delivery->update([
                    'status' => EventNotificationDelivery::STATUS_TEST_SKIPPED,
                    'error' => 'Dilewati karena tidak termasuk allowlist pengujian.',
                    'processed_at' => now(),
                ]);

                continue;
            }

            SendEventNotification::dispatch($delivery->id);
            $queued++;
        }

        return $queued;
    }

    public function retryUnsentNotifications(Event $event): int
    {
        $deliveries = EventNotificationDelivery::query()
            ->where('event_id', $event->id_event)
            ->whereIn('status', [
                EventNotificationDelivery::STATUS_PENDING,
                EventNotificationDelivery::STATUS_FAILED,
                EventNotificationDelivery::STATUS_TEST_SKIPPED,
            ])
            ->orderBy('id')
            ->get();

        $queued = 0;

        foreach ($deliveries as $delivery) {
            if (! Validator::make(
                ['email' => $delivery->recipient_email],
                ['email' => 'required|email']
            )->passes()) {
                $delivery->update([
                    'status' => EventNotificationDelivery::STATUS_INVALID,
                    'error' => 'Format email tidak valid.',
                    'processed_at' => now(),
                ]);

                continue;
            }

            if (! $this->isAllowedInTestMode($delivery->recipient_email)) {
                $delivery->update([
                    'status' => EventNotificationDelivery::STATUS_TEST_SKIPPED,
                    'error' => 'Dilewati karena tidak termasuk allowlist pengujian.',
                    'processed_at' => now(),
                ]);

                continue;
            }

            $delivery->update([
                'status' => EventNotificationDelivery::STATUS_PENDING,
                'error' => null,
                'processed_at' => null,
            ]);

            SendEventNotification::dispatch($delivery->id);
            $queued++;
        }

        return $queued;
    }

    private function isAllowedInTestMode(string $email): bool
    {
        if (! config('event_notifications.test_mode')) {
            return true;
        }

        return in_array(
            strtolower(trim($email)),
            config('event_notifications.test_recipients', []),
            true,
        );
    }
}
