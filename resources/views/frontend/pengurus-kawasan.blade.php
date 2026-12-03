@extends('layouts.frontend')

@section('title', 'Pengurus Kawasan')

@section('content')
<div class="mobile-safe-container py-10 sm:py-14 lg:py-16">
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Pengurus Kawasan</h1>
    <p class="text-gray-600 mb-10 sm:mb-12">Koordinator wilayah di berbagai kawasan dunia</p>

    @if($penguruses->isEmpty())
        <div class="bg-white rounded-xl p-8 text-center shadow-sm border border-gray-100">
            <p class="text-gray-500">Data pengurus kawasan belum tersedia.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 sm:gap-8">
            @php
            $colorClasses = [
                'from-red-900 to-red-700',
                'from-red-800 to-red-600',
                'from-red-700 to-red-500',
                'from-red-600 to-red-400',
                'from-red-500 to-red-300'
            ];
            @endphp

            @foreach($groupedPengurus as $kawasanName => $pengurusList)
                @foreach($pengurusList as $index => $pengurus)
                    @php
                        $colorClass = $colorClasses[($loop->parent->index + $loop->index) % count($colorClasses)];
                    @endphp
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow overflow-hidden border border-gray-100 flex flex-col">
                        <div class="h-24 bg-gradient-to-r {{ $colorClass }} p-4 sm:p-5 flex items-end">
                            <h3 class="text-white font-bold text-lg sm:text-xl truncate">{{ $kawasanName }}</h3>
                        </div>
                        <div class="p-5 sm:p-6 text-center flex-1 flex flex-col justify-center">
                            @if($pengurus->ttd_image)
                                <img src="{{ asset($pengurus->ttd_image) }}" alt="Tanda Tangan" class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 object-contain rounded-full border-2 border-gray-200" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            @endif
                            <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto bg-gray-100 rounded-full mb-4 flex items-center justify-center text-gray-500 text-xl font-bold border-2 border-gray-200 {{ $pengurus->ttd_image ? 'hidden' : '' }}" style="{{ $pengurus->ttd_image ? 'display: none;' : '' }}">
                                {{ strtoupper(substr($pengurus->nama, 0, 1)) }}
                            </div>
                            <h4 class="font-bold text-gray-900 leading-snug">
                                {{ $pengurus->gelar_depan ? $pengurus->gelar_depan . ' ' : '' }}{{ $pengurus->nama }}{{ $pengurus->gelar_belakang ? ', ' . $pengurus->gelar_belakang : '' }}
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">{{ $pengurus->jabatan }}</p>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    @endif
</div>
@endsection
