<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'to_username',
        'from_name',
        'from_email',
        'subject',
        'message',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // Relationship to Member (receiver)
    public function receiver()
    {
        return $this->belongsTo(Member::class, 'to_username', 'username');
    }
}
