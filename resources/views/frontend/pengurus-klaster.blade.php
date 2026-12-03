@extends('layouts.frontend')

@section('title', 'Pengurus Klaster')

@section('content')
<div class="mobile-safe-container py-10 sm:py-14 lg:py-16">
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Pengurus Klaster Keilmuan</h1>
    <p class="text-gray-600 mb-10 sm:mb-12">Koordinator klaster berdasarkan bidang keilmuan</p>

    @if($penguruses->isEmpty())
        <div class="bg-white rounded-xl p-8 text-center shadow-sm border border-gray-100">
            <p class="text-gray-500">Data pengurus klaster belum tersedia.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 sm:gap-8">
            @foreach($groupedPengurus as $klasterName => $pengurusList)
                @foreach($pengurusList as $index => $pengurus)
                    @php
                        $borderColorClasses = ['border-red-300', 'border-red-400', 'border-red-500', 'border-red-600', 'border-red-700'];
                        $bgColorClasses = ['bg-red-50', 'bg-red-50', 'bg-red-50', 'bg-red-50', 'bg-red-50'];
                        $borderColor = $borderColorClasses[($loop->parent->index + $loop->index) % count($borderColorClasses)];
                        $bgColor = $bgColorClasses[($loop->parent->index + $loop->index) % count($bgColorClasses)];
                    @endphp
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-5 sm:p-6 flex flex-col lg:flex-row items-center lg:items-start text-center lg:text-left gap-4 lg:gap-6 border border-gray-100">
                        <div class="shrink-0">
                            @if($pengurus->ttd_image)
                                <img src="{{ asset($pengurus->ttd_image) }}" alt="Tanda Tangan" class="w-16 h-16 sm:w-20 sm:h-20 object-contain rounded-full border-2 {{ $borderColor }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            @endif
                            <div class="w-16 h-16 sm:w-20 sm:h-20 {{ $bgColor }} rounded-full flex items-center justify-center text-red-700 text-xl sm:text-2xl font-bold border-2 {{ $borderColor }} {{ $pengurus->ttd_image ? 'hidden' : '' }}" style="{{ $pengurus->ttd_image ? 'display: none;' : '' }}">
                                {{ strtoupper(substr($pengurus->nama, 0, 1)) }}
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-medium mb-3 truncate max-w-full">
                                {{ $klasterName }}
                            </span>
                            <h3 class="font-bold text-gray-900 leading-snug">
                                {{ $pengurus->gelar_depan ? $pengurus->gelar_depan . ' ' : '' }}{{ $pengurus->nama }}{{ $pengurus->gelar_belakang ? ', ' . $pengurus->gelar_belakang : '' }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $pengurus->jabatan }}</p>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    @endif
</div>
@endsection
