<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $table = 'events';

    protected $primaryKey = 'id_event';

    public $timestamps = true;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'banner_image',
        'description',
        'speaker_name',
        'speaker_title',
        'speaker_institution',
        'speaker_avatar',
        'event_date',
        'start_time',
        'end_time',
        'location_type',
        'location_link',
        'quota',
        'certificate_template',
        'is_active',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_active' => 'boolean',
        'quota' => 'integer',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title).'-'.Str::random(5);
            }
        });
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class, 'event_id', 'id_event');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'i4_talks' => 'I-4 Talks',
            'symposium' => 'Simposium Internasional',
            'visiting_scholar' => 'Visiting Scholar Program',
            default => 'Acara Keilmuan',
        };
    }
}
