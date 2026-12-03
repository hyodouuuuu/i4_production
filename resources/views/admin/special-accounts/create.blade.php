@extends('layouts.admin')

@section('page-title', 'Tambah Akun Khusus')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tambah Akun Khusus</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Buat akun baru untuk koordinator klaster atau pengurus inti</p>
                </div>
                <a href="{{ route('admin.special-accounts.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </a>
            </div>
        </div>
        
        <div class="p-6">
            <form method="POST" action="{{ route('admin.special-accounts.store') }}" class="space-y-6">
                @csrf
                
                <!-- Account Type -->
                <div>
                    <label for="account_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tipe Akun <span class="text-red-500">*</span>
                    </label>
                    <select name="account_type" id="account_type" required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                            onchange="toggleFields()">
                        <option value="">-- Pilih Tipe Akun --</option>
                        <option value="koordinator_klaster" {{ old('account_type') === 'koordinator_klaster' ? 'selected' : '' }}>Koordinator Klaster</option>
                        <option value="pengurus_inti" {{ old('account_type') === 'pengurus_inti' ? 'selected' : '' }}>Pengurus Inti</option>
                    </select>
                    @error('account_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Username -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="username" 
                        id="username" 
                        value="{{ old('username') }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        placeholder="Masukkan username"
                    >
                    @error('username')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nama <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        value="{{ old('name') }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        placeholder="Masukkan nama lengkap"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        placeholder="Masukkan email"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        required
                        minlength="8"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        placeholder="Minimal 8 karakter"
                    >
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Password minimal 8 karakter</p>
                </div>

                <!-- Klaster (for koordinator klaster) -->
                <div id="klaster_field" style="display: none;">
                    <label for="klaster" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Klaster <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="klaster" 
                        id="klaster" 
                        value="{{ old('klaster') }}"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        placeholder="Contoh: biologi, kimia, fisika"
                    >
                    @error('klaster')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pejabat (for pengurus inti) -->
                <div id="pejabat_field" style="display: none;">
                    <label for="pejabat" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Jabatan <span class="text-red-500">*</span>
                    </label>
                    <select name="pejabat" id="pejabat"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                        <option value="">-- Pilih Jabatan --</option>
                        <option value="ketua" {{ old('pejabat') === 'ketua' ? 'selected' : '' }}>Ketua</option>
                        <option value="sekretaris" {{ old('pejabat') === 'sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                        <option value="bendahara" {{ old('pejabat') === 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                        <option value="sdm" {{ old('pejabat') === 'sdm' ? 'selected' : '' }}>SDM</option>
                        <option value="wakil_ketua" {{ old('pejabat') === 'wakil_ketua' ? 'selected' : '' }}>Wakil Ketua</option>
                    </select>
                    @error('pejabat')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Submit Button -->
                <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('admin.special-accounts.index') }}" class="px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                        Batal
                    </a>
                    <button 
                        type="submit" 
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors font-medium"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleFields() {
    const accountType = document.getElementById('account_type').value;
    const klasterField = document.getElementById('klaster_field');
    const pejabatField = document.getElementById('pejabat_field');
    const klasterInput = document.getElementById('klaster');
    const pejabatSelect = document.getElementById('pejabat');
    
    if (accountType === 'koordinator_klaster') {
        klasterField.style.display = 'block';
        pejabatField.style.display = 'none';
        klasterInput.required = true;
        pejabatSelect.required = false;
        pejabatSelect.value = '';
    } else if (accountType === 'pengurus_inti') {
        klasterField.style.display = 'none';
        pejabatField.style.display = 'block';
        klasterInput.required = false;
        pejabatSelect.required = true;
        klasterInput.value = '';
    } else {
        klasterField.style.display = 'none';
        pejabatField.style.display = 'none';
        klasterInput.required = false;
        pejabatSelect.required = false;
        klasterInput.value = '';
        pejabatSelect.value = '';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleFields();
});
</script>
@endsection
