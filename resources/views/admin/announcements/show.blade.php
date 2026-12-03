@extends('layouts.admin')

@section('page-title', 'Detail Pengumuman')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Pengumuman</h3>
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.announcements.edit', $announcement->id_news) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                Kembali
            </a>
        </div>
    </div>
    <div class="p-4 md:p-6">
        <div class="space-y-6">
            <!-- Image -->
            @if($announcement->image_news)
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gambar</label>
                    @if(strpos($announcement->image_news, 'http') === 0)
                        <img src="{{ $announcement->image_news }}" alt="Gambar Pengumuman" class="max-w-full h-auto rounded-lg border border-gray-300 dark:border-gray-600">
                    @else
                        <img src="{{ asset('storage/' . $announcement->image_news) }}" alt="Gambar Pengumuman" class="max-w-full h-auto rounded-lg border border-gray-300 dark:border-gray-600">
                    @endif
                </div>
            @endif

            <!-- Title -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul</label>
                <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $announcement->judul_news ?? 'Tanpa Judul' }}</p>
            </div>

            <!-- Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Publikasi</label>
                <p class="text-gray-900 dark:text-white">
                    @if($announcement->date_news)
                        {{ \Carbon\Carbon::parse($announcement->date_news)->format('d F Y') }}
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </p>
            </div>

            <!-- Content -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Isi Pengumuman</label>
                <div class="prose prose-lg dark:prose-invert max-w-none bg-gray-50 dark:bg-gray-700 p-4 rounded-lg leading-relaxed text-gray-800 dark:text-gray-200">
                    {!! nl2br(e($announcement->isi_news ?? 'Tidak ada isi')) !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
