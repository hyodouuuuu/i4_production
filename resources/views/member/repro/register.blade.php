@extends('layouts.member')

@section('page-title', 'Daftar REPRO')

@section('content')
<a href="{{ route('member.repro.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 mb-6">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    Kembali
</a>

<div class="mb-6">
    <p class="text-gray-700 dark:text-gray-300">Untuk mengikuti Reward Program, Anda harus membayar iuran yang telah ditentukan melalui rekening atau akun Paypal berikut. Simpan screenshot/foto bukti transfer/pembayaran, kemudian isi form konfirmasi dihalaman ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <center>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                Besaran dana keanggotaan untuk masing-masing kategori anggota yang telah ditetapkan dalam musyawarah Dewan Pengurus adalah sebagai berikut:
            </p>
            <div class="text-red-600 dark:text-red-400 font-medium space-y-1 mb-4">
                <p>Anggota Prima: USD 25 (setara dengan IDR 375,000);</p>
                <p>Anggota Madya: USD 10 (setara dengan IDR 150,000);</p>
                <p>Anggota Muda: USD 10 (setara dengan IDR 150,000).</p>
            </div>
            <h3 class="text-lg font-semibold">
                <a href="https://www.paypal.me/reproi4" target="_blank" class="text-indigo-600 hover:text-indigo-800 underline">Klik Disini</a> Untuk Pembayaran menggunakan Paypal
            </h3>
        </center>
    </div>
    
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <center>
            <img src="https://www.pusdiklatpal.com/wp-content/uploads/2015/03/Logo-Bank-Mandiri.png" alt="Bank Mandiri" class="h-20 mx-auto mb-4">
            <p class="font-medium text-gray-900 dark:text-white">Rekening BANK MANDIRI</p>
            <p class="text-gray-700 dark:text-gray-300">No. Rekening : 127-00-0701338-4</p>
            <p class="text-gray-700 dark:text-gray-300">Nama : YAYASAN IKATAN ILMUWAN INDONESIA</p>
        </center>
    </div>
</div>

<p class="mb-6 text-sm text-gray-600 dark:text-gray-400">
    <b>*Gagal Konfirmasi ?</b><br>
    silahkan hubungi tim SDM melalui WA/Whatsapp <b>JIKA GAGAL UPLOAD Bukti Transfer : </b> 
    <a href="https://wa.me/6285791924555" target="_blank" class="text-indigo-600 hover:text-indigo-800">085791924555 (Rachmad Andri Atmoko)</a>
