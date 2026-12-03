<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SDM')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logoi4.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logoi4.png') }}">
    @include('partials.asset-bundle')

    <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/jquery.dataTables.min.css') }}?v={{ file_exists(public_path('assets/vendor/datatables/jquery.dataTables.min.css')) ? filemtime(public_path('assets/vendor/datatables/jquery.dataTables.min.css')) : time() }}">

    <style>
        body { background: #f5f7fb; }
        .sdm-sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0d6efd 0%, #0b5ed7 100%);
            color: #fff;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform .25s ease;
            box-shadow: 0 0 20px rgba(0,0,0,.08);
        }
        .sdm-sidebar .nav-link {
            color: rgba(255,255,255,.92);
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        .sdm-sidebar .nav-link:hover,
        .sdm-sidebar .nav-link.active {
            background: rgba(255,255,255,.16);
            color: #fff;
        }
        .sdm-main {
            margin-left: 280px;
            min-height: 100vh;
        }
        .sdm-topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .sdm-content { padding: 24px; }
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.35);
            z-index: 1035;
            display: none;
        }
        .dt-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            margin-bottom: 1rem;
        }
        .dt-button {
            background: #0d6efd !important;
            color: #fff !important;
            border: none !important;
            padding: .5rem 1rem !important;
            border-radius: .375rem !important;
            font-size: .875rem !important;
        }
        .dt-button:hover { background: #0b5ed7 !important; }
        .datatable thead input,
        .datatable thead select {
            width: 100%;
            padding: .25rem .5rem;
            font-size: .75rem;
            border: 1px solid #d1d5db;
            border-radius: .25rem;
            margin-top: .25rem;
        }
        @media (max-width: 991.98px) {
            .sdm-sidebar { transform: translateX(-100%); }
            .sdm-sidebar.show { transform: translateX(0); }
            .sdm-main { margin-left: 0; }
            .sidebar-backdrop.show { display: block; }
            .sdm-content { padding: 16px; }
        }
    </style>
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

    <aside class="sdm-sidebar p-3 p-lg-4" id="sdmSidebar">
        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom border-primary-subtle">
            <img src="{{ asset('images/logoi4.png') }}" alt="I4" style="height: 52px; width: auto; background: #fff; border-radius: 10px; padding: 6px;">
            <div>
                <div class="fw-bold fs-5 lh-sm">SDM</div>
                <div class="small text-white-50">Panel SDM</div>
            </div>
        </div>

        <nav class="nav flex-column gap-2">
            <a href="{{ route('sdm.dashboard') }}" class="nav-link {{ request()->routeIs('sdm.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
            <a href="{{ route('sdm.members') }}" class="nav-link {{ request()->routeIs('sdm.members*') ? 'active' : '' }}"><i class="bi bi-people"></i><span>Data Anggota</span></a>
            <a href="{{ route('sdm.members.pending') }}" class="nav-link {{ request()->routeIs('sdm.members.pending') ? 'active' : '' }}"><i class="bi bi-patch-check"></i><span>Aktivasi Nomer Anggota</span></a>
            <a href="{{ route('sdm.broadcast.index') }}" class="nav-link {{ request()->routeIs('sdm.broadcast.*') ? 'active' : '' }}"><i class="bi bi-megaphone"></i><span>Broadcast Message</span></a>
            <a href="{{ route('sdm.news.index') }}" class="nav-link {{ request()->routeIs('sdm.news.*') ? 'active' : '' }}"><i class="bi bi-newspaper"></i><span>Berita</span></a>
            <a href="{{ route('sdm.change-password') }}" class="nav-link {{ request()->routeIs('sdm.change-password') ? 'active' : '' }}"><i class="bi bi-key"></i><span>Ganti Password</span></a>
        </nav>

        <div class="mt-auto pt-4" style="position:absolute;left:16px;right:16px;bottom:16px;">
            <div class="rounded-4 p-3" style="background: rgba(255,255,255,.12);">
                <div class="fw-semibold text-truncate">{{ Auth::user()->name ?? Auth::user()->username }}</div>
                <div class="small text-white-50 text-truncate mb-3">{{ Auth::user()->email }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm w-100 text-primary fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="sdm-main">
        <header class="sdm-topbar px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-primary d-lg-none" type="button" onclick="openSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="fw-bold text-dark">@yield('page-title', 'Dashboard')</div>
                    <div class="small text-muted">Panel SDM</div>
                </div>
            </div>
            <img src="{{ asset('images/logoi4.png') }}" alt="Logo" style="height:40px; width:auto;">
        </header>

        <main class="sdm-content">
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
            document.getElementById('sdmSidebar').classList.add('show');
            document.getElementById('sidebarBackdrop').classList.add('show');
        }
        function closeSidebar() {
            document.getElementById('sdmSidebar').classList.remove('show');
            document.getElementById('sidebarBackdrop').classList.remove('show');
        }
    </script>
    <script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}?v={{ file_exists(public_path('assets/vendor/datatables/jquery.dataTables.min.js')) ? filemtime(public_path('assets/vendor/datatables/jquery.dataTables.min.js')) : time() }}"></script>
</body>
</html>