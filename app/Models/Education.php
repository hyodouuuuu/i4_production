<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'riwayat_pendidikan';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'jenjang_pendidikan',
        'nama_sekolah',
        'jurusan',
        'kota',
        'negara',
        'tahun_mulai',
        'tahun_selesai',
        'status_lulus',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_user', 'username');
    }
}
