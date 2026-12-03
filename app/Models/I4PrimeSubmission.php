<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class I4PrimeSubmission extends Model
{
    protected $table = 'i4prime';
    protected $primaryKey = 'id_submission';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'klaster_submit',
        'title',
        'objective',
        'methodology',
        'findings',
        'date_submit',
        'date_reviewed_1',
        'decision_1',
        'catatan_1',
        'date_reviewed_2',
        'decision_2',
        'catatan_2',
        'date_reviewed_3',
        'decision_3',
        'catatan_3',
        'collaborator_name',
        'date_decision_1',
        'date_decision_2',
        'date_decision_4',
        'decision_4',
        'catatan_4',
        'file_path',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'username', 'username');
    }

    public function scopeUnderReview($query)
    {
        return $query->where('collaborator_name', '!=', '');
    }

    public function scopeApproved($query)
    {
        return $query->where('decision_3', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('decision_3', 'rejected');
    }
}
