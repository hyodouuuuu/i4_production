<?php

namespace App\Models;

use App\Enums\PaperSubmissionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PaperSubmission extends Model
{
    protected $fillable = [
        'submission_code',
        'user_id',
        'title',
        'abstract',
        'keywords',
        'research_category',
        'language',
        'status',
        'submitted_at',
        'accepted_at',
        'rejected_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
            'status' => PaperSubmissionStatus::class,
            'metadata_version' => 'integer',
            'submitted_at' => 'datetime',
            'accepted_at' => 'datetime',
            'rejected_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updated(function (PaperSubmission $submission): void {
            if ($submission->wasChanged(['title', 'abstract', 'keywords', 'research_category', 'language'])) {
                self::incrementMetadataVersion($submission->getKey());
            }
        });
    }

    public static function incrementMetadataVersion(int|string $submissionId): void
    {
        static::query()->whereKey($submissionId)->increment('metadata_version');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_anggota');
    }

    public function authors(): HasMany
    {
        return $this->hasMany(PaperAuthor::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(PaperFile::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(PaperReview::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(PaperStatusHistory::class);
    }

    public function publication(): HasOne
    {
        return $this->hasOne(Publication::class);
    }

    public function publicationConsents(): HasMany
    {
        return $this->hasMany(PublicationConsent::class);
    }
}
