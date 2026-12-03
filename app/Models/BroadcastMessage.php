<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BroadcastMessage extends Model
{
    protected $fillable = [
        'title',
        'subject',
        'message',
        'image_path',
        'from_name',
        'from_email',
        'send_type',
        'recipient_filters',
        'recipient_usernames',
        'total_recipients',
        'total_sent',
        'status',
        'created_by',
        'sent_at',
    ];

    protected $casts = [
        'recipient_filters' => 'array',
        'recipient_usernames' => 'array',
        'sent_at' => 'datetime',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }

        if (filter_var($this->image_path, FILTER_VALIDATE_URL)) {
            return $this->image_path;
        }

        return url(ltrim($this->image_path, '/'));
    }

    // Relationship to User (creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_anggota');
    }
}
