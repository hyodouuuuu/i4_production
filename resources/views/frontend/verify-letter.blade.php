<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen Resmi - Ikatan Ilmuwan Indonesia Internasional (I4)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
</head>
<body class="bg-slate-100 min-h-screen text-slate-800 flex flex-col justify-between">
    <!-- Header -->
    <header class="bg-indigo-900 text-white shadow-md">
        <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo I4" class="h-10 w-auto" onerror="this.style.display='none'">
                <div>
                    <h1 class="text-base sm:text-lg font-bold tracking-wide">IKATAN ILMUWAN INDONESIA INTERNASIONAL</h1>
                    <p class="text-xs text-indigo-200">Sistem Verifikasi Dokumen & Surat Resmi (i4indonesia.org)</p>
                </div>
            </div>
            <a href="https://i4indonesia.org" class="hidden sm:inline-block text-xs bg-indigo-800 hover:bg-indigo-700 px-3 py-1.5 rounded text-white border border-indigo-600 transition-colors">
                Kunjungi Portal Utama
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-3xl w-full mx-auto p-4 sm:p-6 my-6">
        @if($document)
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200">
                <!-- Status Banner ASLI -->
                <div class="bg-emerald-600 text-white p-6 text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-extrabold uppercase tracking-wide">DOKUMEN ASLI DAN TERVERIFIKASI</h2>
                    <p class="text-emerald-100 text-sm mt-1">Dokumen ini diterbitkan secara sah dan tercatat dalam sistem resmi <span class="font-bold underline">i4indonesia.org</span></p>
                </div>

                <!-- Detail Dokumen -->
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pb-6 border-b border-slate-200">
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <span class="text-xs uppercase font-semibold text-slate-400 block mb-1">Nomor Surat</span>
                            <span class="text-base font-bold text-slate-800 break-words">{{ $document->nomor_surat }}</span>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <span class="text-xs uppercase font-semibold text-slate-400 block mb-1">Tanggal Surat</span>
                            <span class="text-base font-bold text-slate-800">{{ $document->tanggal_surat->format('d F Y') }}</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <span class="text-xs uppercase font-semibold text-slate-400 block mb-1">Perihal / Keterangan Dokumen</span>
                            <p class="text-base font-semibold text-slate-900 bg-indigo-50/60 p-4 rounded-xl border border-indigo-100 leading-relaxed">
                                {{ $document->perihal }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if($document->tujuan)
                            <div>
                                <span class="text-xs uppercase font-semibold text-slate-400 block mb-1">Tujuan / Penerima</span>
                                <p class="text-sm font-medium text-slate-800">{{ $document->tujuan }}</p>
                            </div>
                            @endif

                            @if($document->penandatangan)
                            <div>
                                <span class="text-xs uppercase font-semibold text-slate-400 block mb-1">Penandatangan</span>
                                <p class="text-sm font-bold text-slate-800">{{ $document->penandatangan }}</p>
                                @if($document->jabatan_penandatangan)
                                    <p class="text-xs text-slate-500">{{ $document->jabatan_penandatangan }}</p>
                                @endif
                            </div>
                            @endif
                        </div>

                        @if($document->keterangan)
                        <div class="pt-2">
                            <span class="text-xs uppercase font-semibold text-slate-400 block mb-1">Catatan Tambahan</span>
                            <p class="text-xs text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-200 whitespace-pre-line">{{ $document->keterangan }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Security Metadata -->
                    <div class="mt-6 pt-6 border-t border-slate-200 bg-slate-50 -mx-6 sm:-mx-8 -mb-6 sm:-mb-8 p-6 sm:p-8 text-xs text-slate-500 space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span>Kode Digital Verifikasi:</span>
                            <code class="px-2.5 py-1 bg-white border border-slate-300 rounded font-mono font-bold text-indigo-700">{{ $document->kode_verifikasi }}</code>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span>Diverifikasi Melalui Domain:</span>
                            <span class="font-semibold text-slate-700">https://i4indonesia.org</span>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span>Waktu Pengecekan:</span>
                            <span>{{ now()->timezone('Asia/Jakarta')->format('d M Y H:i:s') }} WIB</span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Status TIDAK DITEMUKAN / PALSU -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-red-200">
                <div class="bg-rose-600 text-white p-6 text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-extrabold uppercase tracking-wide">DOKUMEN TIDAK TERDAFTAR</h2>
                    <p class="text-rose-100 text-sm mt-1">Kode verifikasi <code class="font-mono font-bold bg-white/20 px-2 py-0.5 rounded">{{ $kode }}</code> tidak ditemukan dalam basis data resmi <span class="font-bold underline">i4indonesia.org</span></p>
                </div>
                <div class="p-6 sm:p-8 text-center space-y-4">
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Dokumen dengan kode verifikasi tersebut tidak sah atau belum pernah diterbitkan oleh Ikatan Ilmuwan Indonesia Internasional (I4). Harap berhati-hati terhadap segala bentuk pemalsuan dokumen atau surat yang mengatasnamakan organisasi kami.
                    </p>
                    <div class="pt-4">
                        <a href="https://i4indonesia.org" class="inline-block px-5 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition-colors">
                            Kembali ke Portal Resmi
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-slate-800 text-slate-400 text-center py-4 text-xs">
        <p>&copy; {{ date('Y') }} Ikatan Ilmuwan Indonesia Internasional (I4). Seluruh Hak Cipta Dilindungi.</p>
        <p class="mt-1">Domain Resmi: <a href="https://i4indonesia.org" class="text-indigo-400 hover:underline">i4indonesia.org</a></p>
    </footer>
</body>
</html>
