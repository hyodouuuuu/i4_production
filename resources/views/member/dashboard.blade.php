@extends('layouts.member')

@section('page-title', 'Dashboard')

@php
    // Check REPRO status
    $isReproConfirmed = $member && $member->repro_confirmed === 'yes';
    $isReproPending = $member && $member->reward_program === 'yes' && $member->repro_confirmed !== 'yes';
    $hasNomorAnggota = $member && $member->nomeranggota;
    $isReproValid = false;
    $currentYear = (int) date('Y');

    if ($isReproConfirmed && $member->repro_waktuperpanjang) {
        $isReproValid = \Carbon\Carbon::parse($member->repro_waktuperpanjang)->gte(\Carbon\Carbon::today());
    }

    // Check if REPRO is paid for the current year
    $hasCurrentYearRepro = $member && !empty($member->reward_program_keterangan) && (int) $member->reward_program_keterangan === $currentYear;
@endphp

@section('content')
<!-- Welcome Card -->
<div class="bg-red-700 rounded-xl p-8 text-white mb-8 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-red-500/20 rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-32 h-32 bg-red-500/20 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    <div class="relative">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ $member->nama_depan ?? $user->name }}!</h1>
        <p class="text-white/80 text-lg">
            @if($hasNomorAnggota)
                Nomor Anggota: <span class="font-semibold">{{ $member->nomeranggota }}</span>
            @else
                <span class="text-yellow-200">Nomor anggota belum tersedia</span>
            @endif
        </p>
        @if($isReproConfirmed)
            <div class="mt-4 inline-flex items-center bg-green-500/30 px-4 py-2 rounded-full">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <span class="font-medium">REPRO Aktif - Dikonfirmasi Bendahara</span>
            </div>
        @endif
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Status Anggota</p>
                <p class="text-2xl font-bold mt-1">
                    @if($member && $member->aktivasi === 'yes')
                        <span class="text-green-500">Aktif</span>
                    @else
                        <span class="text-yellow-500">Pending</span>
                    @endif
                </p>
            </div>
            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/50 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Status REPRO</p>
                <p class="text-2xl font-bold mt-1">
                    @if($isReproConfirmed)
                        <span class="text-green-500">Aktif</span>
                    @else
                        <span class="text-red-500">Belum Aktif</span>
                    @endif
                </p>
            </div>
            <div class="w-12 h-12 bg-red-100 dark:bg-red-900/50 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Kawasan</p>
                <p class="text-xl font-bold text-gray-900 dark:text-white mt-1">{{ $member->kawasan ?? '-' }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 dark:bg-red-900/50 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>
</div>

<!-- Card Pengumuman -->
<div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm mb-8 border border-gray-100 dark:border-gray-700">
    <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100 dark:border-gray-700">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-red-100 dark:bg-red-900/50 rounded-lg flex items-center justify-center text-red-600 dark:text-red-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Pengumuman</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Informasi dan berita penting untuk anggota</p>
            </div>
        </div>
        @if(isset($announcements) && $announcements->count() > 0)
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300">
                {{ $announcements->count() }} Pengumuman
            </span>
        @endif
    </div>

    @if(isset($announcements) && $announcements->count() > 0)
        <div class="space-y-4">
            @foreach($announcements as $item)
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700 hover:border-red-200 dark:hover:border-red-800 transition">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                        <h4 class="font-semibold text-gray-900 dark:text-white text-base">
                            {{ $item->judul_news }}
                        </h4>
                        @if($item->date_news)
                            <span class="inline-flex items-center text-xs text-gray-500 dark:text-gray-400">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ \Carbon\Carbon::parse($item->date_news)->translatedFormat('d F Y') }}
                            </span>
                        @endif
                    </div>

                    @if(!empty($item->image_news))
                        <div class="my-3">
                            <img src="{{ asset('storage/' . $item->image_news) }}" alt="{{ $item->judul_news }}" class="rounded-lg max-h-60 object-cover">
                        </div>
                    @endif

                    <div class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed prose prose-sm dark:prose-invert max-w-none">
                        @if(strip_tags($item->isi_news) !== $item->isi_news)
                            {!! $item->isi_news !!}
                        @else
                            {!! nl2br(e($item->isi_news)) !!}
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8">
            <svg class="w-12 h-12 text-gray-400 dark:text-gray-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Belum ada pengumuman saat ini.</p>
        </div>
    @endif
</div>

@if($isReproConfirmed)
{{-- ====== REPRO ACTIVE (confirmed by bendahara) ====== --}}

