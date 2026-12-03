<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="icon" type="image/png" href="{{ asset('images/logoi4.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logoi4.png') }}">
    @include('partials.asset-bundle')
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.css">
    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out, width 0.3s ease-in-out;
        }
        .sidebar-collapsed {
            transform: translateX(-100%);
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
        }
        .sidebar-overlay.active {
            display: block;
        }
        @media (min-width: 768px) {
            .sidebar-collapsed {
                transform: translateX(0);
                width: 4rem;
            }
            .sidebar-collapsed .sidebar-text {
                display: none;
            }
            .sidebar-collapsed .sidebar-title {
                display: none;
            }
            .sidebar-collapsed nav a {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            .sidebar-overlay {
                display: none !important;
            }
        }

        /* CKEditor Default Styles & Dark Mode Support */
        .ck-editor__editable_inline {
            min-height: 220px;
        }
        .dark .ck.ck-editor__main>.ck-editor__editable {
            background-color: #374151 !important;
            color: #f9fafb !important;
            border-color: #4b5563 !important;
        }
        .dark .ck.ck-toolbar {
            background-color: #1f2937 !important;
            border-color: #4b5563 !important;
        }
        .dark .ck.ck-toolbar .ck-button,
        .dark .ck.ck-toolbar .ck-button .ck-button__label,
        .dark .ck.ck-toolbar .ck-button .ck-icon {
            color: #e5e7eb !important;
        }
        .dark .ck.ck-toolbar .ck-button:hover,
        .dark .ck.ck-toolbar .ck-button.ck-on {
            background-color: #374151 !important;
        }
        .dark .ck.ck-dropdown__panel {
            background-color: #1f2937 !important;
            border-color: #4b5563 !important;
        }
        .dark .ck.ck-list__item .ck-button {
            color: #e5e7eb !important;
        }
        .dark .ck.ck-list__item .ck-button:hover {
            background-color: #374151 !important;
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 overflow-x-hidden">
    <!-- Sidebar Overlay for Mobile -->
    <div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <div class="flex min-h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-72 max-w-[85vw] bg-indigo-900 text-white flex-shrink-0 sidebar-transition fixed md:relative h-full z-50 shadow-lg overflow-y-auto">
            <div class="p-6 flex items-center justify-between">
                <div class="sidebar-title">
                    <h1 class="text-2xl font-bold">I4 Admin</h1>
                    <p class="text-indigo-300 text-sm">Panel Administrasi</p>
                </div>
                <button onclick="toggleSidebar()" class="md:hidden text-white hover:text-indigo-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <nav class="mt-6 pb-8">
                @if(!auth()->user()->isMedia() && !auth()->user()->isSekretaris())
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span class="sidebar-text">Dashboard</span>
                </a>
                <a href="{{ route('admin.members') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.members*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="sidebar-text">Data Anggota</span>
                </a>
                <a href="{{ route('admin.members.pending') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="sidebar-text">Aktivasi Nomer Anggota</span>
                </a>
                <a href="{{ route('admin.user-approval.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.user-approval.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    <span class="sidebar-text">Aktivasi OTP User</span>
                </a>
                <a href="{{ route('admin.repro') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.repro') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="sidebar-text">Konfirmasi REPRO</span>
                </a>
                <a href="{{ route('admin.repro.confirmed') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.repro.confirmed') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="sidebar-text">Data Anggota REPRO</span>
                </a>
                <a href="{{ route('admin.i4prime.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.i4prime.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="sidebar-text">I4 Prime</span>
                </a>
                <a href="{{ route('admin.papers.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.papers.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2zm7 0v5h5M9 13h6m-6 4h6"></path></svg>
                    <span class="sidebar-text">Paper Management</span>
                </a>
                <a href="{{ route('admin.pengurus.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.pengurus.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="sidebar-text">Pengurus</span>
                </a>
                <a href="{{ route('admin.events.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.events.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="sidebar-text">Event & Webinar</span>
                </a>
                @endif
                @unless(auth()->user()->isSekretaris())
                <a href="{{ route('admin.news.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.news.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    <span class="sidebar-text">Berita</span>
                </a>
                @endunless
                @unless(auth()->user()->isMedia())
                <a href="{{ route('admin.surat.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.surat.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="sidebar-text">Verifikasi Surat</span>
                </a>
                @unless(auth()->user()->isSekretaris())
                <a href="{{ route('admin.announcements.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.announcements.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    <span class="sidebar-text">Pengumuman</span>
                </a>
                <a href="{{ route('admin.pages.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.pages.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="sidebar-text">Halaman Statis</span>
                </a>
                <a href="{{ route('admin.broadcast.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.broadcast.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span class="sidebar-text">Broadcast Message</span>
                </a>
                <a href="{{ route('admin.aduan.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.aduan.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span class="sidebar-text">Aduan Masuk</span>
                </a>
                <a href="{{ route('admin.smtp.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.smtp.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="sidebar-text">SMTP Settings</span>
                </a>
                <a href="{{ route('admin.special-accounts.index') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.special-accounts.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span class="sidebar-text">Akun Khusus</span>
                </a>
                @endunless
                @endunless

                <a href="{{ route('admin.password.show') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 {{ request()->routeIs('admin.password.*') ? 'bg-indigo-800 border-l-4 border-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span class="sidebar-text">Ganti Password</span>
                </a>

                <div class="border-t border-indigo-700 my-4"></div>
                <a href="{{ route('member.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-indigo-800 text-indigo-300">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path></svg>
                    <span class="sidebar-text">Kembali ke Member</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0 overflow-y-auto md:ml-0">
            <header class="bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-40">
                <div class="flex flex-wrap items-center justify-between gap-3 px-4 md:px-8 py-4">
                    <div class="flex min-w-0 items-center space-x-3 sm:space-x-4">
                        <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <button onclick="toggleSidebar()" class="hidden md:block text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white" title="Toggle Sidebar">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <img src="{{ asset('images/logoi4.png') }}" alt="I4 Logo" class="h-10 mr-3 hidden md:block" onerror="this.style.display='none'">
                        <h2 class="truncate text-base sm:text-lg md:text-xl font-semibold text-gray-800 dark:text-white">@yield('page-title', 'Admin Dashboard')</h2>
                    </div>
                    <div class="flex min-w-0 items-center space-x-3 sm:space-x-4">
                        <span class="text-sm text-gray-600 dark:text-gray-400 hidden md:block">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white text-sm">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <div class="p-3 sm:p-4 md:p-6 lg:p-8 max-w-full">
                @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
    
    <!-- DataTables CSS - Full Featured -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/colreorder/1.7.0/css/colReorder.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
    
    <style>
        /* DataTables Custom Styling */
        .dt-buttons {
            margin-bottom: 1rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .dt-button {
            background: linear-gradient(to bottom, #6366f1 0%, #4f46e5 100%) !important;
            color: white !important;
            border: none !important;
            padding: 0.5rem 1rem !important;
            border-radius: 0.375rem !important;
            font-size: 0.875rem !important;
            font-weight: 500 !important;
            cursor: pointer !important;
            transition: all 0.2s !important;
        }
        .dt-button:hover {
            background: linear-gradient(to bottom, #4f46e5 0%, #4338ca 100%) !important;
            transform: translateY(-1px);
        }
        .dt-button.buttons-csv { background: linear-gradient(to bottom, #10b981 0%, #059669 100%) !important; }
        .dt-button.buttons-csv:hover { background: linear-gradient(to bottom, #059669 0%, #047857 100%) !important; }
        .dt-button.buttons-excel { background: linear-gradient(to bottom, #22c55e 0%, #16a34a 100%) !important; }
        .dt-button.buttons-excel:hover { background: linear-gradient(to bottom, #16a34a 0%, #15803d 100%) !important; }
        .dt-button.buttons-pdf { background: linear-gradient(to bottom, #ef4444 0%, #dc2626 100%) !important; }
        .dt-button.buttons-pdf:hover { background: linear-gradient(to bottom, #dc2626 0%, #b91c1c 100%) !important; }
        .dt-button.buttons-print { background: linear-gradient(to bottom, #8b5cf6 0%, #7c3aed 100%) !important; }
        .dt-button.buttons-print:hover { background: linear-gradient(to bottom, #7c3aed 0%, #6d28d9 100%) !important; }
        .dt-button.buttons-copy { background: linear-gradient(to bottom, #f59e0b 0%, #d97706 100%) !important; }
        .dt-button.buttons-copy:hover { background: linear-gradient(to bottom, #d97706 0%, #b45309 100%) !important; }
        .dt-button.buttons-colvis { background: linear-gradient(to bottom, #6b7280 0%, #4b5563 100%) !important; }
        .dt-button.buttons-colvis:hover { background: linear-gradient(to bottom, #4b5563 0%, #374151 100%) !important; }
        
        /* Column Visibility Dropdown Fix */
        .dt-button-collection {
            background: white !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 0.5rem !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
            padding: 0.5rem 0 !important;
            min-width: 180px !important;
        }
        .dt-button-collection .dt-button {
            background: transparent !important;
            color: #374151 !important;
            display: block !important;
            width: 100% !important;
            text-align: left !important;
            padding: 0.5rem 1rem !important;
            border-radius: 0 !important;
            font-weight: 400 !important;
        }
        .dt-button-collection .dt-button:hover {
            background: #f3f4f6 !important;
            transform: none !important;
        }
        .dt-button-collection .dt-button.active {
            background: #e0e7ff !important;
            color: #4f46e5 !important;
        }
        .dt-button-collection .dt-button span {
            display: inline-block !important;
            visibility: visible !important;
        }
        
        /* Column Search Inputs */
        .datatable thead input,
        .datatable thead select {
            width: 100%;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.25rem;
            margin-top: 0.25rem;
        }
        .datatable thead input:focus,
        .datatable thead select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
        }
        
        /* Better table styling */
        table.dataTable thead th {
            background-color: #f3f4f6;
            border-bottom: 2px solid #e5e7eb;
            white-space: nowrap;
        }
        table.dataTable tbody tr:hover {
            background-color: #f9fafb !important;
        }
        table.dataTable.stripe tbody tr.odd {
            background-color: #fafafa;
        }
        
        /* Horizontal Scroll Container */
        .datatable-scroll-wrapper {
            position: relative;
        }
        .datatable-scroll-top {
            overflow-x: auto;
            overflow-y: hidden;
            height: 12px;
            margin-bottom: 0;
        }
        .datatable-scroll-top-inner {
            height: 1px;
        }
        .dataTables_scrollBody {
            overflow-x: auto !important;
        }
        .dataTables_wrapper {
            overflow-x: visible;
        }
        div.dataTables_scrollHead {
            overflow: visible !important;
        }
        
        /* Custom scrollbar styling */
        .dataTables_scrollBody::-webkit-scrollbar,
        .datatable-scroll-top::-webkit-scrollbar {
            height: 10px;
        }
        .dataTables_scrollBody::-webkit-scrollbar-track,
        .datatable-scroll-top::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 5px;
        }
        .dataTables_scrollBody::-webkit-scrollbar-thumb,
        .datatable-scroll-top::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 5px;
        }
        .dataTables_scrollBody::-webkit-scrollbar-thumb:hover,
        .datatable-scroll-top::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .dt-buttons {
                justify-content: center;
            }
            .dt-button {
                padding: 0.375rem 0.75rem !important;
                font-size: 0.75rem !important;
            }
        }
        
        /* Dark mode support */
        .dark table.dataTable thead th {
            background-color: #374151;
            border-color: #4b5563;
            color: #f3f4f6;
        }
        .dark table.dataTable tbody tr {
            background-color: #1f2937;
            color: #f3f4f6;
        }
        .dark table.dataTable tbody tr:hover {
            background-color: #374151 !important;
        }
        .dark .datatable thead input,
        .dark .datatable thead select {
            background-color: #374151;
            border-color: #4b5563;
            color: #f3f4f6;
        }
        .dark .dt-button-collection {
            background: #1f2937 !important;
            border-color: #374151 !important;
        }
        .dark .dt-button-collection .dt-button {
            color: #f3f4f6 !important;
        }
        .dark .dt-button-collection .dt-button:hover {
            background: #374151 !important;
        }
    </style>
    
    <!-- DataTables JS - Full Featured -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/colreorder/1.7.0/js/dataTables.colReorder.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
    <!-- Required for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <!-- Required for PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    
    <script>
        // Suppress DataTables warnings
        $.fn.dataTable.ext.errMode = 'none';
        
        $(document).ready(function() {
            // Initialize DataTable with full features
            $('.datatable').each(function() {
                try {
                    var table = $(this);
                    
                    // Check if table has valid structure
                    if (!table.length || !table.find('thead').length || !table.find('tbody').length) {
                        console.warn('Invalid table structure for DataTables, skipping initialization');
                        return;
                    }
                    
                    // Check if table already initialized
                    if ($.fn.DataTable.isDataTable(table)) {
                        return;
                    }
                    
                    var tableId = table.attr('id') || 'dt_' + Math.random().toString(36).substr(2, 9);
                    table.attr('id', tableId);
                    
                    // Store column names before initialization
                    var columnNames = [];
                    table.find('thead tr:first th').each(function(index) {
                        columnNames.push($(this).text().trim());
                    });
                    
                    // Check if table has rows
                    var hasData = table.find('tbody tr').length > 0;
                    
                    // Get column count from first header row (excluding colspan)
                    var headerColCount = 0;
                    table.find('thead tr:first th').each(function() {
                        var colspan = parseInt($(this).attr('colspan') || '1');
                        headerColCount += colspan;
                    });
                    
                    // Get column count from first data row (excluding colspan)
                    var bodyColCount = 0;
                    if (hasData) {
                        var firstRow = table.find('tbody tr:first');
                        if (firstRow.length) {
                            firstRow.find('td').each(function() {
                                var colspan = parseInt($(this).attr('colspan') || '1');
                                bodyColCount += colspan;
                            });
                        }
                    }
                    
                    // Only add column search if column counts match and both > 0
                    // Skip adding column-search row if counts don't match to avoid DataTables errors
                    if (hasData && headerColCount > 0 && bodyColCount > 0 && headerColCount === bodyColCount && !table.find('thead tr.column-search').length) {
                        try {
                            var headerRow = table.find('thead tr:first').clone();
                            headerRow.addClass('column-search');
                            headerRow.find('th').each(function(index) {
                                var th = $(this);
                                var title = th.text().trim();
                                // Skip if has no-search class
                                if (th.hasClass('no-search')) {
                                    th.html('');
                                } else if (title && title !== '') {
                                    th.html('<input type="text" placeholder="Cari..." class="column-filter" data-index="' + index + '">');
                                } else {
                                    th.html('');
                                }
                            });
                            table.find('thead').append(headerRow);
                        } catch (e) {
                            console.warn('Error adding column search row:', e);
                        }
                    }
                    
                    // Get column indices to exclude from export
                    var noExportIndices = [];
                    table.find('thead tr:first th').each(function(index) {
                        if ($(this).hasClass('no-export')) {
                            noExportIndices.push(index);
                        }
                    });
                    
                    // Build colvis buttons with column names
                    var colvisButtons = [];
                    columnNames.forEach(function(name, index) {
                        if (name && name !== '') {
                            colvisButtons.push({
                                extend: 'columnToggle',
                                text: name,
                                columns: index
                            });
                        }
                    });
                    
                    // Initialize DataTable with performance optimizations
                    // Validate column count before initializing DataTables
                    var actualHeaderCols = table.find('thead tr:first th').length;
                    var actualBodyCols = 0;
                    if (hasData) {
                        var firstRow = table.find('tbody tr:first');
                        if (firstRow.length) {
                            actualBodyCols = firstRow.find('td').length;
                        }
                    }
                    
                    // Skip DataTables initialization if column counts don't match
                    if (hasData && actualHeaderCols > 0 && actualBodyCols > 0 && actualHeaderCols !== actualBodyCols) {
                        console.warn('DataTables: Column count mismatch. Header:', actualHeaderCols, 'Body:', actualBodyCols, 'Skipping column search row.');
                        // Remove column-search row if exists
                        table.find('thead tr.column-search').remove();
                    }
                    
                    var dt = table.DataTable({
                    deferRender: true, // Defer rendering for better performance
                    scrollX: true, // Enable horizontal scroll
                    scrollY: false,
                    autoWidth: false, // Disable auto width calculation for better performance
                    stateSave: true,
                    stateDuration: 60 * 60 * 24,
                    colReorder: true,
                    processing: true, // Show processing indicator
                    dom: '<"flex flex-wrap items-center justify-between gap-4 mb-4"<"flex items-center gap-2"l><"flex-1"f>B>' +
                         '<"datatable-scroll-top"><"datatable-scroll-wrapper"rt>' +
                         '<"flex flex-wrap items-center justify-between gap-4 mt-4"ip>',
                    buttons: [
                        {
                            extend: 'copy',
                            text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg> Copy',
                            className: 'buttons-copy',
                            exportOptions: { 
                                columns: function(idx) {
                                    return noExportIndices.indexOf(idx) === -1;
                                }
                            }
                        },
                        {
                            extend: 'csv',
                            text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> CSV',
                            className: 'buttons-csv',
                            exportOptions: { 
                                columns: function(idx) {
                                    return noExportIndices.indexOf(idx) === -1;
                                }
                            }
                        },
                        {
                            extend: 'excel',
                            text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> Excel',
                            className: 'buttons-excel',
                            exportOptions: { 
                                columns: function(idx) {
                                    return noExportIndices.indexOf(idx) === -1;
                                }
                            }
                        },
                        {
                            extend: 'pdf',
                            text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg> PDF',
                            className: 'buttons-pdf',
                            orientation: 'landscape',
                            pageSize: 'A4',
                            exportOptions: { 
                                columns: function(idx) {
                                    return noExportIndices.indexOf(idx) === -1;
                                }
                            }
                        },
                        {
                            extend: 'print',
                            text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg> Print',
                            className: 'buttons-print',
                            exportOptions: { 
                                columns: function(idx) {
                                    return noExportIndices.indexOf(idx) === -1;
                                }
                            }
                        },
                        {
                            extend: 'collection',
                            text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg> Kolom',
                            className: 'buttons-colvis',
                            buttons: colvisButtons
                        }
                    ],
                    language: {
                        decimal: ",",
                        emptyTable: "Tidak ada data yang tersedia",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 dari 0 data",
                        infoFiltered: "(filter dari _MAX_ total data)",
                        thousands: ".",
                        lengthMenu: "Tampilkan _MENU_ data",
                        loadingRecords: "Memuat...",
                        processing: "Memproses...",
                        search: "Cari:",
                        zeroRecords: "Data tidak ditemukan",
                        paginate: {
                            first: "<<",
                            last: ">>",
                            next: ">",
                            previous: "<"
                        },
                        aria: {
                            sortAscending: ": urutkan A-Z",
                            sortDescending: ": urutkan Z-A"
                        },
                        buttons: {
                            copy: "Copy",
                            csv: "CSV",
                            excel: "Excel",
                            pdf: "PDF",
                            print: "Print",
                            colvis: "Kolom"
                        }
                    },
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                    order: [],
                    processing: true, // Show processing indicator
                    autoWidth: false,
                    columnDefs: [],
                    initComplete: function(settings, json) {
                        // Hide loading overlay when DataTables is ready
                        try {
                            const loadingOverlay = document.getElementById('loadingOverlay');
                            if (loadingOverlay) {
                                setTimeout(function() {
                                    loadingOverlay.classList.add('hidden');
                                    document.body.style.overflow = '';
                                }, 300);
                            }
                        } catch (e) {
                            console.warn('Error hiding loading overlay:', e);
                        }
                        try {
                            var api = this.api();
                            var wrapper = $(api.table().container());
                            
                            // Create top scrollbar only if data exists
                            var scrollBody = wrapper.find('.dataTables_scrollBody');
                            var topScroll = wrapper.find('.datatable-scroll-top');
                            
                            if (scrollBody.length && topScroll.length && hasData) {
                                var scrollWidth = scrollBody.find('table').width();
                                if (scrollWidth > 0) {
                                    topScroll.html('<div class="datatable-scroll-top-inner" style="width:' + scrollWidth + 'px;"></div>');
                                    
                                    // Sync scroll positions
                                    topScroll.on('scroll', function() {
                                        scrollBody.scrollLeft($(this).scrollLeft());
                                    });
                                    scrollBody.on('scroll', function() {
                                        topScroll.scrollLeft($(this).scrollLeft());
                                    });
                                }
                            }
                            
                            // Apply column search on input only if has data
                            if (hasData) {
                                table.find('.column-filter').on('keyup change clear', function() {
                                    var colIndex = $(this).data('index');
                                    if (api.column(colIndex).search() !== this.value) {
                                        api.column(colIndex).search(this.value).draw();
                                    }
                                });
                            }
                        } catch (e) {
                            console.warn('Error in DataTables initComplete:', e);
                        }
                    },
                    drawCallback: function() {
                        try {
                            // Update top scroll width on redraw
                            var api = this.api();
                            var wrapper = $(api.table().container());
                            var scrollBody = wrapper.find('.dataTables_scrollBody');
                            var topScroll = wrapper.find('.datatable-scroll-top');
                            
                            if (scrollBody.length && topScroll.length) {
                                var scrollWidth = scrollBody.find('table').width();
                                if (scrollWidth > 0) {
                                    topScroll.find('.datatable-scroll-top-inner').css('width', scrollWidth + 'px');
                                }
                            }
                            
                            // Hide loading overlay after draw
                            const loadingOverlay = document.getElementById('loadingOverlay');
                            if (loadingOverlay && !loadingOverlay.classList.contains('hidden')) {
                                setTimeout(function() {
                                    loadingOverlay.classList.add('hidden');
                                    document.body.style.overflow = '';
                                }, 200);
                            }
                        } catch (e) {
                            console.warn('Error in DataTables drawCallback:', e);
                        }
                    }
                });
                } catch (e) {
                    // Suppress DataTables column count warnings
                    if (e.message && (e.message.includes('Incorrect column count') || e.message.includes('column count'))) {
                        // Remove column-search row if exists
                        table.find('thead tr.column-search').remove();
                        // Try to reinitialize without column search
                        try {
                            table.DataTable({
                                deferRender: true,
                                scrollX: true,
                                autoWidth: false,
                                processing: true,
                                pageLength: 25,
                                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]]
                            });
                        } catch (e2) {
                            // Silently ignore if still fails
                        }
                    } else {
                        console.error('Error initializing DataTable:', e);
                        // If DataTables fails, at least hide error messages
                        table.closest('.overflow-x-auto, .p-4, .md\\:p-6').css('display', 'block');
                    }
                }
            });
        });

        // Sidebar toggle functionality
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('sidebar-collapsed');
            
            // Toggle overlay for mobile
            if (window.innerWidth < 768) {
                overlay.classList.toggle('active');
            }
            
            // Save state to localStorage (only for desktop)
            if (window.innerWidth >= 768) {
                const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
                localStorage.setItem('sidebarCollapsed', isCollapsed);
            }
        }

        // Restore sidebar state on page load
        document.addEventListener('DOMContentLoaded', function() {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            // Always collapse on mobile
            if (window.innerWidth < 768) {
                sidebar.classList.add('sidebar-collapsed');
                overlay.classList.remove('active');
            } else if (isCollapsed) {
                sidebar.classList.add('sidebar-collapsed');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (window.innerWidth < 768) {
                // Mobile: always start collapsed
                sidebar.classList.add('sidebar-collapsed');
                overlay.classList.remove('active');
            } else {
                // Desktop: restore saved state
                const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                if (isCollapsed) {
                    sidebar.classList.add('sidebar-collapsed');
                } else {
                    sidebar.classList.remove('sidebar-collapsed');
                }
                overlay.classList.remove('active');
            }
        });
    </script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof ClassicEditor === 'undefined') return;

            const textareas = document.querySelectorAll('textarea:not(.no-wysiwyg):not([name="email_addresses"])');
            textareas.forEach(function(textarea) {
                if (textarea.dataset.ckeditorInitialized) return;
                textarea.dataset.ckeditorInitialized = 'true';

                ClassicEditor
                    .create(textarea, {
                        toolbar: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', 'link', '|',
                            'bulletedList', 'numberedList', '|',
                            'alignment', 'blockQuote', 'insertTable', '|',
                            'undo', 'redo'
                        ]
                    })
                    .then(function(editor) {
                        const form = textarea.closest('form');
                        if (form) {
                            form.addEventListener('submit', function() {
                                textarea.value = editor.getData();
                            });
                        }
                        editor.model.document.on('change:data', function() {
                            textarea.value = editor.getData();
                        });
                    })
                    .catch(function(error) {
                        console.error('CKEditor init error on', textarea, error);
                    });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>











