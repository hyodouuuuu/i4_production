@extends('layouts.frontend')

@section('title', 'Beranda')

@push('styles')
<!-- Google Fonts: Inter & Playfair Display -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">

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
        -webkit-font-smoothing: antialiased;
    }

    .font-serif {
        font-family: var(--font-serif);
    }

    .section-padding {
        padding: 48px 0;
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

    /* Buttons Style */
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
    }
    .btn-red:hover {
        background-color: var(--primary-red-hover);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(153, 27, 27, 0.25);
    }
    .hero-btns a.btn-red:hover,
    .hero-btns a.btn-red:focus,
    .hero-btns a.btn-red:focus-visible,
    .hero-btns a.btn-red:active {
        background-color: var(--primary-red-hover) !important;
        color: #ffffff !important;
        border-color: var(--primary-red-hover);
    }

    .btn-outline {
        border: 1px solid var(--primary-red);
        color: var(--primary-red) !important;
        padding: 14px 28px;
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

    /* Hero Section */
    .hero-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 56px;
        align-items: center;
        padding: 40px 0 80px;
    }
    .hero-image-wrapper {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-color);
        background-color: #e2e8f0;
    }
    .hero-image-wrapper img {
        width: 100%;
        height: 100%;
        max-height: 420px;
        display: block;
        object-fit: cover;
    }
    .hero-title {
        font-family: var(--font-serif);
        font-size: 48px;
        line-height: 1.15;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 20px;
        letter-spacing: -0.02em;
    }
    .hero-desc {
        font-size: 16px;
        line-height: 1.7;
        color: var(--text-muted);
        margin-bottom: 32px;
    }
    .hero-btns {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    /* Purpose Section */
    .purpose-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 56px;
        align-items: start;
    }
    .purpose-title {
        font-family: var(--font-serif);
        font-size: 38px;
        line-height: 1.25;
        font-weight: 700;
        color: var(--text-dark);
    }
    .purpose-cards {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 28px;
    }
    .purpose-card {
        background-color: var(--bg-card);
        padding: 28px 20px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .purpose-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.04);
    }
    .purpose-card h4 {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--text-dark);
    }
    .purpose-card p {
        font-size: 14px;
        line-height: 1.6;
        color: var(--text-muted);
        margin: 0;
    }

    /* Vision Mission Section */
    .vm-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        align-items: center;
    }
    .vm-title {
        font-family: var(--font-serif);
        font-size: 34px;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--text-dark);
    }
    .vm-text {
        font-size: 15px;
        line-height: 1.7;
        color: var(--text-muted);
    }
    .mission-card {
        background-color: var(--bg-card);
        padding: 36px;
        border-radius: 16px;
        border: 1px solid var(--border-color);
    }
    .mission-list {
        list-style: none;
        padding: 0;
        margin: 20px 0 0;
        display: grid;
        gap: 16px;
    }
    .mission-item {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        font-size: 14px;
        line-height: 1.6;
        color: var(--text-muted);
    }
    .mission-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background-color: var(--primary-red-light);
        border: 1px solid var(--primary-red);
        color: var(--primary-red);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
        font-size: 12px;
        font-weight: bold;
    }

    /* Impact Stats Section */
    .impact-section {
        background-color: var(--bg-light);
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .stats-flex {
        display: flex;
        justify-content: space-around;
        align-items: center;
        margin-top: 40px;
        flex-wrap: wrap;
        gap: 32px;
    }
    .stat-val {
        font-family: var(--font-serif);
        font-size: 44px;
        font-weight: 700;
        color: var(--primary-red);
        margin-bottom: 4px;
    }
    .stat-lbl {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-muted);
    }

    /* Map Section */
    .map-grid {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 48px;
        align-items: center;
    }
    .map-placeholder {
        background-color: #f1f5f9;
        border-radius: 12px;
        height: 320px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        border: 1px solid var(--border-color);
    }
    .mini-stats {
        display: flex;
        gap: 32px;
        margin-top: 32px;
    }
    .mini-stat-val {
        font-family: var(--font-serif);
        font-size: 28px;
        font-weight: 700;
        color: var(--primary-red);
    }
    .mini-stat-lbl {
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* Steps Section */
    .steps-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-top: 40px;
    }
    .step-card {
        background-color: #ffffff;
        padding: 28px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }
    .step-num {
        color: var(--primary-red);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 12px;
        display: block;
        letter-spacing: 0.05em;
    }
    .step-card h4 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--text-dark);
    }
    .step-card p {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.6;
        margin: 0;
    }

    /* Leadership Section */
    .leader-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 32px;
        margin-top: 48px;
        text-align: center;
    }
    .leader-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background-color: #e2e8f0;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        border: 2px solid #ffffff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    }
    .leader-name {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--text-dark);
    }
    .leader-role {
        font-size: 13px;
        color: var(--primary-red);
        font-weight: 600;
    }

    /* News Section */
    .news-layout {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 36px;
        margin-top: 40px;
    }
    .news-featured {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
    }
    .news-featured-img {
        width: 100%;
        height: 260px;
        background-color: #cbd5e1;
        border-radius: 8px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }
    .news-tag {
        position: absolute;
        top: 16px;
        left: 16px;
        background: var(--primary-red);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .news-list-side {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .news-item-side {
        display: grid;
        grid-template-columns: 90px 1fr;
        gap: 16px;
        align-items: center;
        background: #ffffff;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        transition: border-color 0.2s ease;
    }
    .news-item-side:hover {
        border-color: #cbd5e1;
    }
    .news-item-img {
        width: 90px;
        height: 75px;
        background-color: #e2e8f0;
        border-radius: 6px;
    }
    .news-item-cat {
        font-size: 11px;
        color: var(--primary-red);
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .news-item-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
        margin: 2px 0 4px;
        line-height: 1.35;
    }
    .news-item-date {
        font-size: 12px;
        color: #94a3b8;
    }

    /* Link Style */
    .link-arrow {
        color: var(--primary-red);
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: gap 0.2s ease;
    }
    .link-arrow:hover {
        gap: 10px;
        color: var(--primary-red-hover);
    }

    /* Media Queries for Mobile Responsiveness */
    @media (max-width: 991px) {
        .section-padding {
            padding: 36px 0;
        }
        .hero-container {
            grid-template-columns: 1fr;
            gap: 32px;
            padding: 20px 0 44px;
        }
        .purpose-grid, .vm-grid, .map-grid, .news-layout {
            grid-template-columns: 1fr;
            gap: 32px;
        }
        .steps-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        .leader-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }
        .stats-flex {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px 16px;
            align-items: start;
        }
        .hero-title {
            font-size: 36px;
        }
        .purpose-title, .map-grid h2 {
            font-size: 28px;
        }
        .vm-title {
            font-size: 26px;
        }
    }

    @media (max-width: 576px) {
        .section-padding {
            padding: 26px 0;
        }
        .eyebrow {
            font-size: 11px;
            margin-bottom: 8px;
            letter-spacing: 0.08em;
            word-break: break-word;
            display: block;
        }
        .hero-title {
            font-size: 25px;
            line-height: 1.25;
            margin-bottom: 14px;
            word-break: break-word;
        }
        .hero-desc {
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 22px;
        }
        .hero-btns {
            flex-direction: column;
            width: 100%;
            gap: 10px;
        }
        .btn-red, .btn-outline {
            width: 100%;
            padding: 12px 20px;
            font-size: 14px;
            text-align: center;
            box-sizing: border-box;
        }
        .hero-image-wrapper img {
            max-height: 240px;
        }
        .purpose-title, .map-grid h2, .vm-title {
            font-size: 22px !important;
            line-height: 1.3 !important;
        }
        .purpose-cards {
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 18px;
        }
        .purpose-card {
            padding: 20px 16px;
        }
        .mission-card {
            padding: 20px 16px;
        }
        .stats-flex {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px 12px;
            align-items: start;
        }
        .stat-val {
            font-size: 28px;
            margin-bottom: 2px;
        }
        .stat-lbl {
            font-size: 10px;
            letter-spacing: 0.05em;
        }
        .map-placeholder {
            height: 220px;
        }
        .mini-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            text-align: center;
            margin-top: 20px;
        }
        .mini-stat-val {
            font-size: 20px;
        }
        .mini-stat-lbl {
            font-size: 11px;
        }
        .steps-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .leader-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        .news-featured {
            padding: 16px;
        }
        .news-featured-img {
            height: 180px;
            margin-bottom: 14px;
        }
        .news-item-side {
            grid-template-columns: 75px 1fr;
            gap: 12px;
            padding: 10px;
        }
        .news-item-img {
            width: 75px;
            height: 60px;
        }
        .news-item-title {
            font-size: 13px;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="section-padding" style="padding-top: 30px;">
    <div class="frontend-container hero-container">
        <div class="hero-image-wrapper">
            <img src="{{ asset('images/hero-conference.jpg') }}" alt="Konferensi I4" onerror="this.src='https://via.placeholder.com/600x400/e2e8f0/475569?text=Dokumentasi+Konferensi+I4'">
        </div>
        <div>
            <span class="eyebrow">Ikatan Ilmuwan Indonesia Internasional</span>
            <h1 class="hero-title">Menghubungkan Ilmuwan Indonesia di Seluruh Dunia</h1>
            <p class="hero-desc">Jaringan global yang didedikasikan untuk memajukan penelitian ilmiah, memfasilitasi kolaborasi internasional, dan berkontribusi pada pengembangan teknologi serta akademis Indonesia.</p>
            <div class="hero-btns">
                @auth
                    <a href="{{ route('member.dashboard') }}" class="btn-red">Ke Dashboard Saya</a>
                @else
                    <a href="{{ route('register') }}" class="btn-red">Daftar Anggota</a>
                    <a href="{{ route('login') }}" class="btn-outline">Sudah punya akun? Masuk</a>
                @endauth
            </div>
        </div>
    </div>
</section>

<!-- Purpose Section -->
<section id="about" class="section-padding" style="background-color: var(--bg-light);">
    <div class="frontend-container purpose-grid">
        <div>
            <span class="eyebrow">Tujuan Kami</span>
            <h2 class="purpose-title">Menjembatani Kepakaran Global dan Pembangunan Nasional</h2>
        </div>
        <div>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.7; margin-bottom: 24px;">
                I4 Indonesia hadir sebagai wadah utama bagi para akademisi, peneliti, dan profesional Indonesia yang tersebar di berbagai belahan dunia. Kami percaya bahwa jarak fisik tidak menjadi penghalang untuk memberikan kontribusi intelektual bagi bangsa.
            </p>
            <div class="purpose-cards">
                <div class="purpose-card">
                    <h4>Pertukaran Pengetahuan</h4>
                    <p>Memfasilitasi transfer metodologi penelitian mutakhir dan kemajuan teknologi ke berbagai institusi di Indonesia.</p>
                </div>
                <div class="purpose-card">
                    <h4>Komunitas Global</h4>
                    <p>Membangun sistem pendukung yang kokoh bagi akademisi Indonesia di luar negeri, mendorong kolaborasi lintas disiplin dan pendampingan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision Mission Section -->
<section class="section-padding">
    <div class="frontend-container vm-grid">
        <div>
            <span class="eyebrow">Visi & Misi</span>
            <h2 class="vm-title">Visi Kami</h2>
            <p class="vm-text">Menjadi katalis utama bagi kebangkitan teknologi dan ilmu pengetahuan Indonesia melalui penyatuan potensi diaspora global. Kami membayangkan Indonesia yang memimpin dalam inovasi, didorong oleh komunitas akademik berkelas dunia yang memadukan keahlian internasional dengan kearifan lokal.</p>
            <div style="width: 60px; height: 3px; background-color: var(--primary-red); margin-top: 32px; border-radius: 2px;"></div>
        </div>
        <div class="mission-card">
            <h2 class="vm-title" style="margin-bottom: 8px; font-size: 28px;">Misi Kami</h2>
            <ul class="mission-list">
                <li class="mission-item">
                    <span class="mission-icon">&#10003;</span>
                    <span>Menghubungkan ilmuwan Indonesia di tingkat global untuk mendorong kolaborasi dan berbagi pengetahuan.</span>
                </li>
                <li class="mission-item">
                    <span class="mission-icon">&#10003;</span>
                    <span>Memfasilitasi alih teknologi dan keahlian ke lembaga akademis serta lembaga penelitian di Indonesia.</span>
                </li>
                <li class="mission-item">
                    <span class="mission-icon">&#10003;</span>
                    <span>Mendorong kebijakan yang mendukung riset ilmiah dan pengembangan teknologi di Indonesia.</span>
                </li>
                <li class="mission-item">
                    <span class="mission-icon">&#10003;</span>
                    <span>Memberikan pembimbingan (mentorship) dan dukungan bagi generasi peneliti Indonesia berikutnya.</span>
                </li>
            </ul>
        </div>
    </div>
</section>


<!-- Map Section -->
<section class="section-padding">
    <div class="frontend-container map-grid">
        <div>
            <span class="eyebrow">Jangkauan Luas</span>
            <h2 class="font-serif" style="font-size: 36px; font-weight: 700; line-height: 1.25; margin-bottom: 20px;">
                Jaringan Global, Terhubung untuk Indonesia
            </h2>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.6;">
                Menghubungkan para ilmuwan, peneliti, akademisi, dan profesional Indonesia lintas batas untuk membangun kolaborasi berdampak nyata bagi dunia dan tanah air.
            </p>
            <div class="mini-stats">
                <div>
                <div class="stat-val">{{ $stats['total_countries'] ?? 45 }}</div>
                <div class="stat-lbl">Negara</div>
            </div>
                <div>
                <div class="stat-val">{{ number_format($stats['total_members'] ?? 5000) }}+</div>
                <div class="stat-lbl">Anggota Global</div>
            </div>
                <div>
                    <div class="stat-val">{{ $stats['total_institutions'] ?? 50 }}+</div>
                    <div class="stat-lbl">Mitra Institusi</div>
                </div>
            </div>
        </div>
        <div class="gis-map-wrapper" style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.08); border: 1px solid var(--border-color); background: #f8fafc;">
            <div id="gis-map" style="height: 380px; width: 100%; z-index: 1;"></div>
        </div>
    </div>
</section>

<!-- Be Part of the Community Section -->
<section class="section-padding" style="background-color: var(--bg-light);">
    <div class="frontend-container">
        <div style="max-width: 580px; margin-bottom: 32px;">
            <span class="eyebrow">Bergabung Bersama Kami</span>
            <h2 class="font-serif" style="font-size: 36px; font-weight: 700; margin-bottom: 16px;">Menjadi Bagian dari Komunitas</h2>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.6; margin-bottom: 24px;">
                Bergabunglah dengan komunitas ilmuwan, peneliti, akademisi, dan profesional Indonesia di seluruh dunia yang saling terhubung, berkolaborasi, dan berkontribusi.
            </p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <span class="step-num">LANGKAH 01</span>
                <h4>Terhubung (Connect)</h4>
                <p>Bermitra dan memperluas jaringan dengan para profesional terkemuka Indonesia di berbagai disiplin ilmu di seluruh dunia.</p>
            </div>
            <div class="step-card">
                <span class="step-num">LANGKAH 02</span>
                <h4>Berkolaborasi (Collaborate)</h4>
                <p>Temukan mitra untuk penelitian lintas disiplin, publikasi bersama, dan proyek-proyek inovatif.</p>
            </div>
            <div class="step-card">
                <span class="step-num">LANGKAH 03</span>
                <h4>Berkontribusi (Contribute)</h4>
                <p>Berikan kontribusi nyata bagi Indonesia dengan membagikan kepakaran dan berpartisipasi dalam inisiatif pembangunan nasional.</p>
            </div>
            <div class="step-card">
                <span class="step-num">LANGKAH 04</span>
                <h4>Berkembang (Grow)</h4>
                <p>Akses program bimbingan, sumber daya pengembangan karir, dan acara eksklusif berskala global.</p>
            </div>
        </div>
    </div>
</section>

<!-- Leadership Section -->
<section class="section-padding">
    <div class="frontend-container" style="text-align: center;">
        <span class="eyebrow">Kepengurusan</span>
        <h2 class="font-serif" style="font-size: 36px; font-weight: 700; margin-bottom: 12px;">Pengurus I4 Indonesia</h2>
        <p style="color: var(--text-muted); font-size: 15px; max-width: 600px; margin: 0 auto;">Mengenal sosok yang memimpin dan memperkuat jangkauan komunitas global I4 Indonesia.</p>

        <div class="leader-grid">
            <div>
                <div class="leader-avatar">
                    <svg width="44" height="44" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
                <div class="leader-name">Dr. Budi Santoso</div>
                <div class="leader-role">Ketua Umum</div>
            </div>
            <div>
                <div class="leader-avatar">
                    <svg width="44" height="44" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
                <div class="leader-name">Prof. Rina Wijaya</div>
                <div class="leader-role">Wakil Ketua Umum</div>
            </div>
            <div>
                <div class="leader-avatar">
                    <svg width="44" height="44" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
                <div class="leader-name">Dr. Andi Pratama</div>
                <div class="leader-role">Sekretaris Jenderal</div>
            </div>
        </div>
    </div>
</section>

<!-- Latest News & Events Section -->
<section class="section-padding" style="background-color: var(--bg-light);">
    <div class="frontend-container">
        <span class="eyebrow">Kabar Terkini</span>
        <h2 class="font-serif" style="font-size: 36px; font-weight: 700; margin-bottom: 8px;">Berita & Kegiatan Terbaru</h2>
        <p style="color: var(--text-muted); font-size: 15px;">Dapatkan informasi terbaru mengenai aktivitas, pengumuman, program, dan acara dari I4 Indonesia.</p>

        <div class="news-layout">
            @if(isset($news) && count($news) > 0)
                @php $firstNews = $news->first(); @endphp
                <article class="news-featured">
                    <div class="news-featured-img">
                        @if($firstNews->image_url)
                            <img src="{{ $firstNews->image_url }}" alt="{{ $firstNews->judul_news ?? 'Berita' }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                        <span class="news-tag">Kegiatan</span>
                    </div>
                    <div style="font-size: 12px; color: #94a3b8; margin-bottom: 8px; font-weight: 500;">
                        {{ \Carbon\Carbon::parse($firstNews->date_news ?? $firstNews->created_at ?? now())->isoFormat('D MMMM YYYY') }}
                    </div>
                    <h3 class="font-serif" style="font-size: 22px; font-weight: 700; margin-bottom: 12px; color: var(--text-dark);">
                        <a href="{{ route('news.detail', \Illuminate\Support\Str::slug($firstNews->judul_news)) }}" style="text-decoration: none; color: inherit;">
                            {{ $firstNews->title ?? $firstNews->judul_news ?? 'Sorotan Simposium Global 2024' }}
                        </a>
                    </h3>
                    <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6;">
                        {{ \Illuminate\Support\Str::limit(strip_tags($firstNews->content ?? $firstNews->isi_news ?? ''), 180) }}
                    </p>
                </article>

                <div class="news-list-side">
                    @foreach($news->skip(1)->take(3) as $item)
                        <div class="news-item-side">
                            <div class="news-item-img" style="overflow: hidden;">
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->judul_news ?? 'Berita' }}" style="width: 100% !important; height: 100% !important; object-fit: cover !important; display: block;" onerror="this.onerror=null; this.parentElement.style.display='none';">
                                @endif
                            </div>
                            <div>
                                <div class="news-item-cat">Berita</div>
                                <h4 class="news-item-title">
                                    <a href="{{ route('news.detail', \Illuminate\Support\Str::slug($item->judul_news)) }}" style="text-decoration: none; color: inherit;">
                                        {{ $item->title ?? $item->judul_news }}
                                    </a>
                                </h4>
                                <div class="news-item-date">{{ \Carbon\Carbon::parse($item->date_news ?? $item->created_at ?? now())->isoFormat('D MMM YYYY') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="news-featured" style="grid-column: 1 / -1; text-align: center; padding: 48px 20px;">
                    <h3 class="font-serif" style="font-size: 22px; font-weight: 700; margin-bottom: 12px;">Belum Ada Berita</h3>
                    <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6; margin: 0;">
                        Belum ada berita atau kegiatan terbaru yang dipublikasikan.
                    </p>
                </div>
            @endif
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('news') }}" class="link-arrow">Lihat Semua Berita &rarr;</a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<style>
    .custom-gis-pin {
        background: transparent !important;
        border: none !important;
    }
    .custom-gis-pin:hover svg {
        transform: scale(1.18);
    }
    .marker-cluster-small, .marker-cluster-medium, .marker-cluster-large {
        background-color: rgba(185, 28, 28, 0.22) !important;
        border-radius: 999px;
    }
    .marker-cluster-small div, .marker-cluster-medium div, .marker-cluster-large div {
        background-color: #b91c1c !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        font-size: 13px !important;
        font-family: sans-serif;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const gisMarkers = @json($gisMarkers ?? []);
        const mapContainer = document.getElementById('gis-map');

        if (!mapContainer) {
            return;
        }

        if (typeof L === 'undefined') {
            mapContainer.textContent = 'Peta tidak dapat dimuat. Periksa koneksi internet Anda.';
            mapContainer.style.display = 'grid';
            mapContainer.style.placeItems = 'center';
            mapContainer.style.color = '#64748b';
            return;
        }

            const map = L.map('gis-map', {
                center: [10, 0],
                zoom: 2,
                minZoom: 1,
                maxZoom: 18,
                scrollWheelZoom: true,
                touchZoom: true,
                doubleClickZoom: true,
                zoomControl: true
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 18
            }).addTo(map);

            const createPinIcon = function() {
                const svgPin = `
                    <div style="position: relative; width: 28px; height: 38px;">
                        <svg width="28" height="38" viewBox="0 0 24 32" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter: drop-shadow(0 4px 6px rgba(185, 28, 28, 0.4));">
                            <path d="M12 0C5.37 0 0 5.37 0 12C0 21 12 32 12 32C12 32 24 21 24 12C24 5.37 18.63 0 12 0Z" fill="#b91c1c"/>
                            <circle cx="12" cy="11" r="5" fill="#ffffff"/>
                            <circle cx="12" cy="11" r="2.8" fill="#991b1b"/>
                        </svg>
                    </div>
                `;
                return L.divIcon({
                    html: svgPin,
                    className: 'custom-gis-pin',
                    iconSize: [28, 38],
                    iconAnchor: [14, 38],
                    popupAnchor: [0, -36]
                });
            };

            const markerGroup = (typeof L.markerClusterGroup === 'function') 
                ? L.markerClusterGroup({ maxClusterRadius: 32, spiderfyOnMaxZoom: true, showCoverageOnHover: false }) 
                : map;
            const markerBounds = [];

            gisMarkers.forEach(function(marker) {
                if (Number.isFinite(marker.lat) && Number.isFinite(marker.lng)) {
                    markerBounds.push([marker.lat, marker.lng]);
                    const leafMarker = L.marker([marker.lat, marker.lng], {
                        icon: createPinIcon()
                    });

                    const popupContent = `
                        <div style="text-align: center; padding: 4px 6px; font-family: sans-serif;">
                            <div style="font-weight: 800; font-size: 14px; color: #0f172a; margin-bottom: 4px;">
                                ${marker.location}
                            </div>
                            <div style="font-size: 12px; font-weight: 700; color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; padding: 3px 10px; border-radius: 999px; display: inline-block;">
                                ${marker.total.toLocaleString()} Anggota Terdaftar
                            </div>
                        </div>
                    `;
                    leafMarker.bindPopup(popupContent);

                    if (typeof L.markerClusterGroup === 'function') {
                        markerGroup.addLayer(leafMarker);
                    } else {
                        leafMarker.addTo(map);
                    }
                }
            });

            if (typeof L.markerClusterGroup === 'function') {
                map.addLayer(markerGroup);
            }

            if (markerBounds.length) {
                map.fitBounds(markerBounds, { padding: [24, 24], maxZoom: 4 });
            }
    });
</script>
@endpush