@extends('layouts.member')

@section('page-title', 'Kartu Anggota Digital')

@php
    $isReproActive = ($member?->isReproActive() ?? false) && filled($member?->nomeranggota);
@endphp

@section('content')
    @if(!$isReproActive)
        <div class="max-w-2xl mx-auto px-4">
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-6 text-center">
                <h3 class="text-lg font-bold text-red-800 dark:text-red-200 mb-2">Akses Ditolak</h3>
                <p class="text-red-600 dark:text-red-400 mb-4">Kartu anggota digital hanya tersedia untuk member REPRO aktif dengan nomor anggota.</p>
                <a href="{{ route('member.repro.register') }}" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                    Daftar REPRO Sekarang
                </a>
            </div>
        </div>
    @else
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="no-print flex flex-col gap-4 mb-7 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-red-600">I4 Indonesia</p>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Kartu Anggota Digital</h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">Identitas digital selama status REPRO aktif.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 w-fit">
                    <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-white text-gray-700 border border-gray-300 rounded-md hover:bg-gray-100 hover:border-gray-400 transition text-xs font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5 2.75A1.75 1.75 0 0 1 6.75 1h6.19c.46 0 .9.183 1.225.509l2.326 2.326c.326.326.509.766.509 1.225v2.19a.75.75 0 0 1-1.5 0V5.25h-2.75A1.75 1.75 0 0 1 11 3.5V2.5H6.75a.25.25 0 0 0-.25.25v3.5a.75.75 0 0 1-1.5 0v-3.5ZM12.5 2.81V3.5a.25.25 0 0 0 .25.25h.69L12.5 2.81ZM4.75 8A2.75 2.75 0 0 0 2 10.75v2.5A1.75 1.75 0 0 0 3.75 15H5v2.25A1.75 1.75 0 0 0 6.75 19h6.5A1.75 1.75 0 0 0 15 17.25V15h1.25A1.75 1.75 0 0 0 18 13.25v-2.5A2.75 2.75 0 0 0 15.25 8h-10.5Zm8.75 7v2.25a.25.25 0 0 1-.25.25h-6.5a.25.25 0 0 1-.25-.25V15h7Zm-8-3.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" clip-rule="evenodd" />
                        </svg>
                        Cetak / PDF
                    </button>
                    <a href="{{ route('member.card.pdf.download') }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-red-700 text-white rounded-md hover:bg-red-800 transition text-xs font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 2a.75.75 0 0 1 .75.75v7.69l2.22-2.22a.75.75 0 1 1 1.06 1.06l-3.5 3.5a.75.75 0 0 1-1.06 0l-3.5-3.5a.75.75 0 1 1 1.06-1.06l2.22 2.22V2.75A.75.75 0 0 1 10 2ZM3.75 13a.75.75 0 0 1 .75.75v2.5c0 .138.112.25.25.25h10.5a.25.25 0 0 0 .25-.25v-2.5a.75.75 0 0 1 1.5 0v2.5A1.75 1.75 0 0 1 15.25 18H4.75A1.75 1.75 0 0 1 3 16.25v-2.5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                        </svg>
                        Download Kartu
                    </a>
                </div>
            </div>

            <div class="flex justify-center">
                @include('member.partials.member-card', ['photoSource' => $photoSource])
            </div>

            <div class="no-print mt-7 border-t border-gray-200 dark:border-gray-700 pt-4 text-sm text-gray-500 dark:text-gray-400">
                QR Code dapat dipindai untuk memverifikasi nomor anggota dan status REPRO.
            </div>
        </div>

        <style>
            @media print {
                body { background: #fff !important; }
                body * { visibility: hidden; }
                #memberCard, #memberCard * { visibility: visible; }
                #memberCard {
                    position: fixed;
                    inset: 0;
                    width: 100%;
                    max-width: none;
                    aspect-ratio: 85.6 / 54;
                    border-radius: 0;
                    box-shadow: none;
                }
                .no-print { display: none !important; }
                @page { size: A4 landscape; margin: 0; }
            }
        </style>
    @endif
@endsection
