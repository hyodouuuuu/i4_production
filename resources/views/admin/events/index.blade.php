@extends('layouts.admin')

@section('page-title', 'Kelola Event & Webinar')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Daftar Acara & Webinar I4</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola kegiatan I-4 Talks, Simposium Internasional, dan Visiting Scholar Program.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition-colors shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Event Baru
        </a>
    </div>

    @if(session('success'))
    <div class="p-4 m-4 bg-green-50 text-green-700 border border-green-200 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto p-4 md:p-6">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3">Kategori & Judul</th>
                    <th class="px-4 py-3">Tanggal & Waktu</th>
                    <th class="px-4 py-3">Tipe & Lokasi</th>
                    <th class="px-4 py-3 text-center">Pendaftar</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($events as $event)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="px-4 py-3">
                        <span class="inline-block px-2.5 py-0.5 text-xs font-semibold text-red-800 bg-red-100 dark:bg-red-900/30 dark:text-red-300 rounded-full mb-1">
                            {{ $event->category_label }}
                        </span>
                        <div class="font-bold text-gray-900 dark:text-white">{{ $event->title }}</div>
                        @if($event->speaker_name)
                        <div class="text-xs text-gray-500">Narasumber: {{ $event->speaker_name }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="font-medium text-gray-900 dark:text-white">{{ $event->event_date->isoFormat('D MMMM YYYY') }}</div>
                        @if($event->start_time)
                        <div class="text-xs text-gray-500">{{ substr($event->start_time, 0, 5) }} WIB</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="capitalize font-semibold text-gray-700 dark:text-gray-300">{{ $event->location_type }}</span>
                    </td>
                    <td class="px-4 py-3 text-center font-bold text-gray-900 dark:text-white">
                        {{ $event->registrations_count }}
                        @if($event->quota)
                        <span class="text-xs text-gray-400 font-normal">/ {{ $event->quota }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        @if($event->is_active)
                        <span class="px-2 py-1 text-xs font-bold text-green-700 bg-green-100 rounded-full">Aktif</span>
                        @else
                        <span class="px-2 py-1 text-xs font-bold text-gray-600 bg-gray-100 rounded-full">Selesai/Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener" class="px-3 py-1.5 bg-gray-600 hover:bg-gray-700 text-white rounded text-xs font-semibold">
                                Pratinjau / Link
                            </a>
                            <a href="{{ route('admin.events.registrations', $event->id_event) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-semibold" title="Kelola Pendaftar & Sertifikat">
                                Peserta ({{ $event->registrations_count }})
                            </a>
                            <a href="{{ route('admin.events.edit', $event->id_event) }}" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded text-xs font-semibold">
                                Edit
                            </a>
                            <form action="{{ route('admin.events.destroy', $event->id_event) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus event ini?" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded text-xs font-semibold">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada acara yang ditambahkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
        {{ $events->links() }}
    </div>
</div>
@endsection
