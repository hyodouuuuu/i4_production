@extends('layouts.admin')

@section('page-title', 'Edit Pengumuman')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Pengumuman</h3>
    </div>
    <div class="p-4 md:p-6">
        <form action="{{ route('admin.announcements.update', $announcement->id_news) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Judul Pengumuman <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $announcement->judul_news) }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content -->
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Isi Pengumuman <span class="text-red-500">*</span>
                    </label>
                    <textarea name="content" id="content" rows="10" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">{{ old('content', $announcement->isi_news) }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">Gunakan baris baru untuk memisahkan paragraf</p>
                    @error('content')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Gambar / Banner
                    </label>
                    @if($announcement->image_news)
                        <div class="mb-2">
                            @if(strpos($announcement->image_news, 'http') === 0)
                                <img src="{{ $announcement->image_news }}" alt="Gambar Saat Ini" class="h-40 border border-gray-300 rounded-lg object-cover">
                            @else
                                <img src="{{ asset('storage/' . $announcement->image_news) }}" alt="Gambar Saat Ini" class="h-40 border border-gray-300 rounded-lg object-cover">
                            @endif
                            <p class="text-xs text-gray-500 mt-1">Gambar saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, GIF, WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengubah.</p>
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <div id="imagePreview" class="mt-2 hidden">
                        <p class="text-xs text-gray-500 mb-1">Preview gambar baru:</p>
                        <img id="previewImg" src="" alt="Preview" class="h-40 border border-gray-300 rounded-lg object-cover">
                    </div>
                </div>

                <!-- Created At -->
                <div>
                    <label for="created_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tanggal Pengumuman
                    </label>
                    <input type="date" name="created_at" id="created_at"
                        value="{{ old('created_at', $announcement->date_news ? \Carbon\Carbon::parse($announcement->date_news)->format('Y-m-d') : now()->format('Y-m-d')) }}"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    @error('created_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Update Pengumuman
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    } else {
        document.getElementById('imagePreview').classList.add('hidden');
    }
});
</script>
@endsection
