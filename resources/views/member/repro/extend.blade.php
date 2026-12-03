@extends('layouts.member')

@section('page-title', 'Perpanjang REPRO')

@section('content')
<a href="{{ route('member.repro.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 mb-6">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    Kembali
</a>

<div class="mb-6">
    <p class="text-gray-700 dark:text-gray-300">Untuk memperpanjang keanggotaan REPRO, Anda harus membayar iuran yang telah ditentukan melalui rekening atau akun Paypal berikut. Simpan screenshot/foto bukti transfer/pembayaran, kemudian isi form konfirmasi dihalaman ini.</p>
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
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Perpanjang Keanggotaan REPRO</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Keanggotaan Anda saat ini berlaku sampai: <strong>{{ $member->repro_waktuperpanjang ? \Carbon\Carbon::parse($member->repro_waktuperpanjang)->format('d M Y') : '-' }}</strong></p>
            </div>
            
            <form id="extendForm" action="{{ route('member.repro.extend.process') }}" method="POST" enctype="multipart/form-data" class="p-6" onsubmit="return validateExtendForm()">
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
                        <div id="dropZoneExt" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg hover:border-indigo-400 transition cursor-pointer"
                             ondragover="handleDragOverExt(event)" ondragleave="handleDragLeaveExt(event)" ondrop="handleDropExt(event)" onclick="document.getElementById('fileInputExt').click()">
                            <div class="space-y-1 text-center">
                                <svg id="uploadIconExt" class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div id="uploadTextExt" class="flex flex-col text-sm text-gray-600 dark:text-gray-400">
                                    <span class="font-medium text-indigo-600 hover:text-indigo-500">Klik untuk upload</span>
                                    <span>atau seret file ke sini</span>
                                </div>
                                <p id="fileInfoExt" class="text-xs text-gray-500">JPG, PNG, GIF max 2MB</p>
                            </div>
                        </div>
                        <input type="file" id="fileInputExt" name="bukti_bayar" class="hidden" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif" onchange="handleFileSelectExt(this)" required>
                        @error('bukti_bayar')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <script>
                        function validateExtendForm() {
                            let tanggal = document.getElementById('tanggal_pembayaran').value;
                            if (tanggal == "") {
                                alert("Tanggal Transfer Harus Diisi!");
                                return false;
                            }
                            return true;
                        }
                        function handleDragOverExt(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            document.getElementById('dropZoneExt').classList.add('border-indigo-500', 'bg-indigo-50', 'dark:bg-indigo-900/20');
                        }
                        function handleDragLeaveExt(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            document.getElementById('dropZoneExt').classList.remove('border-indigo-500', 'bg-indigo-50', 'dark:bg-indigo-900/20');
                        }
                        function handleDropExt(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            document.getElementById('dropZoneExt').classList.remove('border-indigo-500', 'bg-indigo-50', 'dark:bg-indigo-900/20');
                            const files = e.dataTransfer.files;
                            const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                            if (files.length > 0 && validTypes.includes(files[0].type)) {
                                document.getElementById('fileInputExt').files = files;
                                showFileSelectedExt(files[0]);
                            } else {
                                alert('Hanya file JPG, PNG, atau GIF yang diperbolehkan (tidak menerima PDF)');
                            }
                        }
                        function handleFileSelectExt(input) {
                            if (input.files.length > 0) {
                                const file = input.files[0];
                                const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                                if (!validTypes.includes(file.type)) {
                                    alert('Hanya file JPG, PNG, atau GIF yang diperbolehkan (tidak menerima PDF)');
                                    input.value = '';
                                    return;
                                }
                                showFileSelectedExt(file);
                            }
                        }
                        function showFileSelectedExt(file) {
                            const sizeKB = (file.size / 1024).toFixed(1);
                            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                            const sizeStr = file.size > 1048576 ? sizeMB + ' MB' : sizeKB + ' KB';
                            document.getElementById('uploadIconExt').classList.add('text-green-500');
                            document.getElementById('uploadTextExt').innerHTML = '<span class="font-medium text-green-600">✓ ' + file.name + '</span>';
                            document.getElementById('fileInfoExt').textContent = 'Ukuran: ' + sizeStr;
                            document.getElementById('dropZoneExt').classList.add('border-green-400', 'bg-green-50', 'dark:bg-green-900/20');
                        }
                    </script>
                </div>

                <div class="mt-8">
                    <button type="submit" class="w-full bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition font-medium">
                        Kirim Konfirmasi Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
