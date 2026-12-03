<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratDokumen extends Model
{
    use HasFactory;

    protected $table = 'surat_dokumen';

    protected $fillable = [
        'kode_verifikasi',
        'nomor_surat',
        'perihal',
        'tujuan',
        'email_tujuan',
        'tanggal_surat',
        'penandatangan',
        'jabatan_penandatangan',
        'keterangan',
        'posisi_qr',
        'halaman_qr',
        'margin_x',
        'margin_y',
        'qr_size',
        'file_asli',
        'file_signed',
        'created_by',
        'sent_at',
        'last_send_status',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'sent_at' => 'datetime',
        'halaman_qr' => 'integer',
        'margin_x' => 'integer',
        'margin_y' => 'integer',
        'qr_size' => 'integer',
    ];

    /**
     * Mengambil daftar email penerima sebagai array bersih.
     *
     * @return array<int, string>
     */
    public function getRecipientEmailsAttribute(): array
    {
        if (empty($this->email_tujuan)) {
            return [];
        }

        // Pisahkan berdasarkan koma, titik koma, atau baris baru
        $emails = preg_split('/[\r\n,;]+/', (string) $this->email_tujuan);
        $clean = [];

        foreach ($emails as $email) {
            $trimmed = trim($email);
            if (!empty($trimmed) && filter_var($trimmed, FILTER_VALIDATE_EMAIL)) {
                $clean[] = strtolower($trimmed);
            }
        }

        return array_values(array_unique($clean));
    }

    public function getVerificationUrlAttribute(): string
    {
        return url('/verify-letter/' . $this->kode_verifikasi);
    }
}
