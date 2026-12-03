<!DOCTYPE html>
<html>
<head>
    <title>Artikel I4 Prime Submit</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6; color: #333;">
    <h2>Halo,</h2>
    
    <p>Artikel Anda yang berjudul "<strong>{{ $submission->title }}</strong>" telah berhasil disubmit ke I4 Prime.</p>
    
    <p>Artikel akan segera masuk ke tahap review. Anda dapat memantau status review melalui dashboard member Anda.</p>
    
    <p>
        <a href="{{ route('member.i4prime.show', $submission->id_submission) }}" style="background-color: #4F46E5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Lihat Status Artikel</a>
    </p>
    
    <p>Terima kasih atas kontribusi Anda,<br>
    Tim Editorial I4 Prime</p>
</body>
</html>
