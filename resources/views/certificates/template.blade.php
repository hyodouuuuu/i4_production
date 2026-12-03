<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>e-Sertifikat - {{ $registration->name }}</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #ffffff;
            color: #1e293b;
        }
        .cert-container {
            width: 296mm;
            height: 178mm;
            margin: 0.5mm;
            position: relative;
            box-sizing: border-box;
            padding: 40px 60px;
            background: #ffffff;
            border: 15px solid #0f172a;
            outline: 4px solid #b91c1c;
            outline-offset: -10px;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            margin-top: -94px;
            margin-left: -250px;
            opacity: 0.04;
            width: 500px;
            z-index: 1;
        }
        .content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        .header {
            margin-bottom: 20px;
        }
        .org-name {
            font-size: 20px;
            font-weight: 800;
            color: #b91c1c;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 10px;
        }
        .org-sub {
            font-size: 13px;
            color: #64748b;
            letter-spacing: 1px;
        }
        .cert-title {
            font-size: 42px;
            font-weight: 900;
            color: #0f172a;
            margin: 25px 0 5px;
            letter-spacing: 4px;
            text-transform: uppercase;
        }
        .cert-no {
            font-size: 13px;
            color: #475569;
            font-family: monospace;
            letter-spacing: 1px;
        }
        .present-to {
            font-size: 15px;
            color: #64748b;
            margin-top: 25px;
            font-style: italic;
        }
        .participant-name {
            font-size: 36px;
            font-weight: 800;
            color: #0f172a;
            margin: 15px 0;
            border-bottom: 2px solid #b91c1c;
            display: inline-block;
            padding-bottom: 6px;
            min-width: 450px;
        }
        .role-text {
            font-size: 16px;
            color: #334155;
            margin-bottom: 20px;
        }
        .event-title {
            font-size: 22px;
            font-weight: 700;
            color: #b91c1c;
            margin: 10px 40px 15px;
            line-height: 1.4;
        }
        .event-meta {
            font-size: 14px;
            color: #64748b;
        }
        .footer-grid {
            margin-top: 55px;
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }
        .footer-col {
            width: 33.33%;
            text-align: center;
        }
        .sign-title {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-top: 50px;
            border-top: 1px solid #cbd5e1;
            padding-top: 5px;
            display: inline-block;
            width: 180px;
        }
        .sign-sub {
            font-size: 11px;
            color: #64748b;
        }
        .qr-box {
            display: inline-block;
            padding: 6px;
            border: 1px solid #e2e8f0;
            background: #fff;
            border-radius: 6px;
        }
        .verify-text {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <div class="cert-container">
        <div class="content">
            <div class="header">
                <div class="org-name">Ikatan Ilmuwan Indonesia Internasional</div>
                <div class="org-sub">International Association of Indonesian Scholars (I4)</div>
            </div>

            <div class="cert-title">SERTIFIKAT PENGHARGAAN</div>
            <div class="cert-no">No: {{ $registration->certificate_number }}</div>

            <div class="present-to">Diberikan secara terhormat kepada:</div>
            <div class="participant-name">{{ $registration->name }}</div>

            <div class="role-text">
                Atas partisipasinya sebagai <strong>{{ strtoupper($registration->role_label) }}</strong> dalam acara:
            </div>

            <div class="event-title">
                "{{ $event->title }}"
            </div>

            <div class="event-meta">
                Diselenggarakan oleh {{ $event->category_label }} pada tanggal {{ \Carbon\Carbon::parse($event->event_date)->isoFormat('D MMMM YYYY') }}.
            </div>

            <table class="footer-grid">
                <tr>
                    <td class="footer-col" style="vertical-align: bottom;">
                        <div class="sign-title">Panitia Pelaksana</div>
                        <div class="sign-sub">I4 Indonesia</div>
                    </td>
                    <td class="footer-col" style="vertical-align: middle;">
                        <div class="qr-box">
                            <img src="{{ $verificationQr }}" width="80" height="80" alt="QR Verify">
                        </div>
                        <div class="verify-text">Scan untuk verifikasi keabsahan</div>
                    </td>
                    <td class="footer-col" style="vertical-align: bottom;">
                        <div class="sign-title">Ketua Umum</div>
                        <div class="sign-sub">Ikatan Ilmuwan Indonesia Internasional</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>