</p>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Form -->
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Formulir Pendaftaran REPRO</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Lengkapi form berikut untuk mendaftar program REPRO</p>
            </div>
            
            <form id="reproForm" action="{{ route('member.repro.store') }}" method="POST" enctype="multipart/form-data" class="p-6" onsubmit="return handleSubmit(event)">
                @csrf
                
                <div class="space-y-6">
                    <!-- Nama Lengkap (Readonly) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                        <input type="text" value="{{ $member->nama_depan }}" readonly class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-gray-100">
                    </div>

                    <!-- Nomor Anggota (Readonly) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nomor Anggota</label>
                        <input type="text" value="{{ $member->nomeranggota ?? '-' }}" readonly class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-gray-100">
                    </div>

                    <!-- Nomor HP (Readonly) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nomor HP</label>
                        <input type="text" value="{{ $member->nomor_telepon ?? '-' }}" readonly class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-gray-100">
                    </div>

                    <!-- Tanggal Transfer -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Transfer *</label>
                        <input type="date" name="tanggal_pembayaran" id="tanggal_pembayaran" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('tanggal_pembayaran')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Metode Pembayaran *</label>
                        <select name="metode_bayar" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">-</option>
                            <option value="Paypal">Paypal</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                        </select>
                        @error('metode_bayar')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nominal Pembayaran -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nominal Pembayaran *</label>
                        <select name="nominal_pembayaran" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">-</option>
                            <option value="25 USD setara 375.000">25 USD setara 375.000</option>
                            <option value="10 USD setara 150.000">10 USD setara 150.000</option>
                        </select>
                        @error('nominal_pembayaran')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tahun Pembayaran -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Untuk Pembayaran REPRO Tahun? 
                            <span class="text-red-600 dark:text-red-400 italic">(Jangan Salah Memilih Tahun)</span> *
                        </label>
                        <select name="keterangan_pembayaran" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">-</option>
                            <option value="2022">2022</option>
                            <option value="2023">2023</option>
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                            <option value="2026">2026</option>
                        </select>
                        @error('keterangan_pembayaran')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Upload Bukti Transfer -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Upload Bukti Transfer * 
                            <span class="text-sm text-gray-500">(hanya menerima format gambar (jpg,jpeg,png,gif). <span class="text-red-600">*Tidak menerima format PDF)</span></span>
                        </label>
                        <div id="dropZoneRepro" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg hover:border-indigo-400 transition cursor-pointer"
                             ondragover="handleDragOverRepro(event)" ondragleave="handleDragLeaveRepro(event)" ondrop="handleDropRepro(event)" onclick="document.getElementById('fileInputRepro').click()">
                            <div class="space-y-1 text-center">
                                <svg id="uploadIconRepro" class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div id="uploadTextRepro" class="flex flex-col text-sm text-gray-600 dark:text-gray-400">
                                    <span class="font-medium text-indigo-600 hover:text-indigo-500">Klik untuk upload</span>
                                    <span>atau seret file ke sini</span>
                                </div>
                                <p id="fileInfoRepro" class="text-xs text-gray-500">JPG, PNG, GIF max 2MB</p>
                            </div>
                        </div>
                        <input type="file" id="fileInputRepro" name="bukti_bayar" class="hidden" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif" onchange="handleFileSelectRepro(this)" required>
                        @error('bukti_bayar')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <script>
                        function handleSubmit(event) {
                            // Validate form
                            let tanggal = document.getElementById('tanggal_pembayaran').value;
                            if (tanggal == "") {
                                alert("Tanggal Transfer Harus Diisi!");
                                return false;
                            }

                            // Show loading state
                            const submitBtn = event.target.querySelector('button[type="submit"]');
                            submitBtn.disabled = true;
                            submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Mengirim...';

                            // Submit form normally
                            return true;
                        }

                        function validateReproForm() {
                            let tanggal = document.getElementById('tanggal_pembayaran').value;
                            if (tanggal == "") {
                                alert("Tanggal Transfer Harus Diisi!");
                                return false;
                            }
                            return true;
                        }
                        function handleDragOverRepro(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            document.getElementById('dropZoneRepro').classList.add('border-indigo-500', 'bg-indigo-50', 'dark:bg-indigo-900/20');
                        }
                        function handleDragLeaveRepro(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            document.getElementById('dropZoneRepro').classList.remove('border-indigo-500', 'bg-indigo-50', 'dark:bg-indigo-900/20');
                        }
                        function handleDropRepro(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            document.getElementById('dropZoneRepro').classList.remove('border-indigo-500', 'bg-indigo-50', 'dark:bg-indigo-900/20');
                            const files = e.dataTransfer.files;
                            const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                            if (files.length > 0 && validTypes.includes(files[0].type)) {
                                document.getElementById('fileInputRepro').files = files;
                                showFileSelectedRepro(files[0]);
                            } else {
                                alert('Hanya file JPG, PNG, atau GIF yang diperbolehkan (tidak menerima PDF)');
                            }
                        }
                        function handleFileSelectRepro(input) {
                            if (input.files.length > 0) {
                                const file = input.files[0];
                                const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                                if (!validTypes.includes(file.type)) {
                                    alert('Hanya file JPG, PNG, atau GIF yang diperbolehkan (tidak menerima PDF)');
                                    input.value = '';
                                    return;
                                }
                                showFileSelectedRepro(file);
                            }
                        }
                        function showFileSelectedRepro(file) {
                            const sizeKB = (file.size / 1024).toFixed(1);
                            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                            const sizeStr = file.size > 1048576 ? sizeMB + ' MB' : sizeKB + ' KB';
                            document.getElementById('uploadIconRepro').classList.add('text-green-500');
                            document.getElementById('uploadTextRepro').innerHTML = '<span class="font-medium text-green-600">✓ ' + file.name + '</span>';
                            document.getElementById('fileInfoRepro').textContent = 'Ukuran: ' + sizeStr;
                            document.getElementById('dropZoneRepro').classList.add('border-green-400', 'bg-green-50', 'dark:bg-green-900/20');
                        }
                    </script>

                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                        <div class="flex">
                            <svg class="w-5 h-5 text-yellow-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="text-sm text-yellow-700 dark:text-yellow-200">
                                <p class="font-medium">Informasi Penting</p>
                                <p class="mt-1">Setelah melakukan pembayaran, keanggotaan Anda akan diverifikasi oleh admin dalam 1-3 hari kerja.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" class="w-full bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition font-medium">
                        Kirim Konfirmasi Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 z-50 hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>

    <!-- Modal Content -->
    <div class="relative flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
            <!-- Success Icon & Content -->
            <div class="p-8 text-center">
                <!-- Animated Checkmark -->
                <div class="mx-auto w-20 h-20 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>

                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Terima Kasih!</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">Konfirmasi pembayaran REPRO Anda berhasil submitted. Silakan tunggu konfirmasi dari Bendahara dalam 1-3 hari kerja.</p>

                <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-lg p-4 mb-6">
                    <p class="text-sm text-indigo-700 dark:text-indigo-300">
                        <strong>Catatan:</strong> Anda akan menerima email notifikasi setelah pembayaran dikonfirmasi oleh Bendahara.
                    </p>
                </div>

                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Melanjutkan ke Dashboard...</p>

                <!-- Progress Bar -->
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mb-4">
                    <div id="redirectProgress" class="bg-indigo-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>

                <button type="button" onclick="redirectNow()" class="w-full bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-medium">
                    Ke Dashboard Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let redirectTimer;

function showSuccessModal() {
    document.getElementById('successModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    startRedirectTimer();
}

function startRedirectTimer() {
    let progress = 0;
    const progressBar = document.getElementById('redirectProgress');
    const duration = 5000; // 5 seconds
    const interval = 50;
    const increment = (100 / (duration / interval));

    redirectTimer = setInterval(() => {
        progress += increment;
        if (progress >= 100) {
            progress = 100;
            clearInterval(redirectTimer);
            window.location.href = '{{ route("member.dashboard") }}';
        }
        progressBar.style.width = progress + '%';
    }, interval);
}

function redirectNow() {
    clearInterval(redirectTimer);
    window.location.href = '{{ route("member.dashboard") }}';
}

// Check URL for success parameter and show modal
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success') === 'true') {
        showSuccessModal();
        // Clean URL without reload
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
</script>
@endsection
