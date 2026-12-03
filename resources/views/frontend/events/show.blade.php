@extends('layouts.frontend')

@section('title', $event->title . ' - I4 Indonesia Event')
@section('meta_description', Str::limit(strip_tags($event->description ?: 'Informasi ' . $event->category_label . ' ' . $event->title . ' dari I4 Indonesia.'), 160))
@section('og_type', 'article')
@php
    $socialImgUrl = asset('images/logoi4.png');
    $ogImageType = 'image/png';
    $ogImageWidth = 1200;
    $ogImageHeight = 630;

    if (!empty($event->banner_image)) {
        $cleanImgPath = ltrim($event->banner_image, '/');
        $socialImgUrl = route('events.image', $event->id_event);

        $ext = strtolower(pathinfo($cleanImgPath, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg'], true)) {
            $ogImageType = 'image/jpeg';
        } elseif ($ext === 'png') {
            $ogImageType = 'image/png';
        } elseif ($ext === 'webp') {
            $ogImageType = 'image/webp';
        }
    }
@endphp
@section('og_image', $socialImgUrl)
@section('og_image_type', $ogImageType)
@section('og_image_width', (string) $ogImageWidth)
@section('og_image_height', (string) $ogImageHeight)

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

    .eyebrow {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--primary-red);
        margin-bottom: 12px;
        display: inline-block;
    }

    .btn-red {
        background-color: var(--primary-red);
        color: #ffffff !important;
        padding: 14px 28px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(153, 27, 27, 0.15);
        border: none;
        cursor: pointer;
        width: 100%;
    }
    .btn-red:hover {
        background-color: var(--primary-red-hover);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(153, 27, 27, 0.25);
    }

    .card-box {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        padding: 32px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
</style>
@endpush

@section('content')
<!-- Header Banner -->
<section style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); padding: 48px 0;" class="text-white">
    <div class="frontend-container">
        <div style="margin-bottom: 16px;">
            <a href="{{ route('events.index') }}" style="color: #cbd5e1; font-size: 14px; font-weight: 600; text-decoration: none;">
                &larr; Kembali ke Katalog Event
            </a>
        </div>
        <div style="max-width: 900px;">
            <span class="eyebrow" style="color: #fca5a5;">{{ $event->category_label }}</span>
            <h1 class="font-serif text-3xl md:text-5xl font-bold mb-4 text-white leading-tight">
                {{ $event->title }}
            </h1>
            <div style="display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px; color: #cbd5e1; margin-top: 16px;">
                <span>📅 {{ $event->event_date->isoFormat('D MMMM YYYY') }}</span>
                @if($event->start_time)
                <span>⏰ {{ substr($event->start_time, 0, 5) }} WIB</span>
                @endif
                <span style="text-transform: capitalize;">📍 {{ $event->location_type }}</span>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section style="padding: 56px 0; background-color: var(--bg-light);">
    <div class="frontend-container">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 36px;" class="grid-responsive">
            <!-- Main Details Column -->
            <div style="display: flex; flex-direction: column; gap: 28px;">
                @if($event->banner_image)
                <div style="border-radius: 16px; overflow: hidden; border: 1px solid var(--border-color); max-height: 420px;">
                    <img src="{{ route('events.image', $event->id_event) }}" alt="{{ $event->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                @endif

                <div class="card-box">
                    <h3 class="font-serif" style="font-size: 22px; font-weight: 700; color: var(--text-dark); margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
                        Deskripsi & Agenda Acara
                    </h3>
                    <div style="color: var(--text-muted); font-size: 15px; line-height: 1.8;">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                </div>

                @if($event->speaker_name)
                <div class="card-box">
                    <h3 class="font-serif" style="font-size: 22px; font-weight: 700; color: var(--text-dark); margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
                        Profil Pembicara / Narasumber
                    </h3>
                    <div style="display: flex; items-center; gap: 20px;">
                        <div style="width: 64px; height: 64px; border-radius: 999px; background: var(--primary-red-light); color: var(--primary-red); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 800; flex-shrink: 0;">
                            {{ substr($event->speaker_name, 0, 1) }}
                        </div>
                        <div>
                            <h4 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px;">{{ $event->speaker_name }}</h4>
                            @if($event->speaker_title)
                            <p style="font-size: 14px; font-weight: 600; color: var(--primary-red); margin-bottom: 2px;">{{ $event->speaker_title }}</p>
                            @endif
                            @if($event->speaker_institution)
                            <p style="font-size: 13px; color: var(--text-muted); margin: 0;">{{ $event->speaker_institution }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Form Sidebar Column -->
            <div>
                <div class="card-box" style="position: sticky; top: 100px;">
                    <h3 class="font-serif" style="font-size: 22px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;">
                        Form Pendaftaran
                    </h3>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 24px;">
                        Dapatkan akses acara & e-Sertifikat otomatis pasca-acara.
                    </p>

                    @if(session('success'))
                    <div style="margin-bottom: 16px; padding: 14px; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; border-radius: 8px; font-size: 14px;">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if(session('info'))
                    <div style="margin-bottom: 16px; padding: 14px; background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; border-radius: 8px; font-size: 14px;">
                        {{ session('info') }}
                    </div>
                    @endif

                    @if(session('error'))
                    <div style="margin-bottom: 16px; padding: 14px; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; border-radius: 8px; font-size: 14px;">
                        {{ session('error') }}
                    </div>
                    @endif

                    @if($isFull)
                    <div style="padding: 16px; background: #fffbe6; border: 1px solid #ffe58f; color: #d48806; border-radius: 8px; text-align: center; font-weight: 700; font-size: 14px;">
                        ⚠️ Kuota pendaftaran untuk acara ini sudah penuh.
                    </div>
                    @else
                    <form action="{{ route('events.register', $event->id_event) }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
                        @csrf
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-dark); margin-bottom: 6px;">
                                Nama Lengkap & Gelar *
                            </label>
                            <input type="text" name="name" value="{{ old('name', auth()->check() ? auth()->user()->name : '') }}" required style="width: 100%; border: 1px solid var(--border-color); padding: 10px 14px; border-radius: 8px; font-size: 14px; font-family: inherit;" placeholder="Sesuai nama di Sertifikat">
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-dark); margin-bottom: 6px;">
                                Email Aktif *
                            </label>
                            <input type="email" name="email" value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}" required style="width: 100%; border: 1px solid var(--border-color); padding: 10px 14px; border-radius: 8px; font-size: 14px; font-family: inherit;" placeholder="email@domain.com">
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-dark); margin-bottom: 6px;">
                                Institusi / Universitas
                            </label>
                            <input type="text" name="institution" value="{{ old('institution') }}" style="width: 100%; border: 1px solid var(--border-color); padding: 10px 14px; border-radius: 8px; font-size: 14px; font-family: inherit;" placeholder="Contoh: UI / ITB / Oxford">
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-dark); margin-bottom: 6px;">
                                Nomor WhatsApp
                            </label>
                            <input type="text" name="phone" value="{{ old('phone') }}" style="width: 100%; border: 1px solid var(--border-color); padding: 10px 14px; border-radius: 8px; font-size: 14px; font-family: inherit;" placeholder="0812xxxxxxxx">
                        </div>

                        <button type="submit" class="btn-red" style="margin-top: 8px;">
                            Daftar Sekarang &rarr;
                        </button>
                    </form>
                    @endif

                    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--border-color); text-align: center;">
                        <a href="{{ route('events.certificate') }}" style="font-size: 13px; font-weight: 600; color: var(--primary-red); text-decoration: none;">
                            Sudah mendaftar? Unduh e-Sertifikat &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    @media (max-width: 900px) {
        .grid-responsive {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
