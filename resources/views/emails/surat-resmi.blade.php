<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $document->perihal }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #1e293b; margin: 0; padding: 20px; background-color: #f1f5f9; }
        .wrapper { max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
        .header { background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); color: #ffffff; padding: 28px 24px; text-align: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 800; letter-spacing: 0.5px; }
        .header p { margin: 4px 0 0; font-size: 13px; color: #c7d2fe; }
        .content { padding: 32px 28px; }
        .badge { display: inline-block; background: #ecfdf5; color: #047857; font-weight: 700; font-size: 12px; padding: 4px 12px; border-radius: 9999px; border: 1px solid #a7f3d0; margin-bottom: 16px; }
        .meta-table { width: 100%; border-collapse: collapse; margin: 20px 0; background: #f8fafc; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; }
        .meta-table td { padding: 10px 14px; font-size: 14px; border-bottom: 1px solid #e2e8f0; }
        .meta-table td.label { width: 35%; color: #64748b; font-weight: 600; }
        .meta-table td.value { width: 65%; color: #0f172a; font-weight: 600; }
        .btn-verify { display: inline-block; background: #4338ca; color: #ffffff !important; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; font-size: 14px; margin: 16px 0; }
        .alert-box { background: #eff6ff; border-left: 4px solid #3b82f6; padding: 12px 16px; margin: 20px 0; font-size: 13px; color: #1e40af; border-radius: 0 6px 6px 0; }
        .footer { background: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                <tr>
                    <td style="vertical-align: middle; text-align: center;">
                        <h1>IKATAN ILMUWAN INDONESIA INTERNASIONAL</h1>
                        <p>Penyampaian Dokumen Resmi & Terverifikasi (i4indonesia.org)</p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="content">
            <span class="badge">DOKUMEN RESMI TERTANDA QR</span>
            <p style="margin-top: 0;">Yth. Bapak/Ibu/Rekan,</p>
            <p>Bersama email ini kami sampaikan dokumen resmi dari <strong>Ikatan Ilmuwan Indonesia Internasional (I4)</strong> dengan rincian sebagai berikut:</p>

            <table class="meta-table">
                <tr>
                    <td class="label">Nomor Surat</td>
                    <td class="value">{{ $document->nomor_surat }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal Surat</td>
                    <td class="value">{{ $document->tanggal_surat->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Perihal</td>
                    <td class="value">{{ $document->perihal }}</td>
                </tr>
                @if($document->tujuan)
                <tr>
                    <td class="label">Tujuan / Penerima</td>
                    <td class="value">{{ $document->tujuan }}</td>
                </tr>
                @endif
                @if($document->penandatangan)
                <tr>
                    <td class="label">Penandatangan</td>
                    <td class="value">{{ $document->penandatangan }} {{ $document->jabatan_penandatangan ? '(' . $document->jabatan_penandatangan . ')' : '' }}</td>
                </tr>
                @endif
                <tr>
                    <td class="label">Kode Verifikasi</td>
                    <td class="value" style="font-family: monospace; color: #4338ca;">{{ $document->kode_verifikasi }}</td>
                </tr>
            </table>

            @if($document->keterangan)
            <p><strong>Catatan:</strong><br><span style="color: #475569;">{{ $document->keterangan }}</span></p>
            @endif

            <div class="alert-box">
                File PDF asli bertanda tangan digital QR Code telah dilampirkan langsung pada email ini. Dokumen tersebut dapat Anda unduh dan simpan sebagai arsip resmi.
            </div>

            <div style="text-align: center; margin: 24px 0;">
                <a href="{{ $document->verification_url }}" class="btn-verify" target="_blank">
                    Cek Keaslian di Portal i4indonesia.org
                </a>
                <p style="font-size: 11px; color: #94a3b8; margin: 6px 0 0;">
                    Atau scan QR Code yang tertera pada lembar dokumen PDF menggunakan kamera ponsel Anda.
                </p>
            </div>
        </div>

        <div class="footer">
            <p style="margin: 0;">&copy; {{ date('Y') }} Ikatan Ilmuwan Indonesia Internasional (I4).</p>
            <p style="margin: 4px 0 0;">Domain resmi: <a href="https://i4indonesia.org" style="color: #4338ca; text-decoration: none;">https://i4indonesia.org</a></p>
        </div>
    </div>
</body>
</html>
