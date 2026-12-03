<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Research extends Model
{
    protected $table = 'riwayat_penelitian';
    protected $primaryKey = 'id_penelitian';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'judul_jurnal',
        'tahun_terbit',
        'penerbit',
        'link_jurnal',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_user', 'username');
    }
}
