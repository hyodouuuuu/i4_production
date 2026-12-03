@extends('layouts.admin')

@section('page-title', 'Broadcast Messages')

@section('content')
<!-- Filter and Search Bar -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm mb-6 p-4">
    <form method="GET" action="{{ route('admin.broadcast.index') }}" class="flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[200px]">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari judul atau subject..." 
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
            >
        </div>
        <div>
            <select 
                name="status" 
                class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white"
            >
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Terkirim</option>
                <option value="sending" {{ request('status') === 'sending' ? 'selected' : '' }}>Sedang Dikirim</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal</option>
            </select>
        </div>
        <div>
            <select 
                name="send_type" 
                class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white"
            >
                <option value="">Semua Tipe</option>
                <option value="all" {{ request('send_type') === 'all' ? 'selected' : '' }}>Semua Anggota</option>
                <option value="single" {{ request('send_type') === 'single' ? 'selected' : '' }}>Single User</option>
                <option value="selected" {{ request('send_type') === 'selected' ? 'selected' : '' }}>User Terpilih</option>
                <option value="kawasan" {{ request('send_type') === 'kawasan' ? 'selected' : '' }}>Kawasan</option>
                <option value="negara" {{ request('send_type') === 'negara' ? 'selected' : '' }}>Negara</option>
                <option value="klaster" {{ request('send_type') === 'klaster' ? 'selected' : '' }}>Klaster</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Filter
            </button>
            <a href="{{ route('admin.broadcast.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Create Button -->
<div class="mb-6">
    <a href="{{ route('admin.broadcast.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Buat Broadcast Baru
    </a>
</div>

<!-- Broadcast Messages Table -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Daftar Broadcast Messages ({{ $broadcasts->total() }})
        </h3>
    </div>
    <div class="overflow-x-auto p-4 md:p-6">
        @if($broadcasts->count() > 0)
            <table class="w-full datatable stripe hover" id="broadcastTable">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Judul</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Subject</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tipe</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Penerima</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Dibuat</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($broadcasts as $broadcast)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-3 py-4">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $broadcast->title }}</div>
                            </td>
                            <td class="px-3 py-4">
                                <div class="text-sm text-gray-900 dark:text-white">{{ Str::limit($broadcast->subject, 50) }}</div>
                            </td>
                            <td class="px-3 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($broadcast->send_type === 'all') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                    @elseif($broadcast->send_type === 'single') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                    @elseif($broadcast->send_type === 'selected') bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200
                                    @elseif($broadcast->send_type === 'kawasan') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                    @elseif($broadcast->send_type === 'negara') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                    @else bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200
                                    @endif">
                                    @if($broadcast->send_type === 'all') Semua
                                    @elseif($broadcast->send_type === 'single') Single
                                    @elseif($broadcast->send_type === 'selected') Terpilih
                                    @elseif($broadcast->send_type === 'kawasan') Kawasan
                                    @elseif($broadcast->send_type === 'negara') Negara
                                    @else Klaster
                                    @endif
                                </span>
                            </td>
                            <td class="px-3 py-4">
                                <div class="text-sm text-gray-900 dark:text-white">
                                    {{ number_format($broadcast->total_sent) }} / {{ number_format($broadcast->total_recipients) }}
                                </div>
                            </td>
                            <td class="px-3 py-4">
                                @if($broadcast->status === 'sent')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Terkirim
                                    </span>
                                @elseif($broadcast->status === 'draft')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                        Draft
                                    </span>
                                @elseif($broadcast->status === 'sending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        Mengirim
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                        Gagal
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-4">
                                <div class="text-sm text-gray-900 dark:text-white">
                                    {{ $broadcast->created_at->format('d M Y H:i') }}
                                </div>
                                @if($broadcast->creator)
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        oleh {{ $broadcast->creator->name }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-3 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a 
                                        href="{{ route('admin.broadcast.show', $broadcast->id) }}" 
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-indigo-700 bg-indigo-100 rounded hover:bg-indigo-200 dark:bg-indigo-900 dark:text-indigo-200"
                                        title="Detail"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    @if($broadcast->status === 'draft')
                                        <a 
                                            href="{{ route('admin.broadcast.edit', $broadcast->id) }}" 
                                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-100 rounded hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-200"
                                            title="Edit"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                        <form 
                                            action="{{ route('admin.broadcast.send', $broadcast) }}" 
                                            method="POST" 
                                            class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin mengirim broadcast ini?')"
                                        >
                                            @csrf
                                            <button 
                                                type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-green-700 bg-green-100 rounded hover:bg-green-200 dark:bg-green-900 dark:text-green-200"
                                                title="Kirim"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                    <form 
                                        action="{{ route('admin.broadcast.destroy', $broadcast->id) }}" 
                                        method="POST" 
                                        class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus broadcast ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-100 rounded hover:bg-red-200 dark:bg-red-900 dark:text-red-200"
                                            title="Hapus"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $broadcasts->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Tidak ada broadcast messages</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Mulai dengan membuat broadcast message baru.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.broadcast.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        Buat Broadcast Baru
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
