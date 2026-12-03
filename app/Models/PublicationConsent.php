<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicationConsent extends Model
{
    protected $fillable = [
        'paper_submission_id',
        'publication_id',
        'owner_id',
        'decision',
        'metadata_hash',
        'metadata_snapshot',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata_snapshot' => 'array',
            'responded_at' => 'datetime',
        ];
    }

    public function paperSubmission(): BelongsTo
    {
        return $this->belongsTo(PaperSubmission::class);
    }

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id', 'id_anggota');
    }
}
