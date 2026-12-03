<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publication extends Model
{
    protected $fillable = [
        'paper_submission_id',
        'publication_title',
        'doi',
        'citation',
        'license',
        'publication_date',
        'publisher',
        'volume',
        'issue',
        'page_range',
        'publication_metadata',
        'author_approval_at',
        'author_approval_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'publication_date' => 'date',
            'publication_metadata' => 'array',
            'author_approval_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(fn (Publication $publication) => PaperSubmission::incrementMetadataVersion($publication->paper_submission_id));
        static::updated(function (Publication $publication): void {
            if ($publication->wasChanged([
                'publication_title',
                'doi',
                'citation',
                'license',
                'publication_date',
                'publisher',
                'volume',
                'issue',
                'page_range',
                'publication_metadata',
            ])) {
                PaperSubmission::incrementMetadataVersion($publication->paper_submission_id);
            }
        });
    }

    public function paperSubmission(): BelongsTo
    {
        return $this->belongsTo(PaperSubmission::class);
    }

    public function authorApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_approval_by', 'id_anggota');
    }

    public function consents(): HasMany
    {
        return $this->hasMany(PublicationConsent::class);
    }
}
