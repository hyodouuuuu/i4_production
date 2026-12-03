<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Baru Anggota</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
    <h2>Halo {{ $targetName }},</h2>
    <p>Anda menerima pesan baru dari anggota melalui fitur Hubungi Anggota I4 Indonesia.</p>

    <p><strong>Nama Pengirim:</strong> {{ $fromName }}</p>
    <p><strong>Email Pengirim:</strong> {{ $fromEmail }}</p>

    <div style="margin: 20px 0; padding: 16px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px;">
        {!! nl2br(e($messageContent)) !!}
    </div>

    <p>Anda dapat membalas langsung email ini untuk merespons pengirim.</p>
    <p>Salam,<br>I4 Indonesia</p>
</body>
</html>