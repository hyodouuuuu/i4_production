@extends('layouts.admin')

@section('page-title', 'Upload Surat PDF')

@section('content')
<div class="max-w-4xl bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.surat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block mb-2 text-sm font-medium dark:text-white">Nomor Surat *</label><input name="nomor_surat" value="{{ old('nomor_surat') }}" required class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"></div>
            <div><label class="block mb-2 text-sm font-medium dark:text-white">Tanggal Surat *</label><input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', date('Y-m-d')) }}" required class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"></div>
            <div class="md:col-span-2"><label class="block mb-2 text-sm font-medium dark:text-white">Perihal *</label><input name="perihal" value="{{ old('perihal') }}" required class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"></div>
            <div><label class="block mb-2 text-sm font-medium dark:text-white">Tujuan (Instansi/Perorangan)</label><input name="tujuan" value="{{ old('tujuan') }}" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"></div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-medium dark:text-white">Email Penerima</label>
                    <button type="button" data-member-picker="#email_tujuan_input" class="text-xs px-2.5 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Pilih dari Anggota</button>
                </div>
                <textarea id="email_tujuan_input" name="email_tujuan" rows="2" placeholder="email1@contoh.com, email2@contoh.com" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">{{ old('email_tujuan') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Boleh lebih dari satu. Pisahkan dengan koma, titik koma, atau baris baru.</p>
            </div>

            <div class="md:col-span-2 border-t dark:border-gray-700 pt-5">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-medium dark:text-white">Penandatangan</label>
                    <button type="button" onclick="openPengurusModal()" class="text-xs px-3 py-1.5 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Pilih dari Pengurus</button>
                </div>
                <input id="penandatangan" name="penandatangan" value="{{ old('penandatangan') }}" placeholder="Nama lengkap penandatangan" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
            <div><label class="block mb-2 text-sm font-medium dark:text-white">Jabatan Penandatangan</label><input id="jabatan_penandatangan" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan') }}" placeholder="Jabatan" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"></div>
            <div><label class="block mb-2 text-sm font-medium dark:text-white">File PDF *</label><input type="file" name="file_pdf" accept="application/pdf" required class="w-full dark:text-white"><p class="mt-1 text-xs text-gray-500">Maksimal 10 MB. PDF asli disimpan terpisah.</p></div>
            <div class="md:col-span-2"><label class="block mb-2 text-sm font-medium dark:text-white">Keterangan</label><textarea name="keterangan" rows="3" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">{{ old('keterangan') }}</textarea></div>
        </div>

        <div class="border-t dark:border-gray-700 pt-6">
            <h4 class="font-semibold dark:text-white mb-4">Pengaturan QR Code</h4>
            <div class="grid md:grid-cols-3 gap-5">
                <div><label class="block mb-2 text-sm font-medium dark:text-white">Posisi *</label><select name="posisi_qr" required class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"><option value="bottom-right">Kanan Bawah</option><option value="bottom-left">Kiri Bawah</option><option value="top-right">Kanan Atas</option><option value="top-left">Kiri Atas</option></select></div>
                <div><label class="block mb-2 text-sm font-medium dark:text-white">Halaman QR *</label><input type="number" name="halaman_qr" value="{{ old('halaman_qr', -1) }}" required class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"><p class="mt-1 text-xs text-gray-500">-1 = halaman terakhir.</p></div>
                <div><label class="block mb-2 text-sm font-medium dark:text-white">Ukuran QR (mm)</label><input type="number" name="qr_size" min="15" max="60" value="{{ old('qr_size', 28) }}" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"></div>
                <div><label class="block mb-2 text-sm font-medium dark:text-white">Margin Horizontal (mm)</label><input type="number" name="margin_x" min="0" max="100" value="{{ old('margin_x', 15) }}" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"></div>
                <div><label class="block mb-2 text-sm font-medium dark:text-white">Margin Vertikal (mm)</label><input type="number" name="margin_y" min="0" max="100" value="{{ old('margin_y', 15) }}" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"></div>
            </div>
        </div>

        @if($errors->any())<div class="rounded-md bg-red-50 p-4 text-red-700"><ul class="list-disc ml-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <div class="flex gap-3"><button class="px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Generate PDF + QR</button><a href="{{ route('admin.surat.index') }}" class="px-5 py-2 bg-gray-200 rounded-md">Batal</a></div>
    </form>
</div>

<!-- Modal Pilih Pengurus -->
<div id="pengurusModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closePengurusModal()"></div>
    <div class="relative mx-auto my-10 max-w-2xl bg-white dark:bg-gray-800 rounded-xl shadow-xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b dark:border-gray-700">
            <h3 class="font-semibold text-gray-900 dark:text-white">Pilih Penandatangan dari Data Pengurus</h3>
            <button type="button" onclick="closePengurusModal()" class="text-gray-500 hover:text-gray-700 dark:hover:text-white">&times;</button>
        </div>
        <div class="max-h-[60vh] overflow-y-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                    <tr>
                        <th class="px-4 py-2 text-left text-gray-600 dark:text-gray-200">Nama</th>
                        <th class="px-4 py-2 text-left text-gray-600 dark:text-gray-200">Jabatan</th>
                        <th class="px-4 py-2 text-right text-gray-600 dark:text-gray-200">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y dark:divide-gray-700">
                    @forelse($pengurusList as $p)
                        @php
                            $namaLengkap = trim(implode(' ', array_filter([$p->gelar_depan, $p->nama, $p->gelar_belakang])));
                        @endphp
                        <tr>
                            <td class="px-4 py-2 text-gray-800 dark:text-gray-100">{{ $namaLengkap }}</td>
                            <td class="px-4 py-2 text-gray-600 dark:text-gray-300">{{ $p->jabatan }}</td>
                            <td class="px-4 py-2 text-right">
                                <button type="button" onclick="pickPengurus(@js($namaLengkap), @js($p->jabatan))" class="px-3 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Pilih</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Belum ada data pengurus aktif. Isi manual pada kolom penandatangan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t dark:border-gray-700 text-right">
            <p class="text-xs text-gray-500 mr-auto">Tidak ada di daftar? Tutup modal dan isi kolom secara manual.</p>
        </div>
    </div>
</div>

<script>
    function openPengurusModal() { document.getElementById('pengurusModal').classList.remove('hidden'); }
    function closePengurusModal() { document.getElementById('pengurusModal').classList.add('hidden'); }
    function pickPengurus(nama, jabatan) {
        document.getElementById('penandatangan').value = nama;
        document.getElementById('jabatan_penandatangan').value = jabatan;
        closePengurusModal();
    }
</script>

@include('admin.surat.partials.member-picker')
@endsection
