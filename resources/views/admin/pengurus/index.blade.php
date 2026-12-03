@extends('layouts.admin')

@section('page-title', 'Data Pengurus')

@section('content')
<!-- Pengurus Table -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Pengurus ({{ $penguruses->count() }})</h3>
        <a href="{{ route('admin.pengurus.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Pengurus
        </a>
    </div>
    <div class="overflow-x-auto p-4 md:p-6">
        <table class="w-full datatable stripe hover">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Urutan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jabatan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Gelar</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanda Tangan</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase no-export no-search">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($penguruses as $pengurus)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-3 align-top">
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $pengurus->urutan }}
                        </div>
                    </td>
                    <td class="px-4 py-3 align-top">
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $pengurus->nama }}
                        </div>
                    </td>
                    <td class="px-4 py-3 align-top">
                        <div class="text-sm text-gray-900 dark:text-white">
                            {{ $pengurus->jabatan }}
                        </div>
                    </td>
                    <td class="px-4 py-3 align-top">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            @if($pengurus->gelar_depan || $pengurus->gelar_belakang)
                                {{ $pengurus->gelar_depan ?? '' }} {{ $pengurus->gelar_belakang ?? '' }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center align-top">
                        @if($pengurus->ttd_image)
                            <img src="{{ asset($pengurus->ttd_image) }}" alt="TTD" class="h-12 mx-auto object-contain" onerror="this.style.display='none'">
                        @else
                            <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center align-top">
                        @if($pengurus->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center align-top">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('admin.pengurus.edit', ['penguru' => $pengurus->id]) }}" class="inline-flex items-center justify-center w-8 h-8 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('admin.pengurus.destroy', ['penguru' => $pengurus->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengurus ini?');" class="inline">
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
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                        Belum ada data pengurus. <a href="{{ route('admin.pengurus.create') }}" class="text-indigo-600 hover:text-indigo-800">Tambah pengurus pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
