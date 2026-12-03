<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    use HasFactory;

    protected $table = 'keuangan';
    
    // Legacy table might not have timestamps
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'date_pembayaran',
        'metode_bayar',
        'nominal_bayar',
        'bukti_bayar',
        'keterangan',
        'status_approve',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'username');
    }
}
