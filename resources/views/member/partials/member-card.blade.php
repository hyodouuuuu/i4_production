@php
    $isPdf = $isPdf ?? false;
    $cardBackground = $cardBackground ?? asset('images/card/card_background.png');
    $logoSource = $logoSource ?? asset('images/logoi4.png');
    $photoSource = $photoSource ?? null;
    $qrCodeUrl = $qrCodeUrl ?? null;
    $memberName = trim(($member->gelar_depan ? $member->gelar_depan . ' ' : '') . ($member->nama_depan ?? '') . ($member->gelar_belakang ? ', ' . $member->gelar_belakang : ''));
    $memberName = $memberName !== '' ? $memberName : 'Anggota I4 Indonesia';
    $validUntil = $member->repro_waktuperpanjang
        ? \Carbon\Carbon::parse($member->repro_waktuperpanjang)->format('d M Y')
        : '-';
@endphp

<style>
    .i4-member-card { position: relative; width: 100%; max-width: 860px; aspect-ratio: 85.6 / 54; overflow: hidden; border-radius: 18px; color: #fff; background: #72051b; box-shadow: 0 24px 55px rgba(36, 5, 15, 0.28); }
    .i4-card-background { position: absolute; top: 0; left: 0; z-index: 0; width: 100%; height: 100%; }
    .i4-card-inner { position: relative; z-index: 1; display: grid; grid-template-columns: 24% 1fr 22%; height: 100%; padding: 5.5% 5.5% 5.2%; }
    .i4-card-brand, .i4-card-side { display: flex; flex-direction: column; min-width: 0; }
    .i4-card-brand { align-items: flex-start; }
    .i4-card-logo { width: 42%; max-width: 94px; max-height: 58px; object-fit: contain; object-position: left center; margin-bottom: 11%; filter: brightness(0) invert(1); }
    .i4-card-photo { position: relative; top: 24%; width: 76%; max-width: 200px; height: auto; aspect-ratio: 0.78; object-fit: cover; border: 3px solid rgba(255, 255, 255, 0.92); border-radius: 9px; background: rgba(255, 255, 255, 0.16); }
    .i4-card-initial { display: flex; align-items: center; justify-content: center; color: #fff; font-size: 40px; font-weight: 700; }
    .i4-card-brand-copy { margin-top: auto; font-size: 10px; line-height: 1.35; letter-spacing: 0.05em; text-transform: uppercase; color: rgba(255, 255, 255, 0.78); }
    .i4-card-brand-copy strong { display: block; margin-bottom: 3px; color: #fff; font-size: 1.15em; letter-spacing: 0.18em; }
    .i4-card-details { display: flex; flex-direction: column; justify-content: center; min-width: 0; padding: 0 9%; }
    .i4-card-kicker { margin: 0 0 4%; color: rgba(255, 255, 255, 0.72); font-size: 10px; font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; }
    .i4-card-name { margin: 0 0 6%; color: #fff; font-size: 26px; line-height: 1.08; font-weight: 700; overflow-wrap: anywhere; }
    .i4-card-member-number { margin: 0 0 8%; color: #fff; font-family: 'Courier New', monospace; font-size: 13px; font-weight: 700; letter-spacing: 0.11em; }
    .i4-card-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8% 9%; }
    .i4-card-field-label { display: block; margin-bottom: 4px; color: rgba(255, 255, 255, 0.6); font-size: 8px; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; }
    .i4-card-field-value { display: block; color: #fff; font-size: 11px; font-weight: 600; line-height: 1.25; overflow-wrap: anywhere; }
    .i4-card-side { align-items: flex-end; justify-content: space-between; }
    .i4-card-status { padding: 7px 11px; border: 1px solid rgba(255, 255, 255, 0.55); border-radius: 999px; background: rgba(255, 255, 255, 0.14); color: #fff; font-size: 9px; font-weight: 800; letter-spacing: 0.12em; white-space: nowrap; }
    .i4-card-qr-wrap { text-align: center; }
    .i4-card-qr { display: flex; align-items: center; justify-content: center; width: 90px; height: 90px; padding: 6px; border-radius: 7px; background: #fff; }
    .i4-card-qr img { display: block; width: 100%; height: 100%; }
    .i4-card-qr-label { margin-top: 6px; color: rgba(255, 255, 255, 0.8); font-size: 8px; letter-spacing: 0.12em; text-transform: uppercase; }
    @media (max-width: 640px) {
        .i4-card-name { font-size: 14px; }
        .i4-card-kicker, .i4-card-field-label, .i4-card-qr-label { font-size: 6px; }
        .i4-card-field-value { font-size: 8px; }
        .i4-card-member-number { font-size: 9px; }
        .i4-card-qr { width: 54px; height: 54px; padding: 3px; }
        .i4-card-status { padding: 4px 6px; font-size: 6px; }
        .i4-card-brand-copy { font-size: 6px; }
    }
    .i4-card-pdf .i4-pdf-card { position: relative; width: 240mm; height: 151.4mm; overflow: hidden; border-radius: 5mm; color: #fff; background: #72051b; font-family: Arial, sans-serif; }
    .i4-card-pdf .i4-pdf-background { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
    .i4-card-pdf .i4-pdf-brand { position: absolute; top: 13.17mm; left: 13.2mm; width: 51.26mm; height: 125.7mm; }
    .i4-card-pdf .i4-pdf-logo { position: absolute; top: 0; left: 0; width: 42%; max-width: 94px; max-height: 58px; object-fit: contain; object-position: left center; filter: brightness(0) invert(1); }
    .i4-card-pdf .i4-pdf-photo { position: absolute; top: 43.9mm; left: 0; width: 38mm; height: 48.5mm; box-sizing: border-box; border: 3px solid rgba(255, 255, 255, 0.92); border-radius: 9px; object-fit: cover; background: rgba(255, 255, 255, 0.16); }
    .i4-card-pdf .i4-pdf-initial { display: block; box-sizing: border-box; padding-top: 15mm; text-align: center; line-height: 1; color: #fff; font-size: 40px; font-weight: 700; }
    .i4-card-pdf .i4-pdf-brand-copy { position: absolute; bottom: 0; left: 0; color: rgba(255, 255, 255, 0.78); font-size: 10px; line-height: 1.35; letter-spacing: 0.05em; text-transform: uppercase; }
    .i4-card-pdf .i4-pdf-brand-copy strong { display: block; margin-bottom: 3px; color: #fff; font-size: 1.15em; letter-spacing: 0.18em; }
    .i4-card-pdf .i4-pdf-details { position: absolute; top: 0; left: 64.46mm; width: 115.34mm; height: 151.4mm; box-sizing: border-box; padding: 0 21.6mm; }
    .i4-card-pdf .i4-pdf-details > table { width: 100%; height: 151.4mm; border-collapse: collapse; }
    .i4-card-pdf .i4-pdf-details td { vertical-align: middle; }
    .i4-card-pdf .i4-pdf-kicker { margin: 0 0 2.6mm; color: rgba(255, 255, 255, 0.72); font-size: 10px; font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; }
    .i4-card-pdf .i4-pdf-name { margin: 0 0 4mm; color: #fff; font-size: 26px; line-height: 1.08; font-weight: 700; overflow-wrap: anywhere; }
    .i4-card-pdf .i4-pdf-number { margin: 0 0 5.5mm; color: #fff; font-family: 'Courier New', monospace; font-size: 13px; font-weight: 700; letter-spacing: 0.11em; }
    .i4-card-pdf .i4-pdf-fields { width: 100%; border-collapse: collapse; }
    .i4-card-pdf .i4-pdf-fields td { width: 50%; vertical-align: top; }
    .i4-card-pdf .i4-pdf-fields td + td { padding-left: 6.5mm; }
    .i4-card-pdf .i4-pdf-fields .i4-pdf-institution { padding-top: 5.5mm; }
    .i4-card-pdf .i4-pdf-label { display: block; margin-bottom: 4px; color: rgba(255, 255, 255, 0.6); font-size: 8px; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; }
    .i4-card-pdf .i4-pdf-value { display: block; color: #fff; font-size: 11px; font-weight: 600; line-height: 1.25; overflow-wrap: anywhere; }
    .i4-card-pdf .i4-pdf-side { position: absolute; top: 13.17mm; right: 13.2mm; width: 47mm; height: 125.7mm; }
    .i4-card-pdf .i4-pdf-status { position: absolute; top: 0; right: 0; padding: 7px 11px; border: 1px solid rgba(255, 255, 255, 0.55); border-radius: 999px; background: rgba(255, 255, 255, 0.14); color: #fff; font-size: 9px; font-weight: 800; letter-spacing: 0.12em; white-space: nowrap; }
    .i4-card-pdf .i4-pdf-qr-wrap { position: absolute; right: 0; bottom: 0; width: 27mm; text-align: center; }
    .i4-card-pdf .i4-pdf-qr { width: 27mm; height: 27mm; padding: 1.6mm; border-radius: 7px; background: #fff; }
    .i4-card-pdf .i4-pdf-qr img { display: block; width: 100%; height: 100%; }
    .i4-card-pdf .i4-pdf-qr-label { margin-top: 6px; color: rgba(255, 255, 255, 0.8); font-size: 8px; letter-spacing: 0.12em; text-transform: uppercase; }
</style>

@if($isPdf)
    <div class="i4-pdf-card">
        <img src="{{ $cardBackground }}" alt="" class="i4-pdf-background">
        <div class="i4-pdf-brand">
            <img src="{{ $logoSource }}" alt="Logo I4 Indonesia" class="i4-pdf-logo">
            @if($photoSource)
                <img src="{{ $photoSource }}" alt="Foto {{ $memberName }}" class="i4-pdf-photo">
            @else
                <div class="i4-pdf-photo i4-pdf-initial">{{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}</div>
            @endif
            <div class="i4-pdf-brand-copy"><strong>I4 Indonesia</strong>Indonesian Scientists Association</div>
        </div>

        <div class="i4-pdf-details">
            <table style="height: 151.4mm;">
                <tr style="height: 151.4mm;">
                    <td style="height: 151.4mm; vertical-align: middle;">
                        <p class="i4-pdf-kicker">Digital member identity</p>
                        <h1 class="i4-pdf-name">{{ $memberName }}</h1>
                        <p class="i4-pdf-number">{{ $member->nomeranggota }}</p>
                        <table class="i4-pdf-fields">
                            <tr>
                                <td><span class="i4-pdf-label">Kawasan</span><span class="i4-pdf-value">{{ $member->kawasan ?? '-' }}</span></td>
                                <td><span class="i4-pdf-label">Berlaku hingga</span><span class="i4-pdf-value">{{ $validUntil }}</span></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="i4-pdf-institution"><span class="i4-pdf-label">Institusi</span><span class="i4-pdf-value">{{ $member->institusi ?? '-' }}</span></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <div class="i4-pdf-side">
            <div class="i4-pdf-status">REPRO AKTIF</div>
            <div class="i4-pdf-qr-wrap">
                <div class="i4-pdf-qr">
                    @if($qrCodeUrl)<img src="{{ $qrCodeUrl }}" alt="QR Code verifikasi">@endif
                </div>
                <div class="i4-pdf-qr-label">Scan untuk verifikasi</div>
            </div>
        </div>
    </div>
@else
    <div class="i4-member-card" id="memberCard">
        <img src="{{ $cardBackground }}" alt="" class="i4-card-background" aria-hidden="true">
        <div class="i4-card-inner">
            <div class="i4-card-brand">
                <img src="{{ $logoSource }}" alt="Logo I4 Indonesia" class="i4-card-logo">
                @if($photoSource)
                    <img src="{{ $photoSource }}" alt="Foto {{ $memberName }}" class="i4-card-photo">
                @else
                    <div class="i4-card-photo i4-card-initial">{{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}</div>
                @endif
                <div class="i4-card-brand-copy"><strong>I4 Indonesia</strong>Indonesian Scientists Association</div>
            </div>

            <div class="i4-card-details">
                <p class="i4-card-kicker">Digital member identity</p>
                <h1 class="i4-card-name">{{ $memberName }}</h1>
                <p class="i4-card-member-number">{{ $member->nomeranggota }}</p>
                <div class="i4-card-fields">
                    <div><span class="i4-card-field-label">Kawasan</span><span class="i4-card-field-value">{{ $member->kawasan ?? '-' }}</span></div>
                    <div><span class="i4-card-field-label">Berlaku hingga</span><span class="i4-card-field-value">{{ $validUntil }}</span></div>
                    <div style="grid-column: 1 / -1"><span class="i4-card-field-label">Institusi</span><span class="i4-card-field-value">{{ $member->institusi ?? '-' }}</span></div>
                </div>
            </div>

            <div class="i4-card-side">
                <div class="i4-card-status">REPRO AKTIF</div>
                <div class="i4-card-qr-wrap">
                    <div class="i4-card-qr" id="qrcode">
                        @if($qrCodeUrl)<img src="{{ $qrCodeUrl }}" alt="QR Code verifikasi">@endif
                    </div>
                    <div class="i4-card-qr-label">Scan untuk verifikasi</div>
                </div>
            </div>
        </div>
    </div>
@endif
