<?php

namespace App\Models;

use App\Enums\PaperSubmissionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaperStatusHistory extends Model
{
    protected $fillable = [
        'paper_submission_id',
        'old_status',
        'new_status',
        'changed_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'old_status' => PaperSubmissionStatus::class,
            'new_status' => PaperSubmissionStatus::class,
        ];
    }

    public function paperSubmission(): BelongsTo
    {
        return $this->belongsTo(PaperSubmission::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by', 'id_anggota');
    }
}