<!-- REPRO Active Card -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Thank You Card -->
    <div class="bg-green-600 rounded-xl p-6 text-white">
        <div class="flex flex-col sm:flex-row items-start justify-between mb-4 gap-3">
            <div>
                <h3 class="text-xl font-bold">Terima Kasih Telah Join REPRO!</h3>
                <p class="text-white/80 mt-1">Reward Program</p>
            </div>
            <div class="bg-white/20 p-3 rounded-full">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
        </div>

        <div class="space-y-2 mb-4">
            <p><span class="text-white/70">Tanggal Bayar:</span> <span class="font-medium">{{ $member->tanggalbayar ?? '-' }}</span></p>
            <p><span class="text-white/70">Berlaku Hingga:</span> <span class="font-medium">{{ \Carbon\Carbon::parse($member->repro_waktuperpanjang)->format('d M Y') }}</span></p>
        </div>

        @if($member->reward_program_keterangan)
            <div class="bg-green-500/20 rounded-lg p-3 mb-4">
                <p class="text-sm"><span class="font-medium">Catatan Bendahara:</span> {{ $member->reward_program_keterangan }}</p>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row flex-wrap gap-2 sm:gap-3">
            <a href="{{ route('member.card') }}" class="inline-flex items-center px-4 py-2 bg-white text-green-600 rounded-lg hover:bg-gray-100 transition font-medium text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                </svg>
                Kartu Anggota Digital
            </a>
            <a href="{{ route('member.card.pdf.download') }}" class="inline-flex items-center px-4 py-2 bg-green-800 text-white rounded-lg hover:bg-green-900 transition font-medium text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Download PDF
            </a>
            <a href="{{ route('member.repro.register') }}" class="inline-flex items-center px-4 py-2 bg-white/20 text-white rounded-lg hover:bg-white/30 transition font-medium text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Perpanjang REPRO
            </a>
        </div>
    </div>

    <!-- REPRO Facilities Card -->
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex flex-col sm:flex-row items-start justify-between mb-4 gap-3">
            <div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Fasilitas Member REPRO</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Akses eksklusif untuk Anda</p>
            </div>
            <div class="bg-red-100 dark:bg-red-900/50 p-3 rounded-full">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                </svg>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('member.search') }}" class="flex items-center p-3 bg-gradient-to-r from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 rounded-lg hover:shadow-md transition">
                <div class="bg-red-700 p-2 rounded-lg mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white text-sm">Cari Anggota</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Direktori Member</p>
                </div>
            </a>

            <a href="{{ route('member.card') }}" class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-lg hover:shadow-md transition">
                <div class="bg-green-500 p-2 rounded-lg mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white text-sm">Kartu Digital</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Dengan Barcode</p>
                </div>
            </a>

            <a href="{{ route('member.profile') }}" class="flex items-center p-3 bg-gradient-to-r from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 rounded-lg hover:shadow-md transition">
                <div class="bg-red-600 p-2 rounded-lg mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white text-sm">Edit Profil</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Update Data</p>
                </div>
            </a>

            <a href="{{ route('member.inbox') }}" class="flex items-center p-3 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-lg hover:shadow-md transition">
                <div class="bg-blue-500 p-2 rounded-lg mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white text-sm">Inbox</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Pesan Masuk</p>
                </div>
            </a>
        </div>
    </div>
</div>

@endif

@if(!$isReproConfirmed || !$hasCurrentYearRepro)
{{-- ====== REPRO BELUM AKTIF ====== --}}

<div class="bg-red-600 rounded-xl p-6 text-white mb-8">
    <div class="flex flex-col sm:flex-row items-start justify-between mb-4 gap-3">
        <div>
            <h3 class="text-xl font-bold">⚠️ REPRO BELUM AKTIF</h3>
            <p class="text-white/80 mt-1">Silakan lakukan pembayaran dan konfirmasi untuk mengaktifkan REPRO Anda</p>
        </div>
        <div class="bg-white/20 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row flex-wrap gap-2 sm:gap-3">
        <a href="{{ route('member.repro.register') }}" class="inline-flex items-center px-4 py-2 bg-white text-red-600 rounded-lg hover:bg-gray-100 transition font-medium text-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            Bayar REPRO Sekarang
        </a>
        <button type="button" onclick="openInfoReproModal()" class="inline-flex items-center px-4 py-2 bg-white/20 text-white rounded-lg hover:bg-white/30 transition font-medium text-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Info REPRO
        </button>
    </div>
</div>
@endif

<!-- Quick Actions (For All Members) -->
<div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Menu Cepat</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('member.profile') }}" class="flex flex-col items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
            <svg class="w-8 h-8 text-red-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="text-sm text-gray-700 dark:text-gray-300">Edit Profil</span>
        </a>

        @if($hasCurrentYearRepro)
            <a href="{{ route('member.card') }}" class="flex flex-col items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                <svg class="w-8 h-8 text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                <span class="text-sm text-gray-700 dark:text-gray-300">Kartu Anggota</span>
            </a>
        @else
            <a href="{{ route('member.repro.register') }}" class="flex flex-col items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
            <svg class="w-8 h-8 text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
            <span class="text-sm text-gray-700 dark:text-gray-300">Daftar REPRO</span>
        </a>
        @endif
        
        <a href="https://i4indonesia.org" target="_blank" class="flex flex-col items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
            <svg class="w-8 h-8 text-blue-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
            <span class="text-sm text-gray-700 dark:text-gray-300">Website I4</span>
        </a>
    </div>
</div>

<!-- Info REPRO Modal -->
<div id="infoReproModal" class="fixed inset-0 z-50 hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeInfoReproModal()"></div>

    <!-- Modal Content -->
    <div class="relative flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-auto">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Info REPRO</h3>
                <button type="button" onclick="closeInfoReproModal()" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6">
                <!-- Content will be added here -->
            </div>
        </div>
    </div>
</div>

<script>
function openInfoReproModal() {
    document.getElementById('infoReproModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeInfoReproModal() {
    document.getElementById('infoReproModal').classList.add('hidden');
    document.body.style.overflow = '';
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeInfoReproModal();
    }
});
</script>
@endsection





