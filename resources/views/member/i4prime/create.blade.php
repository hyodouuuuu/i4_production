@extends('layouts.member')

@section('page-title', 'Submit Artikel Baru')

@section('content')
<a href="{{ route('member.i4prime.index') }}" class="inline-flex items-center text-red-600 hover:text-red-800 mb-6">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    Kembali
</a>

@if(!$isReproValid)
{{-- Non-REPRO Warning Overlay --}}
<div id="reproWarningModal" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full overflow-hidden animate-pulse-once">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-red-500 to-orange-500 p-6 text-white text-center">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h2 class="text-xl font-bold">Akses Terbatas</h2>
        </div>
        
        {{-- Body --}}
        <div class="p-6 text-center">
            <div class="mb-6">
                <p class="text-gray-700 dark:text-gray-300 text-lg font-medium mb-3">
                    Anda tidak terdaftar sebagai anggota yang melaksanakan REPRO
                </p>
                <p class="text-gray-500 dark:text-gray-400 text-sm">
                    Segera perpanjang REPRO Anda untuk mendapatkan <strong>Benefit Keanggotaan</strong> termasuk akses ke I4 Prime Program.
                </p>
            </div>
            
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6">
                <h4 class="font-medium text-red-800 dark:text-red-200 mb-2">Keuntungan Member REPRO:</h4>
                <ul class="text-sm text-red-700 dark:text-red-300 text-left space-y-1">
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Submit Artikel ke I4 Prime
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Kartu Anggota Digital
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Pencarian Profil Anggota
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Networking dengan Diaspora
                    </li>
                </ul>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('member.repro.register') }}" class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-red-700 to-red-600 text-white rounded-lg hover:from-red-800 hover:to-red-700 transition font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Daftar REPRO Sekarang
                </a>
                <a href="{{ route('member.i4prime.index') }}" class="flex-1 inline-flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes pulse-once {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.02); }
}
.animate-pulse-once {
    animation: pulse-once 0.5s ease-in-out;
}
</style>
@endif

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm {{ !$isReproValid ? 'opacity-50 pointer-events-none blur-sm' : '' }}">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Submit Artikel Baru</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Isi form berikut untuk mengajukan artikel ke I4 Prime</p>
    </div>
    
    <form action="{{ route('member.i4prime.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Klaster Tujuan *</label>
                <select name="klaster_submit" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">Pilih Klaster...</option>
                    @foreach($klasters as $klaster)
                        <option value="{{ $klaster }}">{{ $klaster }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul Artikel *</label>
                <input type="text" name="title" required maxlength="500" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Masukkan judul artikel">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Objective / Tujuan Penelitian *</label>
                <textarea name="objective" required rows="4" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Jelaskan tujuan penelitian Anda"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Methodology / Metode Penelitian *</label>
                <textarea name="methodology" required rows="4" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Jelaskan metode yang digunakan"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Findings / Temuan *</label>
                <textarea name="findings" required rows="4" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Jelaskan temuan atau hasil penelitian"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">File Artikel (PDF) *</label>
                <div id="dropZone" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg hover:border-indigo-400 transition cursor-pointer"
                     ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)" onclick="document.getElementById('fileInput').click()">
                    <div class="space-y-1 text-center">
                        <svg id="uploadIcon" class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div id="uploadText" class="flex flex-col text-sm text-gray-600 dark:text-gray-400">
                            <span class="font-medium text-red-600 hover:text-red-500">Klik untuk upload PDF</span>
                            <span>atau seret file ke sini</span>
                        </div>
                        <p id="fileInfo" class="text-xs text-gray-500">PDF max 2MB</p>
                    </div>
                </div>
                <input type="file" id="fileInput" name="file_artikel" class="hidden" accept=".pdf,application/pdf" required onchange="handleFileSelect(this)">
            </div>

            <script>
                function handleDragOver(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    document.getElementById('dropZone').classList.add('border-indigo-500', 'bg-red-50', 'dark:bg-red-900/20');
                }
                function handleDragLeave(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    document.getElementById('dropZone').classList.remove('border-indigo-500', 'bg-red-50', 'dark:bg-red-900/20');
                }
                function handleDrop(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    document.getElementById('dropZone').classList.remove('border-indigo-500', 'bg-red-50', 'dark:bg-red-900/20');
                    const files = e.dataTransfer.files;
                    if (files.length > 0 && files[0].type === 'application/pdf') {
                        document.getElementById('fileInput').files = files;
                        showFileSelected(files[0]);
                    } else {
                        alert('Hanya file PDF yang diperbolehkan');
                    }
                }
                function handleFileSelect(input) {
                    if (input.files.length > 0) {
                        showFileSelected(input.files[0]);
                    }
                }
                function showFileSelected(file) {
                    const sizeKB = (file.size / 1024).toFixed(1);
                    const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                    const sizeStr = file.size > 1048576 ? sizeMB + ' MB' : sizeKB + ' KB';
                    document.getElementById('uploadIcon').classList.add('text-green-500');
                    document.getElementById('uploadText').innerHTML = '<span class="font-medium text-green-600">âœ“ ' + file.name + '</span>';
                    document.getElementById('fileInfo').textContent = 'Ukuran: ' + sizeStr;
                    document.getElementById('dropZone').classList.add('border-green-400', 'bg-green-50', 'dark:bg-green-900/20');
                }
            </script>
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition font-medium">
                Submit Artikel
            </button>
            <a href="{{ route('member.i4prime.index') }}" class="px-8 py-3 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

