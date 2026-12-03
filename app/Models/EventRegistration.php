<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EventRegistration extends Model
{
    protected $table = 'event_registrations';

    protected $primaryKey = 'id_registration';

    public $timestamps = true;

    protected $fillable = [
        'event_id',
        'user_id',
        'registration_code',
        'name',
        'email',
        'institution',
        'phone',
        'role',
        'attendance_status',
        'certificate_number',
        'certificate_path',
        'certified_at',
    ];

    protected $casts = [
        'certified_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id', 'id_event');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_anggota');
    }

    public function notificationDelivery(): HasOne
    {
        return $this->hasOne(EventNotificationDelivery::class, 'event_registration_id', 'id_registration');
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'speaker' => 'Pembicara',
            'moderator' => 'Moderator',
            default => 'Peserta',
        };
    }
}
