@extends('layouts.frontend')

@section('title', 'Verifikasi e-Sertifikat Resmi - I4 Indonesia')
@section('meta_description', 'Halaman publik verifikasi keabsahan e-Sertifikat resmi Ikatan Ilmuwan Indonesia Internasional (I4).')

@push('styles')
<!-- Google Fonts: Inter & Playfair Display -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-red: #991b1b;
        --primary-red-hover: #7f1d1d;
        --primary-red-light: #fef2f2;
        --bg-light: #fafafa;
        --bg-card: #f8fafc;
        --text-dark: #0f172a;
        --text-muted: #475569;
        --border-color: #e2e8f0;
        --font-serif: 'Playfair Display', Georgia, serif;
        --font-sans: 'Inter', -apple-system, sans-serif;
    }

    body {
        font-family: var(--font-sans);
        color: var(--text-dark);
    }

    .font-serif {
        font-family: var(--font-serif);
    }

    .btn-red {
        background-color: var(--primary-red);
        color: #ffffff !important;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(153, 27, 27, 0.15);
    }
    .btn-red:hover {
        background-color: var(--primary-red-hover);
        transform: translateY(-2px);
    }
</style>
@endpush

@section('content')
<section style="padding: 60px 0; background-color: var(--bg-light); min-height: 600px; display: flex; align-items: center;">
    <div class="frontend-container max-w-2xl mx-auto" style="width: 100%;">
        <div style="background: #ffffff; border-radius: 20px; border: 1px solid var(--border-color); padding: 40px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <div style="width: 64px; height: 64px; background: #dcfce7; color: #166534; border-radius: 999px; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; margin: 0 auto 16px;">
                ✓
            </div>
            
            <span style="display: inline-block; padding: 4px 14px; background: #dcfce7; color: #166534; font-size: 12px; font-weight: 700; border-radius: 999px; margin-bottom: 12px; letter-spacing: 0.05em; text-transform: uppercase;">
                E-SERTIFIKAT TERVERIFIKASI ASLI
            </span>

            <h1 class="font-serif" style="font-size: 24px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px;">
                Ikatan Ilmuwan Indonesia Internasional
            </h1>
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 24px;">
                International Association of Indonesian Scholars (I4)
            </p>

            <div style="padding: 24px; background: var(--bg-card); border-radius: 12px; border: 1px solid var(--border-color); text-align: left; display: flex; flex-direction: column; gap: 14px; margin-bottom: 28px;">
                <div>
                    <span style="font-size: 11px; color: #94a3b8; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 2px;">Nomor Sertifikat</span>
                    <span style="font-family: monospace; font-size: 14px; font-weight: 700; color: var(--primary-red);">{{ $registration->certificate_number }}</span>
                </div>

                <div>
                    <span style="font-size: 11px; color: #94a3b8; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 2px;">Nama Peserta</span>
                    <span style="font-size: 18px; font-weight: 700; color: var(--text-dark);">{{ $registration->name }}</span>
                </div>

                <div>
                    <span style="font-size: 11px; color: #94a3b8; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 2px;">Peran / Status</span>
                    <span style="font-size: 14px; font-weight: 700; color: var(--text-dark); text-transform: capitalize;">{{ $registration->role_label }} (Hadir)</span>
                </div>

                <div>
                    <span style="font-size: 11px; color: #94a3b8; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 2px;">Judul Acara</span>
                    <span class="font-serif" style="font-size: 16px; font-weight: 700; color: var(--text-dark);">{{ $registration->event->title }}</span>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding-top: 10px; border-top: 1px solid var(--border-color); font-size: 13px; color: var(--text-muted);">
                    <div><strong>Kategori:</strong> {{ $registration->event->category_label }}</div>
                    <div><strong>Tanggal:</strong> {{ $registration->event->event_date->isoFormat('D MMMM YYYY') }}</div>
                </div>
            </div>

            <a href="{{ route('events.certificate.download', $registration->registration_code) }}" class="btn-red" style="border-radius: 999px;">
                Unduh Salinan PDF Sertifikat Ini
            </a>
        </div>
    </div>
</section>
@endsection
