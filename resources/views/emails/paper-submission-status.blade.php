<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pembaruan Paper Submission</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1f2937;">
    <h2>Pembaruan Paper Submission</h2>
    <p>Status paper Anda telah berubah.</p>
    <dl>
        <dt><strong>Judul paper</strong></dt>
        <dd>{{ $paperTitle }}</dd>
        <dt><strong>Kode submission</strong></dt>
        <dd>{{ $submissionCode }}</dd>
        <dt><strong>Status terbaru</strong></dt>
        <dd>{{ $status }}</dd>
    </dl>

    @if($comments)
        <p><strong>{{ $status === 'Rejected' ? 'Alasan penolakan' : 'Komentar revisi' }}:</strong></p>
        <p style="white-space: pre-line;">{{ $comments }}</p>
    @endif

    <p><strong>Tindakan berikutnya:</strong> {{ $nextStep }}</p>

    @if($digitalLibraryUrl)
        <p><a href="{{ $digitalLibraryUrl }}">Lihat paper di Digital Library</a></p>
    @endif

    <p>Pesan ini dikirim khusus kepada pemilik submission.</p>
</body>
</html>
