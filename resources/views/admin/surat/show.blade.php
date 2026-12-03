@extends('layouts.admin')

@section('page-title', 'Detail Surat Dokumen')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $document->nomor_surat }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $document->perihal }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.surat.download', $document->id) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md font-medium text-sm transition-colors shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download PDF Bertanda QR
            </a>
            <a href="{{ route('admin.surat.download.original', $document->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md font-medium text-sm transition-colors shadow-sm">
                PDF Asli
            </a>
            <a href="{{ url('/verify-letter/' . $document->kode_verifikasi) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md font-medium text-sm transition-colors shadow-sm">
                Lihat Laman Verifikasi
            </a>
            @if(count($document->recipient_emails) > 0)
                <form action="{{ route('admin.surat.send', $document->id) }}" method="POST" onsubmit="return confirm('Kirim surat sekarang ke {{ count($document->recipient_emails) }} alamat email?');">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-medium text-sm transition-colors shadow-sm">
                        {{ $document->sent_at ? 'Kirim Ulang Email' : 'Kirim Email' }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 space-y-3">
        <div class="flex items-center justify-between gap-3 border-b pb-3">
            <h4 class="font-semibold text-gray-900 dark:text-white">Email Penerima</h4>
            <button type="button" data-member-picker="#email_tujuan_detail" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-xs font-medium">Pilih dari Anggota</button>
        </div>
        <form action="{{ route('admin.surat.update-email', $document->id) }}" method="POST" class="flex flex-wrap items-start gap-2">
            @csrf
            @method('PUT')
            <textarea id="email_tujuan_detail" name="email_tujuan" rows="2" required placeholder="email1@contoh.com, email2@contoh.com" class="flex-1 min-w-64 rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">{{ $document->email_tujuan }}</textarea>
            <button type="submit" class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-md text-sm font-medium">Atur Email</button>
        </form>
        <p class="text-xs text-gray-500">Boleh lebih dari satu email. Pisahkan dengan koma, titik koma, atau baris baru. Menyimpan email tidak mengirim surat.</p>
        @error('email_tujuan')
            <div class="text-xs text-rose-600">{{ $message }}</div>
        @enderror
        @if(count($document->recipient_emails) > 0)
            <div class="text-sm text-gray-700 dark:text-gray-300">
                <span class="font-medium">{{ count($document->recipient_emails) }} penerima aktif:</span>
                {{ implode(', ', $document->recipient_emails) }}
            </div>
        @endif
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-lg text-sm">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 space-y-4">
            <h4 class="font-semibold text-gray-900 dark:text-white border-b pb-3">Informasi Dokumen</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-500 dark:text-gray-400 block">Nomor Surat:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $document->nomor_surat }}</span>
                </div>
                <div>
                    <span class="text-gray-500 dark:text-gray-400 block">Tanggal Surat:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $document->tanggal_surat->format('d F Y') }}</span>
                </div>
                <div>
                    <span class="text-gray-500 dark:text-gray-400 block">Tujuan:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $document->tujuan ?: '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-500 dark:text-gray-400 block">Penandatangan:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $document->penandatangan ?: '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-500 dark:text-gray-400 block">Jabatan:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $document->jabatan_penandatangan ?: '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-500 dark:text-gray-400 block">Posisi QR:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ strtoupper(str_replace('-', ' ', $document->posisi_qr)) }} (Halaman: {{ $document->halaman_qr == -1 ? 'Terakhir' : $document->halaman_qr }})</span>
                </div>
                <div class="md:col-span-2">
                    <span class="text-gray-500 dark:text-gray-400 block">Keterangan Tambahan:</span>
                    <p class="mt-1 text-gray-800 dark:text-gray-200 whitespace-pre-line">{{ $document->keterangan ?: '-' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 text-center space-y-4">
            <h4 class="font-semibold text-gray-900 dark:text-white border-b pb-3">QR Code Verifikasi Resmi</h4>
            <div class="inline-block p-4 bg-white rounded-lg border shadow-inner">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode(url('/verify-letter/' . $document->kode_verifikasi)) }}" alt="QR Code Verifikasi" class="w-44 h-44 mx-auto">
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Kode Verifikasi:</p>
                <code class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-indigo-600 dark:text-indigo-400 rounded font-mono font-bold">{{ $document->kode_verifikasi }}</code>
            </div>
            <p class="text-xs text-gray-500">Scan QR Code ini dengan kamera smartphone apapun untuk memverifikasi keaslian di domain <strong>i4indonesia.org</strong></p>
        </div>
    </div>
</div>

@include('admin.surat.partials.member-picker')
@endsection
