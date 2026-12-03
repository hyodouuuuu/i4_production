@extends('layouts.admin')

@section('page-title', 'Edit Event')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Edit Acara: {{ $event->title }}</h3>
            <p class="text-sm text-gray-500">Perbarui data acara dan pengaturan e-Sertifikat.</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-lg text-sm">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.events.update', $event->id_event) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul Acara *</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori Acara *</label>
                <select name="category" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
                    <option value="i4_talks" {{ old('category', $event->category) == 'i4_talks' ? 'selected' : '' }}>I-4 Talks</option>
                    <option value="symposium" {{ old('category', $event->category) == 'symposium' ? 'selected' : '' }}>Simposium Internasional</option>
                    <option value="visiting_scholar" {{ old('category', $event->category) == 'visiting_scholar' ? 'selected' : '' }}>Visiting Scholar Program</option>
                    <option value="other" {{ old('category', $event->category) == 'other' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Acara *</label>
                <input type="date" name="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Waktu Mulai</label>
                <input type="time" name="start_time" value="{{ old('start_time', $event->start_time) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Waktu Selesai</label>
                <input type="time" name="end_time" value="{{ old('end_time', $event->end_time) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tipe Lokasi *</label>
                <select name="location_type" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
                    <option value="online" {{ old('location_type', $event->location_type) == 'online' ? 'selected' : '' }}>Online (Zoom / GMeet)</option>
                    <option value="offline" {{ old('location_type', $event->location_type) == 'offline' ? 'selected' : '' }}>Offline (Tatap Muka)</option>
                    <option value="hybrid" {{ old('location_type', $event->location_type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kuota Peserta</label>
                <input type="number" name="quota" value="{{ old('quota', $event->quota) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status Publikasi *</label>
                <select name="is_active" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
                    <option value="1" {{ old('is_active', $event->is_active) == 1 ? 'selected' : '' }}>Aktif (Tayang Publik)</option>
                    <option value="0" {{ old('is_active', $event->is_active) == 0 ? 'selected' : '' }}>Nonaktif / Selesai</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Link Lokasi / Zoom Link</label>
                <input type="text" name="location_link" value="{{ old('location_link', $event->location_link) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Pembicara</label>
                <input type="text" name="speaker_name" value="{{ old('speaker_name', $event->speaker_name) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gelar / Jabatan Pembicara</label>
                <input type="text" name="speaker_title" value="{{ old('speaker_title', $event->speaker_title) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Institusi Pembicara</label>
                <input type="text" name="speaker_institution" value="{{ old('speaker_institution', $event->speaker_institution) }}" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Banner Gambar Event</label>
                @if($event->banner_image)
                <div class="mb-2">
                    <img src="{{ route('events.image', $event->id_event) }}" alt="Banner Event" class="h-32 rounded-lg object-cover">
                </div>
                @endif
                <input type="file" name="banner_image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi Lengkap Acara</label>
                <textarea name="description" rows="5" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white p-2.5">{{ old('description', $event->description) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t">
            <a href="{{ route('admin.events.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-semibold">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection

