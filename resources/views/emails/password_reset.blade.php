<!DOCTYPE html>
<html>
<head>
    <title>Password Direset</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6; color: #333;">
    <h2>Halo {{ $user->name ?? $user->username }},</h2>

    <p>Password akun I4 Indonesia Anda telah direset oleh admin.</p>

    <p>Silakan login menggunakan password baru berikut:</p>

    <p style="background:#f5f5f5;padding:12px 16px;border-radius:6px;font-size:18px;font-weight:bold;display:inline-block;">
        {{ $newPassword }}
    </p>

    <p>Untuk keamanan, segera login dan ubah password Anda.</p>

    <p>
        <a href="{{ route('login') }}" style="background-color: #4F46E5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Login ke Akun Anda</a>
    </p>

    <p>Terima kasih,<br>Tim Admin I4 Indonesia</p>
</body>
</html>