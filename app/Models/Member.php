<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'data_i4';

    protected $primaryKey = 'id_data';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'nomeranggota',
        'foto',
        'foto_profil',
        'nama_depan',
        'gelar_depan',
        'gelar_belakang',
        'ttl',
        'nomor_ktp',
        'jenis_kelamin',
        'agama',
        'kawasan',
        'negara_domisili',
        'alamat_indonesia',
        'nomor_telepon',
        'pendidikan',
        'institusi',
        'jurusan',
        'asal_institusi',
        'bidang_ilmu',
        'bidang_kerja',
        'google_scholar',
        'aktivasi',
        'tgl_aktivasi',
        'reward_program',
        'reward_program_keterangan',
        'tanggalbayar',
        'metodebayar',
        'nominalbayar',
        'buktibayar',
        'repro_waktubayar',
        'repro_waktuperpanjang',
        'repro_confirmed',
        'hindex_google',
        'hindex_scopus',
        'kerjasama_mitra',
        'i4prime_collaborator',
        'status_keilmuwan',
        'diperbarui_pada',
        'status_milist',
        'status_pending',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    public function educations()
    {
        return $this->hasMany(Education::class, 'id_user', 'username');
    }

    public function employments()
    {
        return $this->hasMany(Employment::class, 'id_user', 'username');
    }

    public function organizations()
    {
        return $this->hasMany(Organization::class, 'id_user', 'username');
    }

    public function researches()
    {
        return $this->hasMany(Research::class, 'id_user', 'username');
    }

    public function isReproActive(): bool
    {
        return in_array($this->reward_program, ['yes', 'confirmed'], true)
            && $this->repro_confirmed === 'yes'
            && $this->repro_waktuperpanjang !== null
            && \Carbon\Carbon::parse($this->repro_waktuperpanjang)->gte(today());
    }
}
