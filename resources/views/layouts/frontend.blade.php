<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $seoBaseUrl = rtrim(config('app.public_url', config('app.url')), '/');
        $seoCanonicalUrl = $seoBaseUrl . request()->getPathInfo();
        $seoDefaultDescription = 'Ikatan Ilmuwan Indonesia Internasional (I4) menghubungkan ilmuwan, peneliti, dan akademisi Indonesia di seluruh dunia untuk kolaborasi riset dan inovasi.';
        $seoDefaultKeywords = 'I4, Ikatan Ilmuwan Indonesia Internasional, ilmuwan Indonesia, peneliti Indonesia, riset Indonesia, akademisi Indonesia';
        $seoLogoUrl = $seoBaseUrl . '/images/logoi4.png';
    @endphp

    <title>@yield('title', 'Ikatan Ilmuwan Indonesia Internasional (I4)')</title>
    <meta name="description" content="@yield('meta_description', $seoDefaultDescription)">
    <meta name="keywords" content="@yield('meta_keywords', $seoDefaultKeywords)">
    <meta name="robots" content="@yield('meta_robots', 'index,follow')">
    <link rel="canonical" href="@yield('canonical_url', $seoCanonicalUrl)">

    <meta property="og:site_name" content="Ikatan Ilmuwan Indonesia Internasional">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('og_url', $seoCanonicalUrl)">
    <meta property="og:title" content="@yield('title', 'Ikatan Ilmuwan Indonesia Internasional (I4)')">
    <meta property="og:description" content="@yield('meta_description', $seoDefaultDescription)">
    <meta property="og:image" content="@yield('og_image', $seoLogoUrl)">
    <meta property="og:image:type" content="@yield('og_image_type', 'image/png')">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'Ikatan Ilmuwan Indonesia Internasional (I4)')">
    @hasSection('og_image_secure_url')
        <meta property="og:image:secure_url" content="@yield('og_image_secure_url')">
    @endif
    @hasSection('og_image_width')
        <meta property="og:image:width" content="@yield('og_image_width')">
    @endif
    @hasSection('og_image_height')
        <meta property="og:image:height" content="@yield('og_image_height')">
    @endif
    @hasSection('og_author')
        <meta property="article:author" content="@yield('og_author')">
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Ikatan Ilmuwan Indonesia Internasional (I4)')">
    <meta name="twitter:description" content="@yield('meta_description', $seoDefaultDescription)">
    <meta name="twitter:image" content="@yield('og_image', $seoLogoUrl)">
    <meta name="twitter:image:alt" content="@yield('og_image_alt', 'Ikatan Ilmuwan Indonesia Internasional (I4)')">

    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Ikatan Ilmuwan Indonesia Internasional',
        'alternateName' => 'I4',
        'url' => $seoBaseUrl,
        'logo' => $seoLogoUrl,
        'description' => 'Wadah global yang menghubungkan ilmuwan Indonesia untuk kolaborasi, inovasi, dan kemajuan bangsa.',
        'sameAs' => [
            'https://www.linkedin.com/company/i4-indonesia',
            'https://facebook.com/i4indonesia',
            'https://instagram.com/i4indonesia',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

    <link rel="icon" type="image/png" href="{{ asset('images/logoi4.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logoi4.png') }}">
    @include('partials.asset-bundle')
    <style>
        body.frontend-body {
            background: #f8fafc;
            color: #0f172a;
        }

        .frontend-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .frontend-container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding-left: 20px;
            padding-right: 20px;
        }

        .frontend-nav-inner {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .frontend-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #111827;
            text-decoration: none;
            min-width: 0;
        }

        .frontend-brand img {
            width: auto;
            height: 48px;
            flex: 0 0 auto;
        }

        .frontend-brand-title {
            font-weight: 800;
            letter-spacing: -0.03em;
            font-size: 16px;
            line-height: 1.2;
            max-width: 420px;
        }

        .frontend-menu {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .frontend-menu a {
            color: #334155;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 13px;
            border-radius: 999px;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .frontend-menu a:hover,
        .frontend-menu a.active {
            color: #b91c1c;
            background: #fef2f2;
        }

        .frontend-menu .nav-primary {
            background: linear-gradient(135deg, #b91c1c, #ef4444);
            color: #ffffff !important;
            box-shadow: 0 10px 22px rgba(185, 28, 28, 0.22);
        }

        .frontend-menu .nav-primary:hover,
        .frontend-menu .nav-primary:focus-visible,
        .frontend-menu .nav-primary:active {
            background: linear-gradient(135deg, #7f1d1d, #991b1b);
            color: #ffffff !important;
            box-shadow: 0 10px 22px rgba(127, 29, 29, 0.3);
        }

        .frontend-toggle {
            display: none;
            border: 1px solid #e2e8f0;
            background: #fff;
            border-radius: 12px;
            padding: 9px 11px;
            color: #334155;
        }

        .frontend-toggle svg {
            width: 24px;
            height: 24px;
        }

        .frontend-mobile-menu {
            display: none;
            padding: 0 20px 18px;
        }

        .frontend-mobile-menu.open {
            display: block;
        }

        .frontend-mobile-menu a {
            display: block;
            padding: 12px 14px;
            border-radius: 12px;
            color: #334155;
            font-weight: 600;
            text-decoration: none;
        }

        .frontend-mobile-menu a:hover,
        .frontend-mobile-menu a.active {
            color: #b91c1c;
            background: #fef2f2;
        }

        .frontend-main {
            min-height: 60vh;
        }

        .frontend-footer {
            background: #0f172a;
            color: #cbd5e1;
            margin-top: 0;
        }

        .frontend-footer-inner {
            padding: 56px 0 28px;
        }

        .frontend-footer h3,
        .frontend-footer h4 {
            color: #ffffff;
            font-weight: 800;
        }

        .frontend-footer a {
            color: #cbd5e1;
            text-decoration: none;
        }

        .frontend-footer a:hover {
            color: #ffffff;
        }

        .frontend-footer-logo {
            height: 52px;
            width: auto;
            margin-bottom: 14px;
        }

        .frontend-footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 40px;
        }

        .frontend-footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.12);
            margin-top: 36px;
            padding-top: 22px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
        }

        @media (max-width: 900px) {
            .frontend-menu {
                display: none;
            }

            .frontend-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .frontend-brand-title {
                font-size: 14px;
                max-width: 250px;
            }

            .frontend-footer-grid {
                grid-template-columns: 1fr;
                gap: 26px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="frontend-body">
    @php
        try {
            $menuPages = \App\Models\Page::where('is_published', 1)
                ->where('show_in_menu', 1)
                ->orderBy('menu_order')
                ->orderBy('title')
                ->get();
        } catch (\Exception $e) {
            $menuPages = collect([]);
        }
    @endphp

    <header class="frontend-navbar">
        <div class="frontend-container">
            <div class="frontend-nav-inner">
                <a href="{{ route('home') }}" class="frontend-brand">
                    <img src="{{ asset('images/logoi4.png') }}" alt="I4 Logo">
                    <div class="frontend-brand-title">Ikatan Ilmuwan Indonesia Internasional</div>
                </a>

                <nav class="frontend-menu">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('news') }}" class="{{ request()->routeIs('news*') ? 'active' : '' }}">Berita</a>
                    <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'active' : '' }}">Event & Webinar</a>
                    <a href="{{ route('forum.index') }}" class="{{ request()->routeIs('forum.*') ? 'active' : '' }}">Forum</a>
                    <a href="{{ route('digital-library.index') }}" class="{{ request()->routeIs('digital-library.*') ? 'active' : '' }}">Digital Library</a>
                    @foreach($menuPages as $page)
                        <a href="{{ route('page.show', $page->slug) }}" class="{{ request()->routeIs('page.show') && request()->route('slug') === $page->slug ? 'active' : '' }}">{{ $page->title }}</a>
                    @endforeach
                    @auth
                        <a href="{{ route('member.dashboard') }}" class="nav-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Login</a>
                        <a href="{{ route('register') }}" class="nav-primary">Daftar</a>
                    @endauth
                </nav>

                <button id="mobile-menu-button" class="frontend-toggle" type="button" aria-label="Buka menu">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <nav id="mobile-menu" class="frontend-mobile-menu">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('news') }}" class="{{ request()->routeIs('news*') ? 'active' : '' }}">Berita</a>
                <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'active' : '' }}">Event & Webinar</a>
                <a href="{{ route('forum.index') }}" class="{{ request()->routeIs('forum.*') ? 'active' : '' }}">Forum</a>
                <a href="{{ route('digital-library.index') }}" class="{{ request()->routeIs('digital-library.*') ? 'active' : '' }}">Digital Library</a>
                @foreach($menuPages as $page)
                    <a href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a>
                @endforeach
                @auth
                    <a href="{{ route('member.dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="frontend-main">
        @yield('content')
    </main>

    <footer class="frontend-footer">
        <div class="frontend-container frontend-footer-inner">
            <div class="frontend-footer-grid">
                <div>
                    <img src="{{ asset('images/logoi4.png') }}" alt="I4 Logo" class="frontend-footer-logo">
                    <h3>Ikatan Ilmuwan Indonesia Internasional</h3>
                    <p>Menghubungkan ilmuwan Indonesia di seluruh dunia untuk kolaborasi, inovasi, dan kemajuan bangsa.</p>
                </div>
                <div>
                    <h4>Navigasi</h4>
                    <p><a href="{{ route('home') }}">Beranda</a></p>
                    <p><a href="{{ route('news') }}">Berita</a></p>
                    <p><a href="{{ route('events.index') }}">Event & Webinar</a></p>
                    <p><a href="{{ route('forum.index') }}">Forum</a></p>
                    <p><a href="{{ route('digital-library.index') }}">Digital Library</a></p>
                    <p><a href="{{ route('pengurus.inti') }}">Pengurus Inti</a></p>
                    <p><a href="{{ route('register') }}">Pendaftaran</a></p>
                </div>
                <div>
                    <h4>Kontak</h4>
                    <p>Email: info@i4indonesia.org</p>
                    <p>Portal: i4indonesia.org</p>
                </div>
            </div>
            <div class="frontend-footer-bottom">
                &copy; {{ date('Y') }} Ikatan Ilmuwan Indonesia Internasional. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            if (menuButton && mobileMenu) {
                menuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('open');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
