@extends('layouts.admin')

@section('page-title', 'Edit Pengurus')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Pengurus</h3>
    </div>
    <div class="p-4 md:p-6">
        <form action="{{ route('admin.pengurus.update', ['penguru' => $pengurus->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nama <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $pengurus->nama) }}" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jabatan -->
                <div>
                    <label for="jabatan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Jabatan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan', $pengurus->jabatan) }}" required
                        placeholder="Contoh: Koordinator Klaster Biologi"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    @error('jabatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gelar Depan -->
                <div>
                    <label for="gelar_depan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Gelar Depan
                    </label>
                    <input type="text" name="gelar_depan" id="gelar_depan" value="{{ old('gelar_depan', $pengurus->gelar_depan) }}"
                        placeholder="Contoh: Dr., Prof., dll"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    @error('gelar_depan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gelar Belakang -->
                <div>
                    <label for="gelar_belakang" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Gelar Belakang
                    </label>
                    <input type="text" name="gelar_belakang" id="gelar_belakang" value="{{ old('gelar_belakang', $pengurus->gelar_belakang) }}"
                        placeholder="Contoh: S.Kom., M.Sc., Ph.D., dll"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    @error('gelar_belakang')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Urutan -->
                <div>
                    <label for="urutan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Urutan
                    </label>
                    <input type="number" name="urutan" id="urutan" value="{{ old('urutan', $pengurus->urutan) }}" min="0"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    <p class="mt-1 text-xs text-gray-500">Urutan untuk sorting (angka lebih kecil muncul lebih dulu)</p>
                    @error('urutan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanda Tangan -->
                <div>
                    <label for="ttd_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tanda Tangan (Gambar)
                    </label>
                    @if($pengurus->ttd_image)
                        <div class="mb-2">
                            <img src="{{ asset($pengurus->ttd_image) }}" alt="TTD Saat Ini" class="h-20 border border-gray-300 rounded">
                            <p class="text-xs text-gray-500 mt-1">Gambar saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="ttd_image" id="ttd_image" accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, GIF. Maksimal 2 MB. Kosongkan jika tidak ingin mengubah.</p>
                    @error('ttd_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <div id="imagePreview" class="mt-2 hidden">
                        <p class="text-xs text-gray-500 mb-1">Preview gambar baru:</p>
                        <img id="previewImg" src="" alt="Preview" class="h-20 border border-gray-300 rounded">
                    </div>
                </div>

                <div>
                    <label for="foto_profil" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Foto Profil
                    </label>
                    @if($pengurus->foto_profil)
                        <div class="mb-2">
                            <img src="{{ asset($pengurus->foto_profil) }}" alt="Foto profil saat ini" class="h-20 w-20 rounded-2xl object-cover object-top border border-gray-300">
                            <p class="text-xs text-gray-500 mt-1">Foto saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="foto_profil" id="foto_profil" accept="image/jpeg,image/png,image/webp"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
                    <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, WEBP. Maksimal 6 MB. Kosongkan jika tidak ingin mengubah.</p>
                    @error('foto_profil')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Aktif -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pengurus->is_active) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Aktif</span>
                    </label>
                    <p class="mt-1 text-xs text-gray-500">Hanya pengurus aktif yang akan ditampilkan di kartu anggota</p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('admin.pengurus.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('ttd_image').addEventListener('change', function(e) {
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
