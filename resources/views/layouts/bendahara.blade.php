<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bendahara')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logoi4.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logoi4.png') }}">
    @include('partials.asset-bundle')
    <style>
        body {
            background: #f5f7fb;
        }
        .bendahara-shell {
            min-height: 100vh;
        }
        .bendahara-sidebar {
            width: 280px;
            background: linear-gradient(180deg, #198754 0%, #157347 100%);
            color: #fff;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform .25s ease;
            box-shadow: 0 0 20px rgba(0,0,0,.08);
        }
        .bendahara-sidebar .nav-link {
            color: rgba(255,255,255,.92);
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        .bendahara-sidebar .nav-link:hover,
        .bendahara-sidebar .nav-link.active {
            background: rgba(255,255,255,.16);
            color: #fff;
        }
        .bendahara-main {
            margin-left: 280px;
            min-height: 100vh;
        }
        .bendahara-topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .bendahara-content {
            padding: 24px;
        }
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.35);
            z-index: 1035;
            display: none;
        }
        @media (max-width: 991.98px) {
            .bendahara-sidebar {
                transform: translateX(-100%);
            }
            .bendahara-sidebar.show {
                transform: translateX(0);
            }
            .bendahara-main {
                margin-left: 0;
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .bendahara-content {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

    <aside class="bendahara-sidebar p-3 p-lg-4" id="bendaharaSidebar">
        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom border-success-subtle">
            <img src="{{ asset('images/logoi4.png') }}" alt="I4" style="height: 52px; width: auto; background: #fff; border-radius: 10px; padding: 6px;">
            <div>
                <div class="fw-bold fs-5 lh-sm">Bendahara</div>
                <div class="small text-white-50">I4 Indonesia</div>
            </div>
        </div>

        <nav class="nav flex-column gap-2">
            <a href="{{ route('bendahara.dashboard') }}" class="nav-link {{ request()->routeIs('bendahara.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('bendahara.repro.confirmation') }}" class="nav-link {{ request()->routeIs('bendahara.repro.confirmation') ? 'active' : '' }}">
                <i class="bi bi-hourglass-split"></i>
                <span>Konfirmasi REPRO</span>
            </a>
            <a href="{{ route('bendahara.repro.confirmed') }}" class="nav-link {{ request()->routeIs('bendahara.repro.confirmed') ? 'active' : '' }}">
                <i class="bi bi-check-circle"></i>
                <span>Data Anggota REPRO</span>
            </a>
            <a href="{{ route('bendahara.change-password') }}" class="nav-link {{ request()->routeIs('bendahara.change-password') ? 'active' : '' }}">
                <i class="bi bi-key"></i>
                <span>Ganti Password</span>
            </a>
        </nav>

        <div class="mt-auto pt-4" style="position:absolute;left:16px;right:16px;bottom:16px;">
            <div class="rounded-4 p-3" style="background: rgba(255,255,255,.12);">
                <div class="fw-semibold text-truncate">{{ Auth::user()->name ?? Auth::user()->username }}</div>
                <div class="small text-white-50 text-truncate mb-3">{{ Auth::user()->email }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm w-100 text-success fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="bendahara-main">
        <header class="bendahara-topbar px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-success d-lg-none" type="button" onclick="openSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="fw-bold text-dark">@yield('page-title', 'Dashboard')</div>
                    <div class="small text-muted">Panel Bendahara</div>
                </div>
            </div>
            <img src="{{ asset('images/logoi4.png') }}" alt="Logo" style="height:40px; width:auto;">
        </header>

        <main class="bendahara-content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>

    <script>
        function openSidebar() {
            document.getElementById('bendaharaSidebar').classList.add('show');
            document.getElementById('sidebarBackdrop').classList.add('show');
        }
        function closeSidebar() {
            document.getElementById('bendaharaSidebar').classList.remove('show');
            document.getElementById('sidebarBackdrop').classList.remove('show');
        }
    </script>
</body>
</html>