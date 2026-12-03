@extends('layouts.member')

@section('page-title', 'REPRO - Reward Program')

@section('content')
<!-- Status Card -->
@php
    $isReproRegistered = $member && (
        in_array($member->reward_program, ['yes', 'confirmed'], true)
        || $member->repro_confirmed === 'yes'
    );
    $isReproConfirmed = $isReproRegistered && $member->repro_confirmed === 'yes';
    $isReproPending = $isReproRegistered && $member->repro_confirmed !== 'yes';
    
    if ($isReproConfirmed) {
        $cardColor = '#16a34a';
        $statusText = 'Status: Anggota REPRO Aktif ✓';
        $statusIcon = '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>';
    } elseif ($isReproPending) {
        $cardColor = '#d97706';
        $statusText = 'Status: Menunggu Konfirmasi Bendahara';
        $statusIcon = '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>';
    } else {
        $cardColor = '#b91c1c';
        $statusText = 'Status: Belum Terdaftar REPRO';
        $statusIcon = '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>';
    }
@endphp

<div class="rounded-xl p-8 text-white mb-8" style="background-color: {{ $cardColor }}">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold mb-2">
                {!! $statusText !!}
            </h2>
            @if($isReproRegistered)
                @if($isReproConfirmed)
                    <p class="text-white/80 mb-2">Berlaku sampai: {{ $member->repro_waktuperpanjang ? \Carbon\Carbon::parse($member->repro_waktuperpanjang)->format('d M Y') : '-' }}</p>
                    <span class="inline-block mt-2 px-3 py-1 bg-white/20 rounded-full text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Terkonfirmasi
                    </span>
                @else
                    <p class="text-white/80 mb-2">Pembayaran Anda sedang menunggu konfirmasi dari bendahara</p>
                    <span class="inline-block mt-2 px-3 py-1 bg-yellow-400/30 rounded-full text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        Menunggu Konfirmasi
                    </span>
                    @if($member->repro_waktuperpanjang)
                        <p class="text-white/70 text-sm mt-2">Berlaku sampai: {{ \Carbon\Carbon::parse($member->repro_waktuperpanjang)->format('d M Y') }} (setelah dikonfirmasi)</p>
                    @endif
                @endif
            @else
                <p class="text-white/80">Daftar sekarang untuk mendapatkan benefit eksklusif</p>
            @endif
        </div>
        <div class="hidden md:block">
            <svg class="w-24 h-24 text-white/30" fill="currentColor" viewBox="0 0 24 24">
                {!! $statusIcon !!}
            </svg>
        </div>
    </div>
</div>

<!-- Benefits -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm mb-8">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Keuntungan Anggota REPRO</h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="flex items-start">
                <div class="flex-shrink-0 w-10 h-10 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="ml-4">
                    <h4 class="font-medium text-gray-900 dark:text-white">Kartu Anggota Digital</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Kartu anggota resmi dengan QR code</p>
                </div>
            </div>
            <!-- <div class="flex items-start">
                <div class="flex-shrink-0 w-10 h-10 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="ml-4">
                </div>
            </div> -->
            <div class="flex items-start">
                <div class="flex-shrink-0 w-10 h-10 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div class="ml-4">
                    <h4 class="font-medium text-gray-900 dark:text-white">Networking Eksklusif</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Akses ke forum dan event khusus</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="flex flex-wrap gap-4">
    @if(!$isReproRegistered)
        <a href="{{ route('member.repro.register') }}" class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition font-medium">
            Daftar REPRO Sekarang
        </a>
    @elseif($isReproConfirmed)
        <a href="{{ route('member.repro.extend') }}" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition font-medium">
            Perpanjang Keanggotaan
        </a>
    @else
        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-yellow-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <div class="text-sm text-yellow-700 dark:text-yellow-200">
                    <p class="font-medium">Pembayaran Anda sedang menunggu konfirmasi dari bendahara.</p>
                    <p class="mt-1">Anda akan dapat mengakses fitur REPRO setelah pembayaran dikonfirmasi.</p>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Payment Info -->
@if($isReproRegistered)
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm mt-8">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Pembayaran</h3>
    </div>
    <div class="p-6">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">Status Konfirmasi</dt>
                <dd class="mt-1">
                    @if($isReproConfirmed)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Terkonfirmasi
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Menunggu Konfirmasi
                        </span>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">Tanggal Pembayaran</dt>
                <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $member->tanggalbayar ? \Carbon\Carbon::parse($member->tanggalbayar)->format('d M Y') : '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">Metode Pembayaran</dt>
                <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $member->metodebayar ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">Nominal Pembayaran</dt>
                <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $member->nominalbayar ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">Tahun Pembayaran</dt>
                <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $member->reward_program_keterangan ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">Berlaku Sampai</dt>
                <dd class="mt-1 font-medium text-gray-900 dark:text-white">
                    {{ $member->repro_waktuperpanjang ? \Carbon\Carbon::parse($member->repro_waktuperpanjang)->format('d M Y') : '-' }}
                    @if(!$isReproConfirmed && $member->repro_waktuperpanjang)
                        <span class="text-xs text-gray-500">(setelah dikonfirmasi)</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>
</div>
@endif
@endsection




