<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $table = 'riwayat_organisasi';
    protected $primaryKey = 'id_organisasi';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_organisasi',
        'jabatan',
        'negara',
        'tahun_mulai',
        'tahun_selesai',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_user', 'username');
    }
}
