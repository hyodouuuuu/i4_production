<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventNotificationDelivery extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_SENT = 'sent';

    public const STATUS_FAILED = 'failed';

    public const STATUS_INVALID = 'invalid';

    public const STATUS_DUPLICATE = 'duplicate';

    public const STATUS_TEST_SKIPPED = 'test_skipped';

    protected $fillable = [
        'event_id',
        'event_registration_id',
        'recipient_user_id',
        'recipient_email',
        'status',
        'attempts',
        'error',
        'sent_at',
        'processed_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id', 'id_event');
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(EventRegistration::class, 'event_registration_id', 'id_registration');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_user_id', 'id_anggota');
    }
}
