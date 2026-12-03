<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaperReview extends Model
{
    protected $fillable = [
        'paper_submission_id',
        'reviewer_id',
        'review_round',
        'originality_score',
        'relevance_score',
        'methodology_score',
        'writing_quality_score',
        'results_conclusions_score',
        'general_comments',
        'internal_notes',
        'decision',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'review_round' => 'integer',
            'originality_score' => 'integer',
            'relevance_score' => 'integer',
            'methodology_score' => 'integer',
            'writing_quality_score' => 'integer',
            'results_conclusions_score' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function paperSubmission(): BelongsTo
    {
        return $this->belongsTo(PaperSubmission::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id', 'id_anggota');
    }
}
