<!DOCTYPE html>
<html>
<head>
    <title>Aktivasi Akun</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 10px;">
        <h2 style="color: #4F46E5; margin-top: 0;">Halo {{ $user->name }},</h2>
        
        <p>Terima kasih telah mendaftar di Ikatan Ilmuwan Indonesia Internasional (I4 Indonesia)!</p>
        
        <p>Untuk mengaktifkan akun Anda, silakan klik tombol di bawah ini:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $activationUrl }}" style="background-color: #4F46E5; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;">Aktifkan Akun Saya</a>
        </div>
        
        <p style="font-size: 14px; color: #666;">Atau salin dan tempel link berikut ke browser Anda:</p>
        <p style="font-size: 12px; color: #999; word-break: break-all; background-color: #fff; padding: 10px; border-radius: 5px;">{{ $activationUrl }}</p>
        
        <p style="font-size: 14px; color: #666; margin-top: 30px;">
            <strong>Penting:</strong> Link aktivasi ini hanya berlaku untuk satu kali penggunaan. Jika Anda tidak melakukan aktivasi, akun Anda tidak dapat digunakan untuk login.
        </p>
        
        <p style="font-size: 14px; color: #666;">
            Jika Anda tidak merasa mendaftar di I4 Indonesia, Anda dapat mengabaikan email ini.
        </p>
        
        <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
        
        <p style="font-size: 12px; color: #999; margin: 0;">
            Terima kasih,<br>
            <strong>Tim Admin I4 Indonesia</strong><br>
            <a href="mailto:sdm@i4indonesia.org" style="color: #4F46E5;">sdm@i4indonesia.org</a>
        </p>
    </div>
</body>
</html>
