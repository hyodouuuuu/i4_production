@extends('layouts.frontend')

@section('title', 'Event & Webinar Keilmuan - Ikatan Ilmuwan Indonesia Internasional (I4)')
@section('meta_description', 'Ikuti rangkaian acara ilmiah, webinar I-4 Talks, Simposium Internasional, dan Visiting Scholar Program dari I4 Indonesia.')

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
        background-color: #ffffff;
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
    }
    .btn-red:hover {
        background-color: var(--primary-red-hover);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(153, 27, 27, 0.25);
    }

    .btn-outline {
        border: 1px solid var(--primary-red);
        color: var(--primary-red) !important;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        transition: all 0.25s ease;
    }
    .btn-outline:hover {
        background-color: var(--primary-red-light);
        color: var(--primary-red-hover) !important;
        transform: translateY(-2px);
    }

    .event-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .event-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border-color: #cbd5e1;
    }

    .filter-tab {
        padding: 10px 20px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .filter-tab.active {
        background-color: var(--primary-red);
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(153, 27, 27, 0.2);
    }
    .filter-tab.inactive {
        background-color: #ffffff;
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }
    .filter-tab.inactive:hover {
        background-color: var(--primary-red-light);
        color: var(--primary-red);
    }
</style>
@endpush

@section('content')
<!-- Hero Header Section -->
<section style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); padding: 60px 0;" class="text-white">
    <div class="frontend-container text-center max-w-4xl">
        <span class="eyebrow" style="color: #fca5a5;">Program & Kegiatan Akademik</span>
        <h1 class="font-serif text-3xl md:text-5xl font-bold mb-4 text-white leading-tight">
            Event & Webinar Keilmuan I4
        </h1>
        <p style="color: #cbd5e1; font-size: 16px; line-height: 1.7;" class="max-w-2xl mx-auto mb-8">
            Wadah kolaborasi riset, simposium internasional, I-4 Talks, dan visiting scholar program bersama para ilmuwan & peneliti Indonesia di seluruh dunia.
        </p>

        <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
            <a href="{{ route('events.certificate') }}" class="btn-red" style="border-radius: 999px;">
                <svg style="width: 18px; height: 18px; margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Cari & Unduh e-Sertifikat
            </a>
        </div>
    </div>
</section>

<!-- Content Section -->
<section style="padding: 60px 0; background-color: var(--bg-light);">
    <div class="frontend-container">
        <!-- Filter Category Tabs -->
        <div style="display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-bottom: 40px;">
            <a href="{{ route('events.index') }}" class="filter-tab {{ !request('category') ? 'active' : 'inactive' }}">
                Semua Acara
            </a>
            <a href="{{ route('events.index', ['category' => 'i4_talks']) }}" class="filter-tab {{ request('category') == 'i4_talks' ? 'active' : 'inactive' }}">
                I-4 Talks
            </a>
            <a href="{{ route('events.index', ['category' => 'symposium']) }}" class="filter-tab {{ request('category') == 'symposium' ? 'active' : 'inactive' }}">
                Simposium Internasional
            </a>
            <a href="{{ route('events.index', ['category' => 'visiting_scholar']) }}" class="filter-tab {{ request('category') == 'visiting_scholar' ? 'active' : 'inactive' }}">
                Visiting Scholar Program
            </a>
        </div>

        <!-- Event Cards Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px;">
            @forelse($events as $event)
            <div class="event-card">
                <div style="position: relative; height: 200px; background-color: #cbd5e1; overflow: hidden;">
                    @if($event->banner_image)
                    <img src="{{ route('events.image', $event->id_event) }}" alt="{{ $event->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #991b1b, #0f172a); display: flex; align-items: center; justify-content: center; color: white; padding: 20px; text-align: center;">
                        <span class="font-serif" style="font-size: 20px; font-weight: 700;">{{ $event->category_label }}</span>
                    </div>
                    @endif
                    <span style="position: absolute; top: 12px; left: 12px; background: var(--primary-red); color: white; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                        {{ $event->category_label }}
                    </span>
                </div>

                <div style="padding: 24px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="font-size: 12px; font-weight: 700; color: var(--primary-red); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.05em;">
                            📅 {{ $event->event_date->isoFormat('D MMMM YYYY') }}
                            @if($event->start_time)
                            • {{ substr($event->start_time, 0, 5) }} WIB
                            @endif
                        </div>
                        <h3 class="font-serif" style="font-size: 19px; font-weight: 700; margin-bottom: 12px; line-height: 1.4; color: var(--text-dark);">
                            <a href="{{ route('events.show', $event->slug) }}" style="text-decoration: none; color: inherit;" class="hover-red">
                                {{ $event->title }}
                            </a>
                        </h3>
                        @if($event->speaker_name)
                        <div style="font-size: 13px; color: var(--text-muted); background: var(--bg-card); padding: 10px 14px; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 16px;">
                            <strong style="color: var(--text-dark);">Narasumber:</strong> {{ $event->speaker_name }}
                            @if($event->speaker_institution)
                            <div style="font-size: 12px; color: #64748b; margin-top: 2px;">{{ $event->speaker_institution }}</div>
                            @endif
                        </div>
                        @endif
                    </div>

                    <div style="padding-top: 16px; border-top: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: capitalize;">
                            📍 {{ $event->location_type }}
                        </span>
                        <a href="{{ route('events.show', $event->slug) }}" class="btn-red" style="padding: 8px 16px; font-size: 13px; border-radius: 6px;">
                            Detail & Daftar &rarr;
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: white; border-radius: 16px; border: 1px solid var(--border-color);">
                <div style="font-size: 48px; margin-bottom: 12px;">📅</div>
                <h3 class="font-serif" style="font-size: 22px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">Belum Ada Event Aktif</h3>
                <p style="color: var(--text-muted); font-size: 15px; margin: 0;">Saat ini belum ada acara yang dibuka untuk pendaftaran dalam kategori ini.</p>
            </div>
            @endforelse
        </div>

        <div style="margin-top: 40px; text-align: center;">
            {{ $events->links() }}
        </div>
    </div>
</section>
@endsection
