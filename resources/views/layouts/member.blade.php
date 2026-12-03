<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="icon" type="image/png" href="{{ asset('images/logoi4.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logoi4.png') }}">
    @include('partials.asset-bundle')
    <style>
        html,
        body {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .member-layout-shell {
            display: flex;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
        }

        .member-layout-sidebar {
            position: relative;
            flex: 0 0 16rem;
            width: 16rem;
            height: 100%;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .member-layout-main {
            display: flex;
            flex: 1 1 0%;
            flex-direction: column;
            min-width: 0;
            min-height: 0;
            overflow: hidden;
        }

        .member-layout-content {
            flex: 1 1 0%;
            min-width: 0;
            min-height: 0;
            overflow: auto;
            overscroll-behavior: contain;
            padding: 2rem;
        }

        .member-sidebar-toggle,
        .member-sidebar-overlay {
            display: none;
        }

        .member-topbar {
            flex: 0 0 auto;
        }

        .member-topbar-inner,
        .member-topbar-heading,
        .member-topbar-user {
            min-width: 0;
        }

        .member-topbar-inner {
            padding: 1rem 2rem;
        }

        .member-topbar-heading {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .member-topbar-title {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .member-topbar-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        @media (max-width: 767px) {
            .member-layout-sidebar {
                position: fixed;
                z-index: 1001;
                top: 0;
                bottom: 0;
                left: 0;
                width: min(18rem, 88vw);
                height: 100vh;
                height: 100dvh;
                flex-basis: auto;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
            }

            .member-layout-sidebar.is-open {
                transform: translateX(0);
            }

            .member-sidebar-overlay.is-open {
                position: fixed;
                z-index: 1000;
                inset: 0;
                display: block;
                border: 0;
                background: rgba(0, 0, 0, 0.5);
            }

            .member-layout-main {
                width: 100%;
                flex: 1 1 auto;
            }

            .member-layout-content {
                padding: 1rem;
            }

            .member-topbar-inner {
                padding: 0.75rem 1rem;
                gap: 0.5rem;
            }

            .member-topbar-heading {
                gap: 0.5rem;
            }

            .member-topbar-heading > * + * {
                margin-left: 0;
            }

            .member-topbar-title {
                font-size: 1rem;
            }

            .member-topbar-logo {
                width: 2rem;
                height: 2rem;
                margin-right: 0;
            }

            .member-topbar-user {
                flex: 0 0 auto;
            }

            .member-user-name {
                display: none;
            }

            .member-sidebar-toggle {
                display: inline-flex;
                flex: 0 0 2.5rem;
                align-items: center;
                justify-content: center;
                width: 2.5rem;
                height: 2.5rem;
                padding: 0;
                border: 0;
                border-radius: 0.5rem;
                background: #f3f4f6;
                color: #111827;
            }
        }

        @media (max-width: 380px) {
            .member-topbar-logo {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .member-layout-sidebar {
                transition: none;
            }
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="flex h-screen min-h-0 overflow-hidden member-layout-shell">
        <!-- Sidebar -->
        <aside id="member-sidebar" class="w-64 h-full min-h-0 !bg-black bg-black text-white flex-shrink-0 overflow-y-auto member-layout-sidebar" style="background:#000 !important;">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-white">Member</h1>
                <p class="text-zinc-400 text-sm">Dashboard</p>
            </div>
            
            <nav class="mt-6">
                <a href="{{ route('member.dashboard') }}" class="flex items-center px-6 py-3 text-white hover:bg-zinc-900 {{ request()->routeIs('member.dashboard') ? 'bg-zinc-900 border-l-4 border-red-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('forum.index') }}" class="flex items-center px-6 py-3 text-white hover:bg-zinc-900 {{ request()->routeIs('forum.*') ? 'bg-zinc-900 border-l-4 border-red-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8M8 14h5m-9 6 2.5-3H19a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v9a2 2 0 001 2h1v3z"></path></svg>
                    Forum
                </a>
                <a href="{{ route('member.profile') }}" class="flex items-center px-6 py-3 text-white hover:bg-zinc-900 {{ request()->routeIs('member.profile') ? 'bg-zinc-900 border-l-4 border-red-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Profil Saya
                </a>
                <a href="{{ route('member.repro.index') }}" class="flex items-center px-6 py-3 text-white hover:bg-zinc-900 {{ request()->routeIs('member.repro.*') ? 'bg-zinc-900 border-l-4 border-red-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    REPRO
                </a>
                <a href="{{ route('member.papers.index') }}" class="flex items-center px-6 py-3 text-white hover:bg-zinc-900 {{ request()->routeIs('member.papers.*') ? 'bg-zinc-900 border-l-4 border-red-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2zm7 0v5h5M9 13h6m-6 4h6"></path></svg>
                    Paper Submission
                </a>
                <a href="{{ route('member.search') }}" class="flex items-center px-6 py-3 text-white hover:bg-zinc-900 {{ request()->routeIs('member.search') ? 'bg-zinc-900 border-l-4 border-red-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Pencarian Anggota
                </a>
                <a href="{{ route('member.inbox') }}" class="flex items-center px-6 py-3 text-white hover:bg-zinc-900 {{ request()->routeIs('member.inbox') ? 'bg-zinc-900 border-l-4 border-red-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Inbox
                    @php
                        $unreadCount = \App\Models\Message::where('to_username', auth()->user()->username)
                            ->where('is_read', false)
                            ->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs font-bold rounded-full px-2 py-1 min-w-[20px] text-center">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
                
                @if(auth()->user()->isKoordinatorKlaster())
                <div class="border-t border-zinc-700 my-4"></div>
                <p class="px-6 text-xs text-zinc-500 uppercase tracking-wider">Koordinator</p>
                <a href="{{ route('klaster-coordinator.dashboard') }}" class="flex items-center px-6 py-3 text-white hover:bg-zinc-900 {{ request()->routeIs('klaster-coordinator.*') ? 'bg-zinc-900 border-l-4 border-red-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Dashboard Klaster
                </a>
                @endif

                @if(auth()->user()->isAdmin())
                <div class="border-t border-zinc-700 my-4"></div>
                <p class="px-6 text-xs text-zinc-500 uppercase tracking-wider">Admin</p>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 text-white hover:bg-zinc-900">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Admin Panel
                </a>
                @endif
            </nav>
            
            <div class="absolute bottom-0 w-64 p-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full text-gray-400 hover:text-white transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>
        <button id="member-sidebar-overlay" class="member-sidebar-overlay" type="button" aria-label="Tutup menu"></button>

        <!-- Main Content -->
        <main class="flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden member-layout-main">
            <!-- Top Bar -->
            <header class="flex-shrink-0 bg-white dark:bg-gray-800 shadow-sm member-topbar">
                <div class="flex items-center justify-between px-8 py-4 member-topbar-inner">
                    <div class="flex items-center member-topbar-heading">
                        <button id="member-sidebar-toggle" class="member-sidebar-toggle" type="button" aria-label="Buka menu" aria-controls="member-sidebar" aria-expanded="false">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h16" stroke-width="2" stroke-linecap="round"></path>
                            </svg>
                        </button>
                        <img src="{{ asset('images/logoi4.png') }}" alt="I4 Logo" class="h-10 mr-3 member-topbar-logo" onerror="this.style.display='none'">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-white member-topbar-title">@yield('page-title', 'Dashboard')</h2>
                    </div>
                    <div class="flex items-center gap-3 member-topbar-user">
                        @if(auth()->user()->member && auth()->user()->member->foto_profil)
                            <img src="{{ asset('storage/foto_profil/' . auth()->user()->member->foto_profil) }}"
                                 alt="Foto Profil"
                                 class="w-9 h-9 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-9 h-9 rounded-full bg-red-700 hidden items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @else
                            <div class="w-9 h-9 rounded-full bg-red-700 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="text-gray-700 dark:text-gray-300 text-sm font-medium truncate member-user-name">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="min-h-0 flex-1 overflow-y-auto p-8 member-layout-content">
                @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

<script>
(function() {
    const sidebar = document.getElementById('member-sidebar');
    const toggle = document.getElementById('member-sidebar-toggle');
    const overlay = document.getElementById('member-sidebar-overlay');

    if (!sidebar || !toggle || !overlay) return;

    function setSidebarOpen(isOpen) {
        sidebar.classList.toggle('is-open', isOpen);
        overlay.classList.toggle('is-open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        sidebar.setAttribute('aria-hidden', String(!isOpen && window.matchMedia('(max-width: 767px)').matches));
    }

    toggle.addEventListener('click', function() {
        setSidebarOpen(!sidebar.classList.contains('is-open'));
    });

    overlay.addEventListener('click', function() {
        setSidebarOpen(false);
        toggle.focus();
    });

    sidebar.querySelectorAll('a').forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.matchMedia('(max-width: 767px)').matches) setSidebarOpen(false);
        });
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
            setSidebarOpen(false);
            toggle.focus();
        }
    });

    window.addEventListener('resize', function() {
        if (!window.matchMedia('(max-width: 767px)').matches) setSidebarOpen(false);
    });

    setSidebarOpen(false);
})();
</script>

<!-- Push Notification Script -->
<script>
(function() {
    let lastUnreadCount = 0;
    let lastMessageId = null;
    let notificationPermission = 'default';

    // Request notification permission on page load
    if ('Notification' in window) {
        Notification.requestPermission().then(function(permission) {
            notificationPermission = permission;
            if (permission === 'granted') {
                console.log('Notification permission granted');
            }
        });
    }

    // Register service worker for web push (if supported)
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js')
            .then(function(registration) {
                console.log('Service Worker registered:', registration);
            })
            .catch(function(error) {
                console.log('Service Worker registration failed:', error);
            });
    }

    // Function to show browser notification
    function showNotification(title, body, messageId) {
        if (notificationPermission !== 'granted') {
            return;
        }

        const options = {
            body: body,
            icon: '{{ asset("images/logoi4.png") }}',
            badge: '{{ asset("images/logoi4.png") }}',
            tag: 'inbox-' + messageId,
            requireInteraction: false,
            vibrate: [200, 100, 200],
            data: {
                url: '{{ route("member.inbox") }}',
                messageId: messageId
            }
        };

        const notification = new Notification(title, options);

        notification.onclick = function(event) {
            event.preventDefault();
            window.focus();
            window.location.href = '{{ route("member.inbox") }}';
            notification.close();
        };
    }

    // Function to check for new messages
    function checkUnreadMessages() {
        fetch('{{ route("member.inbox.check-unread") }}', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Error checking unread messages:', data.error);
                return;
            }

            const currentUnreadCount = data.unread_count || 0;
            const latestMessage = data.latest_message;

            // If unread count increased, show notification
            if (currentUnreadCount > lastUnreadCount && latestMessage) {
                // Only show notification if it's a new message (different ID)
                if (latestMessage.id !== lastMessageId) {
                    const title = 'Pesan Baru dari ' + latestMessage.from_name;
                    const body = latestMessage.subject;
                    
                    showNotification(title, body, latestMessage.id);
                    
                    // Update badge in sidebar if element exists
                    const inboxBadge = document.querySelector('a[href="{{ route("member.inbox") }}"] .bg-red-500');
                    if (inboxBadge) {
                        inboxBadge.textContent = currentUnreadCount;
                    } else {
                        // Create badge if it doesn't exist
                        const inboxLink = document.querySelector('a[href="{{ route("member.inbox") }}"]');
                        if (inboxLink) {
                            const badge = document.createElement('span');
                            badge.className = 'ml-auto bg-red-500 text-white text-xs font-bold rounded-full px-2 py-1 min-w-[20px] text-center';
                            badge.textContent = currentUnreadCount;
                            inboxLink.appendChild(badge);
                        }
                    }
                }
            }

            lastUnreadCount = currentUnreadCount;
            lastMessageId = latestMessage ? latestMessage.id : null;
        })
        .catch(error => {
            console.error('Error checking unread messages:', error);
        });
    }

    // Check immediately on page load
    checkUnreadMessages();

    // Check every 30 seconds (adjust interval as needed)
    setInterval(checkUnreadMessages, 30000);

    // Check when tab becomes visible (if user switches back to tab)
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            checkUnreadMessages();
        }
    });

    // Check on focus
    window.addEventListener('focus', checkUnreadMessages);
})();
</script>
@yield('scripts')
</body>
</html>





