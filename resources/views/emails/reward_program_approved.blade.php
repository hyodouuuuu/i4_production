<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reward Program Disetujui</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 640px; margin: 0 auto; padding: 24px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px;">
        <h2 style="margin-top: 0; color: #198754;">Pembayaran Reward Program Telah Disetujui Bendahara</h2>
        <p>Halo {{ $user->name ?? $user->username }},</p>
        <p>Pembayaran <strong>Reward Program / REPRO</strong> Anda telah <strong>disetujui oleh bendahara</strong>.</p>
        <table style="width: 100%; border-collapse: collapse; margin: 16px 0;">
            <tr><td style="padding: 8px 0; width: 180px;"><strong>Nama</strong></td><td style="padding: 8px 0;">{{ $member->nama_depan ?: ($user->name ?? '-') }}</td></tr>
            <tr><td style="padding: 8px 0;"><strong>Username</strong></td><td style="padding: 8px 0;">{{ $user->username }}</td></tr>
            <tr><td style="padding: 8px 0;"><strong>Tanggal Bayar</strong></td><td style="padding: 8px 0;">{{ $member->tanggalbayar ?: '-' }}</td></tr>
            <tr><td style="padding: 8px 0;"><strong>Metode Bayar</strong></td><td style="padding: 8px 0;">{{ $member->metodebayar ?: '-' }}</td></tr>
            <tr><td style="padding: 8px 0;"><strong>Status</strong></td><td style="padding: 8px 0; color: #198754;"><strong>Disetujui</strong></td></tr>
        </table>
        <p>Terima kasih telah mengikuti Reward Program I4 Indonesia.</p>
        <p style="margin-bottom: 0;">Hormat kami,<br><strong>Bendahara I4 Indonesia</strong></p>
    </div>
</body>
</html>