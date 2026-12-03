@extends('layouts.member')

@section('page-title', 'Inbox')

@section('content')
<!-- Header -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Inbox</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">
            @if($unreadCount > 0)
                <span class="text-red-600 dark:text-red-400 font-medium">{{ $unreadCount }} pesan belum dibaca</span>
            @else
                Semua pesan telah dibaca
            @endif
        </p>
    </div>
    <div class="flex gap-2">
        @if($unreadCount > 0)
            <form action="{{ route('member.inbox.read', 'all') }}" method="POST" id="markAllReadForm" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
    <div class="flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        {{ session('success') }}
    </div>
</div>
@endif

<!-- Messages List -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="overflow-hidden">
        @if($messages->count() > 0)
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($messages as $message)
                <div class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition {{ !$message->is_read ? 'bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500' : '' }}" data-message-unread="{{ !$message->is_read ? $message->id : '' }}">
                    <div class="flex items-start gap-4">
                        <!-- Status Indicator -->
                        <div class="flex-shrink-0 mt-1">
                            @if(!$message->is_read)
                                <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                            @else
                                <div class="w-3 h-3 bg-gray-300 dark:bg-gray-600 rounded-full"></div>
                            @endif
                        </div>
                        
                        <!-- Message Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                            {{ $message->subject }}
                                        </h3>
                                        @if(!$message->is_read)
                                            <span class="px-2 py-0.5 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 text-xs font-medium rounded-full">
                                                Baru
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400 mb-3">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <span class="font-medium">{{ $message->from_name }}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                            <a href="mailto:{{ $message->from_email }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                                {{ $message->from_email }}
                                            </a>
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($message->created_at)->format('d M Y, H:i') }}
                                        </div>
                                    </div>
                                    
                                    <!-- Message Preview -->
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-4">
                                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ Str::limit($message->message, 200) }}</p>
                                    </div>
                                    
                                    <!-- Full Message (Hidden by default) -->
                                    <div id="message-{{ $message->id }}-full" class="hidden mb-4">
                                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $message->message }}</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Actions -->
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" 
                                                onclick="toggleMessage({{ $message->id }})"
                                                class="inline-flex items-center px-3 py-1.5 text-sm bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-500 transition">
                                            <svg id="icon-{{ $message->id }}-expand" class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                            <svg id="icon-{{ $message->id }}-collapse" class="w-4 h-4 mr-1 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                            </svg>
                                            <span id="text-{{ $message->id }}">Lihat Lengkap</span>
                                        </button>
                                        
                                        @if($message->is_read)
                                            <form action="{{ route('member.inbox.unread', $message->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300 rounded-lg hover:bg-yellow-200 dark:hover:bg-yellow-900/50 transition">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    Tandai Belum Dibaca
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('member.inbox.read', $message->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-lg hover:bg-green-200 dark:hover:bg-green-900/50 transition">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Tandai Dibaca
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <form action="{{ route('member.inbox.delete', $message->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-lg hover:bg-red-200 dark:hover:bg-red-900/50 transition">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                        
                                        <a href="mailto:{{ $message->from_email }}?subject=Re: {{ urlencode($message->subject) }}" 
                                           class="inline-flex items-center px-3 py-1.5 text-sm bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 rounded-lg hover:bg-indigo-200 dark:hover:bg-indigo-900/50 transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                            Balas
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="p-6 border-t border-gray-200 dark:border-gray-700">
                {{ $messages->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Tidak ada pesan</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-4">Belum ada pesan yang masuk ke inbox Anda</p>
                <a href="{{ route('member.search') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Cari Anggota
                </a>
            </div>
        @endif
    </div>
</div>

<script>
function toggleMessage(id) {
    const fullMessage = document.getElementById('message-' + id + '-full');
    const expandIcon = document.getElementById('icon-' + id + '-expand');
    const collapseIcon = document.getElementById('icon-' + id + '-collapse');
    const text = document.getElementById('text-' + id);
    
    if (fullMessage.classList.contains('hidden')) {
        fullMessage.classList.remove('hidden');
        expandIcon.classList.add('hidden');
        collapseIcon.classList.remove('hidden');
        text.textContent = 'Sembunyikan';
    } else {
        fullMessage.classList.add('hidden');
        expandIcon.classList.remove('hidden');
        collapseIcon.classList.add('hidden');
        text.textContent = 'Lihat Lengkap';
    }
}

// Mark all as read form submission
document.getElementById('markAllReadForm')?.addEventListener('submit', function(e) {
    if (!confirm('Tandai semua pesan sebagai sudah dibaca?')) {
        e.preventDefault();
    }
});
</script>
@endsection
