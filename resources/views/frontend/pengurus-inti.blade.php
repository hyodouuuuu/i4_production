@extends('layouts.frontend')

@section('title', 'Pengurus Inti')

@section('content')
<style>
    .pengurus-page {
        background: #f8fafc;
        padding: 56px 0 72px;
    }
    .pengurus-container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .pengurus-hero {
        max-width: 760px;
        margin-bottom: 44px;
    }
    .pengurus-badge {
        display: inline-block;
        background: #fee2e2;
        color: #b91c1c;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .pengurus-title {
        font-size: 40px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #0f172a;
        margin: 18px 0 0 0;
    }
    .pengurus-subtitle {
        font-size: 16px;
        line-height: 1.7;
        color: #475569;
        margin: 16px 0 0 0;
    }
    .pengurus-group {
        margin-bottom: 44px;
    }
    .pengurus-group:last-child {
        margin-bottom: 0;
    }
    .pengurus-group-head {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }
    .pengurus-group-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        white-space: nowrap;
    }
    .pengurus-group-line {
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, #fca5a5, rgba(252, 165, 165, 0));
    }
    .pengurus-group-count {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        background: #eef2f7;
        padding: 5px 12px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .pengurus-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .pengurus-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    }
    .pengurus-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.07);
        border-color: #fca5a5;
    }
    .pengurus-card::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 4px;
        background: linear-gradient(180deg, #b91c1c, #ef4444);
    }
    .pengurus-photo {
        width: 64px;
        height: 64px;
        border-radius: 10px;
        object-fit: cover;
        object-position: top;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .pengurus-avatar {
        width: 64px;
        height: 64px;
        border-radius: 10px;
        background: linear-gradient(135deg, #b91c1c, #ef4444);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
        flex-shrink: 0;
    }
    .pengurus-info {
        min-width: 0;
        flex: 1;
    }
    .pengurus-nama {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        line-height: 1.4;
    }
    .pengurus-jabatan {
        font-size: 12px;
        color: #52627a;
        margin: 6px 0 0 0;
        line-height: 1.5;
        font-weight: 500;
    }
    .pengurus-order {
        align-self: flex-start;
        font-size: 11px;
        font-weight: 700;
        color: #cbd5e1;
        flex-shrink: 0;
    }
    .pengurus-empty {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 48px 20px;
        text-align: center;
        color: #64748b;
        font-size: 15px;
    }
    @media (max-width: 900px) {
        .pengurus-title {
            font-size: 34px;
        }
    }
    @media (max-width: 767px) {
        .pengurus-page {
            padding: 36px 0 48px;
        }
        .pengurus-hero {
            margin-bottom: 32px;
        }
        .pengurus-title {
            font-size: 28px;
        }
        .pengurus-subtitle {
            font-size: 15px;
        }
        .pengurus-group {
            margin-bottom: 32px;
        }
        .pengurus-group-title {
            font-size: 17px;
        }
        .pengurus-group-head {
            gap: 12px;
            margin-bottom: 16px;
        }
        .pengurus-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }
</style>

<div class="pengurus-page">
    <div class="pengurus-container">
        <div class="pengurus-hero">
            <span class="pengurus-badge">Kepengurusan 2026&ndash;2028</span>
            <h1 class="pengurus-title">Pengurus I-4</h1>
            <p class="pengurus-subtitle">Susunan pengurus aktif Ikatan Ilmuwan Indonesia Internasional berdasarkan data resmi organisasi.</p>
        </div>

        @if($penguruses->isEmpty())
            <div class="pengurus-empty">Data pengurus belum tersedia.</div>
        @else
            @php
                $sectionOrder = ['Pengurus Utama', 'Pengurus Divisi', 'Program Director', 'Pengurus Kawasan', 'Koordinator Klaster'];
            @endphp

            @foreach($sectionOrder as $section)
                @if($groupedPengurus->has($section))
                    <section class="pengurus-group">
                        <div class="pengurus-group-head">
                            <h2 class="pengurus-group-title">{{ $section }}</h2>
                            <div class="pengurus-group-line"></div>
                            <span class="pengurus-group-count">{{ $groupedPengurus[$section]->count() }} orang</span>
                        </div>

                        <div class="pengurus-grid">
                            @foreach($groupedPengurus[$section] as $pengurus)
                                @php
                                    $namaLengkap = trim(implode(' ', array_filter([$pengurus->gelar_depan, $pengurus->nama])));
                                    $namaLengkap .= $pengurus->gelar_belakang ? ', ' . $pengurus->gelar_belakang : '';
                                    $words = preg_split('/\s+/', trim($pengurus->nama));
                                    $initials = collect($words)->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
                                @endphp
                                <article class="pengurus-card">
                                    @if(!empty($pengurus->foto_profil) && file_exists(public_path($pengurus->foto_profil)))
                                        <img src="{{ asset($pengurus->foto_profil) }}" alt="{{ $namaLengkap }}" loading="lazy" class="pengurus-photo">
                                    @else
                                        <div class="pengurus-avatar">{{ $initials }}</div>
                                    @endif
                                    <div class="pengurus-info">
                                        <h3 class="pengurus-nama">{{ $namaLengkap }}</h3>
                                        <p class="pengurus-jabatan">{{ $pengurus->jabatan }}</p>
                                    </div>
                                    <span class="pengurus-order">#{{ str_pad($pengurus->urutan, 2, '0', STR_PAD_LEFT) }}</span>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        @endif
    </div>
</div>
@endsection
