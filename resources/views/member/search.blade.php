@extends('layouts.member')

@section('page-title', 'Pencarian Anggota')

@section('content')
@if(!$isReproValid)
{{-- Non-REPRO Warning Overlay --}}
<div id="reproWarningModal" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full overflow-hidden animate-pulse-once">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-red-500 to-orange-500 p-6 text-white text-center">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h2 class="text-xl font-bold">Akses Terbatas</h2>
        </div>
        
        {{-- Body --}}
        <div class="p-6 text-center">
            <div class="mb-6">
                <p class="text-gray-700 dark:text-gray-300 text-lg font-medium mb-3">
                    Anda tidak terdaftar sebagai anggota yang melaksanakan REPRO
                </p>
                <p class="text-gray-500 dark:text-gray-400 text-sm">
                    Segera perpanjang REPRO Anda untuk mendapatkan <strong>Benefit Keanggotaan</strong> termasuk akses ke Pencarian Anggota.
                </p>
            </div>
            
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6">
                <h4 class="font-medium text-red-800 dark:text-red-200 mb-2">Keuntungan Member REPRO:</h4>
                <ul class="text-sm text-red-700 dark:text-red-300 text-left space-y-1">
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Pencarian Profil Anggota
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Submit Artikel ke I4 Prime
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Kartu Anggota Digital
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Networking dengan Diaspora
                    </li>
                </ul>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('member.repro.register') }}" class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-red-700 to-red-600 text-white rounded-lg hover:from-red-800 hover:to-red-700 transition font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Daftar REPRO Sekarang
                </a>
                <a href="{{ route('member.dashboard') }}" class="flex-1 inline-flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes pulse-once {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.02); }
}
.animate-pulse-once {
    animation: pulse-once 0.5s ease-in-out;
}
</style>
@endif

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
    <div class="flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
    <div class="flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
        </svg>
        {{ session('error') }}
    </div>
</div>
@endif

