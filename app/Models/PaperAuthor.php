<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaperAuthor extends Model
{
    protected $fillable = [
        'paper_submission_id',
        'author_name',
        'affiliation',
        'email',
        'author_order',
        'is_corresponding_author',
    ];

    protected function casts(): array
    {
        return [
            'author_order' => 'integer',
            'is_corresponding_author' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::created(fn (PaperAuthor $author) => PaperSubmission::incrementMetadataVersion($author->paper_submission_id));
        static::deleted(fn (PaperAuthor $author) => PaperSubmission::incrementMetadataVersion($author->paper_submission_id));
        static::updated(function (PaperAuthor $author): void {
            if ($author->wasChanged(['author_name', 'affiliation', 'author_order', 'is_corresponding_author'])) {
                PaperSubmission::incrementMetadataVersion($author->paper_submission_id);
            }
        });
    }

    public function paperSubmission(): BelongsTo
    {
        return $this->belongsTo(PaperSubmission::class);
    }
}
