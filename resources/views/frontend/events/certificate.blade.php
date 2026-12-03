@extends('layouts.frontend')

@section('title', 'Pencarian & Unduh e-Sertifikat - I4 Indonesia')
@section('meta_description', 'Layanan publik pencarian dan pengunduhan e-Sertifikat resmi peserta acara I4 Indonesia.')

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
        border: none;
    }
    .btn-red:hover {
        background-color: var(--primary-red-hover);
        transform: translateY(-2px);
    }

    .card-box {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
</style>
@endpush

@section('content')
<!-- Header Banner -->
<section style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); padding: 60px 0;" class="text-white">
    <div class="frontend-container text-center max-w-3xl mx-auto">
        <span class="eyebrow" style="color: #fca5a5;">Layanan e-Sertifikat Resmi</span>
        <h1 class="font-serif text-3xl md:text-5xl font-bold mb-4 text-white">
            Unduh e-Sertifikat Acara I4
        </h1>
        <p style="color: #cbd5e1; font-size: 15px; line-height: 1.7;" class="mb-8 max-w-2xl mx-auto">
            Masukkan <strong>Kode Registrasi</strong> (contoh: <code>REG-I4-XXXXXX</code>) atau <strong>Email</strong> yang Anda gunakan saat mendaftar acara.
        </p>

        <form action="{{ route('events.certificate.find') }}" method="POST" style="display: flex; gap: 10px; max-width: 540px; margin: 0 auto;" class="flex-responsive">
            @csrf
            <input type="text" name="search" value="{{ $search ?? '' }}" required style="flex: 1; padding: 14px 20px; border-radius: 999px; border: none; font-size: 14px; outline: none;" placeholder="Kode Registrasi / Email / No. Sertifikat">
            <button type="submit" class="btn-red" style="border-radius: 999px; whitespace-nowrap;">
                Cari Sertifikat
            </button>
        </form>
    </div>
</section>

<!-- Content Results Section -->
<section style="padding: 60px 0; background-color: var(--bg-light); min-height: 450px;">
    <div class="frontend-container max-w-4xl">
        @if(session('error'))
        <div style="margin-bottom: 24px; padding: 16px; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; border-radius: 12px; font-size: 14px;">
            {{ session('error') }}
        </div>
        @endif

        @if(isset($registrations))
            @if($registrations->count() > 0)
            <div class="card-box" style="overflow: hidden;">
                <div style="padding: 16px 24px; background: #f1f5f9; border-bottom: 1px solid var(--border-color); font-weight: 700; color: var(--text-dark); font-size: 14px;">
                    Hasil Pencarian Sertifikat ({{ $registrations->count() }})
                </div>
                <div style="display: flex; flex-direction: column;">
                    @foreach($registrations as $reg)
                    <div style="padding: 24px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; gap: 16px;" class="flex-responsive">
                        <div>
                            <span style="display: inline-block; padding: 3px 10px; font-size: 11px; font-weight: 700; color: var(--primary-red); background: var(--primary-red-light); border-radius: 999px; margin-bottom: 8px;">
                                {{ $reg->event->category_label }}
                            </span>
                            <h3 class="font-serif" style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;">{{ $reg->event->title }}</h3>
                            <div style="font-size: 13px; color: var(--text-muted); display: flex; flex-direction: column; gap: 4px;">
                                <div><strong>Nama Peserta:</strong> {{ $reg->name }}</div>
                                <div><strong>Kode Registrasi:</strong> <code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px;">{{ $reg->registration_code }}</code></div>
                                <div><strong>Tanggal Acara:</strong> {{ $reg->event->event_date->isoFormat('D MMMM YYYY') }}</div>
                            </div>
                        </div>

                        <div style="flex-shrink: 0;">
                            @if($reg->attendance_status === 'attended')
                            <a href="{{ route('events.certificate.download', $reg->registration_code) }}" class="btn-red" style="font-size: 13px; padding: 10px 18px;">
                                <svg style="width: 16px; height: 16px; margin-right: 6px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Unduh Sertifikat (PDF)
                            </a>
                            @else
                            <div style="padding: 8px 16px; background: #fffbe6; color: #d48806; border: 1px solid #ffe58f; border-radius: 8px; font-size: 13px; font-weight: 600;">
                                ⏳ Belum Dikonfirmasi Hadir
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="card-box" style="text-align: center; padding: 48px 20px;">
                <div style="font-size: 40px; margin-bottom: 12px;">🔍</div>
                <h3 class="font-serif" style="font-size: 20px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;">Sertifikat Tidak Ditemukan</h3>
                <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Tidak ada data pendaftaran yang cocok dengan "<strong>{{ $search }}</strong>". Pastikan kode pendaftaran atau email sudah sesuai.</p>
            </div>
            @endif
        @else
        <div class="card-box" style="text-align: center; padding: 48px 20px;">
            <div style="font-size: 48px; margin-bottom: 12px;">📜</div>
            <h3 class="font-serif" style="font-size: 22px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px;">Pencarian e-Sertifikat</h3>
            <p style="color: var(--text-muted); font-size: 14px; max-width: 440px; margin: 0 auto;">Gunakan form pencarian di atas untuk menemukan dan mengunduh sertifikat resmi partisipasi Anda.</p>
        </div>
        @endif
    </div>
</section>

<style>
    @media (max-width: 600px) {
        .flex-responsive {
            flex-direction: column !important;
            align-items: stretch !important;
        }
    }
</style>
@endsection
