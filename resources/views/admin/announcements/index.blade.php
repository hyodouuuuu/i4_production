@extends('layouts.admin')

@section('page-title', 'Data Pengumuman')

@section('content')
<!-- Announcements Table -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Pengumuman ({{ $announcements->count() }})</h3>
        <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Pengumuman
        </a>
    </div>
    <div class="overflow-x-auto p-4 md:p-6">
        <table class="w-full datatable stripe hover">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Gambar</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Konten</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase no-export no-search">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($announcements as $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-3 align-top">
                        @if($item->image_news)
                            @if(strpos($item->image_news, 'http') === 0)
                                <img src="{{ $item->image_news }}" alt="Gambar" class="w-20 h-20 object-cover rounded-lg" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            @else
                                <img src="{{ asset('storage/' . $item->image_news) }}" alt="Gambar" class="w-20 h-20 object-cover rounded-lg" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            @endif
                        @endif
                        <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-indigo-600 rounded-lg flex items-center justify-center {{ $item->image_news ? 'hidden' : '' }}" style="{{ $item->image_news ? 'display: none;' : '' }}">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                            </svg>
                        </div>
                    </td>
                    <td class="px-4 py-3 align-top">
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">
                            <a href="{{ route('admin.announcements.show', $item->id_news) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                {{ $item->judul_news ?? 'Tanpa Judul' }}
                            </a>
                        </div>
                    </td>
                    <td class="px-4 py-3 align-top">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            {{ Str::limit(strip_tags($item->isi_news ?? ''), 120) }}
                        </div>
                    </td>
                    <td class="px-4 py-3 align-top whitespace-nowrap">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            @if($item->date_news)
                                {{ \Carbon\Carbon::parse($item->date_news)->format('d M Y') }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center align-top whitespace-nowrap">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('admin.announcements.show', $item->id_news) }}" class="inline-flex items-center justify-center w-8 h-8 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors" title="Lihat">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            <a href="{{ route('admin.announcements.edit', $item->id_news) }}" class="inline-flex items-center justify-center w-8 h-8 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('admin.announcements.destroy', $item->id_news) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                        Belum ada pengumuman. <a href="{{ route('admin.announcements.create') }}" class="text-indigo-600 hover:text-indigo-800">Tambah pengumuman pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
