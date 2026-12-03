<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Anggota {{ $member->nomeranggota }}</title>
    <style>
        @page { margin: 0; size: 240mm 151.4mm; }
        html, body { margin: 0; padding: 0; width: 240mm; height: 151.4mm; font-family: Arial, sans-serif; }
    </style>
</head>
<body>
    <div class="i4-card-pdf" style="width: 240mm; height: 151.4mm;">
        @include('member.partials.member-card', [
            'isPdf' => true,
            'photoSource' => $photoSource,
            'logoSource' => $logoSource,
            'cardBackground' => $cardBackground,
            'qrCodeUrl' => $qrCodeUrl,
        ])
    </div>
</body>
</html>
