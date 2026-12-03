<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employment extends Model
{
    protected $table = 'riwayat_pekerjaan';
    protected $primaryKey = 'id_pekerjaan';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_perusahaan',
        'jabatan',
        'kota',
        'negara',
        'tahun_mulai',
        'tahun_selesai',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_user', 'username');
    }
}