<!-- Search Form -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm mb-6 {{ !$isReproValid ? 'opacity-50 pointer-events-none blur-sm' : '' }}">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Filter Pencarian</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Cari anggota berdasarkan kriteria di bawah ini</p>
    </div>
    
    <form method="GET" action="{{ route('member.search') }}" class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Nama -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama</label>
                <input type="text" name="nama" value="{{ request('nama') }}" placeholder="Cari nama..." class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <!-- Status Keilmuwan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bidang Keilmuwan</label>
                <select name="status_keilmuwan" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">Semua Bidang</option>
                    @foreach($statusKeilmuwanOptions as $option)
                        <option value="{{ $option }}" {{ request('status_keilmuwan') == $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Negara -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Negara</label>
                <input type="text" name="negara" value="{{ request('negara') }}" list="negaraList" placeholder="Cari negara..." class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <datalist id="negaraList">
                    @foreach($negaraOptions as $negara)
                        <option value="{{ $negara }}">
                    @endforeach
                </datalist>
            </div>
            
            <!-- Kawasan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kawasan</label>
                <select name="kawasan" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">Semua Kawasan</option>
                    @foreach($kawasanOptions as $option)
                        <option value="{{ $option }}" {{ request('kawasan') == $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="mt-6 flex gap-3">
            <button type="submit" class="inline-flex items-center px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Cari
            </button>
            <a href="{{ route('member.search') }}" class="inline-flex items-center px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Results -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Hasil Pencarian</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Ditemukan <span class="font-medium text-red-600">{{ $members->total() }}</span> anggota
            </p>
        </div>
    </div>
    
    <div class="p-6">
        @if($members->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($members as $member)
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-5 hover:shadow-md transition">
                    <div class="flex items-start gap-4">
                        <!-- Avatar -->
                        <div class="flex-shrink-0">
                            @if($member->foto_profil)
                                <img src="{{ asset('storage/foto_profil/' . $member->foto_profil) }}" 
                                     alt="{{ $member->nama_depan }}" 
                                     class="w-16 h-16 rounded-full object-cover border-2 border-indigo-200 dark:border-indigo-800">
                            @else
                                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xl font-bold border-2 border-indigo-200 dark:border-indigo-800">
                                    {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <h4 class="font-semibold text-gray-900 dark:text-white text-lg mb-1">
                                {{ $member->gelar_depan }} {{ $member->nama_depan }} {{ $member->gelar_belakang }}
                            </h4>
                            
                            @if($member->nomeranggota)
                                <p class="text-xs text-red-600 dark:text-red-400 font-mono mb-2">
                                    {{ $member->nomeranggota }}
                                </p>
                            @endif
                            
                            <div class="space-y-1 text-sm">
                                @if($member->status_keilmuwan)
                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                        </svg>
                                        <span class="truncate">{{ $member->status_keilmuwan }}</span>
                                    </div>
                                @endif
                                
                                @if($member->kawasan)
                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="truncate">{{ $member->kawasan }}</span>
                                    </div>
                                @endif
                                
                                @if($member->negara_domisili)
                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span class="truncate">{{ $member->negara_domisili }}</span>
                                    </div>
                                @endif
                                
                                @if($member->institusi)
                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        <span class="truncate" title="{{ $member->institusi }}">{{ Str::limit($member->institusi, 30) }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Hubungi Button -->
                            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                                <button type="button" 
                                        onclick="openContactModal('{{ $member->username }}', '{{ addslashes($member->nama_depan) }}')" 
                                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    Hubungi
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-6">
                {{ $members->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Tidak ada hasil ditemukan</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-4">Coba ubah filter pencarian Anda</p>
                <a href="{{ route('member.search') }}" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    Reset Filter
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Contact Modal -->
<div id="contactModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
        <!-- Header -->
        <div class="sticky top-0 bg-gradient-to-r from-red-700 to-red-600 p-6 text-white rounded-t-2xl">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold">Hubungi Anggota</h3>
                    <p class="text-white/80 text-sm mt-1" id="contactMemberName">-</p>
                </div>
                <button type="button" onclick="closeContactModal()" class="text-white/80 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Form -->
        <form id="contactForm" method="POST" class="p-6">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nama Anda <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="from_name" 
                           required 
                           value="{{ auth()->user()->name ?? '' }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email Anda <span class="text-red-500">*</span>
                    </label>
                    <input type="email" 
                           name="from_email" 
                           required 
                           value="{{ auth()->user()->email ?? '' }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Email ini akan digunakan untuk membalas pesan Anda</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Judul Korespondensi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="subject" 
                           required 
                           maxlength="500"
                           placeholder="Misalnya: Kolaborasi Penelitian..."
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Isi Korespondensi <span class="text-red-500">*</span>
                    </label>
                    <textarea name="message" 
                              required 
                              rows="6" 
                              maxlength="5000"
                              placeholder="Tulis pesan Anda di sini..."
                              class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent"></textarea>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Maksimal 5000 karakter</p>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="button" 
                        onclick="closeContactModal()" 
                        class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">
                    Cancel
                </button>
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                    <span id="submitText">Kirim Pesan</span>
                    <span id="submitLoading" class="hidden">
                        <svg class="animate-spin inline-block w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Mengirim...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let currentUsername = '';

function openContactModal(username, memberName) {
    currentUsername = username;
    document.getElementById('contactMemberName').textContent = memberName;
    document.getElementById('contactForm').action = '{{ route("member.message.send", ":username") }}'.replace(':username', username);
    document.getElementById('contactModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeContactModal() {
    document.getElementById('contactModal').classList.add('hidden');
    document.body.style.overflow = '';
    document.getElementById('contactForm').reset();
    // Reset to default values
    document.querySelector('input[name="from_name"]').value = '{{ auth()->user()->name ?? "" }}';
    document.querySelector('input[name="from_email"]').value = '{{ auth()->user()->email ?? "" }}';
}

// Close modal on backdrop click
document.getElementById('contactModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeContactModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('contactModal').classList.contains('hidden')) {
        closeContactModal();
    }
});

// Form submission
document.getElementById('contactForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    const submitText = document.getElementById('submitText');
    const submitLoading = document.getElementById('submitLoading');
    
    submitText.classList.add('hidden');
    submitLoading.classList.remove('hidden');
    submitBtn.disabled = true;
});
</script>
@endsection

