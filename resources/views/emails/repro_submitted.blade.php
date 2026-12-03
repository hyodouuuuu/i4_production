<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pendaftaran Reward Program</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #dc2626, #991b1b); color: white; padding: 24px; border-radius: 12px 12px 0 0; text-align: center; }
        .header h1 { margin: 0; font-size: 22px; }
        .content { background: #fff; padding: 24px; border: 1px solid #e5e7eb; border-top: none; }
        .highlight { background: #fef3c7; border: 1px solid #fcd34d; border-radius: 8px; padding: 16px; margin: 16px 0; }
        .info-box { background: #f3f4f6; border-radius: 8px; padding: 16px; margin: 16px 0; }
        .info-box table { width: 100%; border-collapse: collapse; }
        .info-box td { padding: 6px 0; }
        .info-box td:first-child { font-weight: bold; width: 40%; color: #4b5563; }
        .info-box td:last-child { color: #111827; }
        .note { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 16px; margin: 16px 0; }
        .note p { margin: 0; color: #1e40af; font-size: 14px; }
        .footer { background: #f9fafb; padding: 16px 24px; border: 1px solid #e5e7eb; border-top: none; border-radius: 0 0 12px 12px; font-size: 12px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Selamat, Pendaftaran Berhasil!</h1>
    </div>

    <div class="content">
        <p>Halo <strong>{{ $member->nama_depan }}</strong>,</p>

        <div class="highlight">
            <p style="margin: 0 0 8px 0; font-size: 16px;"><strong>Terima kasih telah mendaftar Reward Program I4 Indonesia!</strong></p>
            <p style="margin: 0; color: #92400e;">Pembayaran Anda telah kami terima dan sedang dalam proses verifikasi.</p>
        </div>

        <div class="info-box">
            <table>
                <tr>
                    <td>Nama</td>
                    <td>{{ trim(($member->gelar_depan ? $member->gelar_depan . ' ' : '') . $member->nama_depan . ($member->gelar_belakang ? ', ' . $member->gelar_belakang : '')) }}</td>
                </tr>
                <tr>
                    <td>No. Anggota</td>
                    <td>{{ $member->nomeranggota }}</td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>{{ $member->metodebayar }}</td>
                </tr>
                <tr>
                    <td>Tanggal Pembayaran</td>
                    <td>{{ $member->tanggalbayar ? \Carbon\Carbon::parse($member->tanggalbayar)->format('d M Y') : '-' }}</td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>{{ $member->reward_program_keterangan ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="note">
            <p>⏳ <strong>Informasi Penting:</strong></p>
            <p style="margin-top: 8px;">Pendaftaran Anda saat ini sedang <strong>menunggu konfirmasi dari Bendahara</strong>. Mohon tunggu dalam 1-3 hari kerja. Setelah pembayaran dikonfirmasi oleh Bendahara, status REPRO Anda akan berubah menjadi <strong>aktif</strong> dan Anda bisa mengakses kartu anggota digital.</p>
        </div>

        <p>Jika ada pertanyaan, jangan ragu untuk menghubungi kami.</p>

        <p>Hormat kami,<br><strong>Tim Admin I4 Indonesia</strong></p>
    </div>

    <div class="footer">
        Email ini dikirim secara otomatis oleh sistem I4 Indonesia. Mohon jangan membalas email ini.
    </div>
</body>
</html>
