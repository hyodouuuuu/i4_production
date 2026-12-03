<!DOCTYPE html>
<html>
<head>
    <title>Selamat Datang</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6; color: #333;">
    <h2>Halo {{ $user->name }},</h2>
    
    <p>Selamat datang di Ikatan Ilmuwan Indonesia Internasional! Akun Anda telah berhasil dibuat.</p>
    
    <p>Silakan login untuk melengkapi profil Anda dan mengakses berbagai fitur keanggotaan.</p>
    
    <p>
        <a href="{{ route('login') }}" style="background-color: #4F46E5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Login ke Akun Anda</a>
    </p>
    
    <p>Terima kasih,<br>
    Tim Admin</p>
</body>
</html>
