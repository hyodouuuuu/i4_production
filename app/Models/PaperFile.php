<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaperFile extends Model
{
    protected $fillable = [
        'paper_submission_id',
        'version_number',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
        'uploaded_by',
        'revision_notes',
        'is_final',
    ];

    protected $hidden = ['file_path'];

    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'file_size' => 'integer',
            'is_final' => 'boolean',
        ];
    }

    public function paperSubmission(): BelongsTo
    {
        return $this->belongsTo(PaperSubmission::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id_anggota');
    }
}
