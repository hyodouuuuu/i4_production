<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Anggota</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 to-purple-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Logo -->
        <div class="text-center mb-8">
            <img src="{{ asset('images/logoi4.png') }}" alt="Logo" class="h-16 mx-auto mb-4" onerror="this.style.display='none'">
            <h1 class="text-2xl font-bold text-gray-900">Verifikasi Anggota</h1>
            <p class="text-gray-500">Ikatan Ilmuwan Indonesia Internasional</p>
        </div>
        
        @if($member)
            @php
                $isReproConfirmed = $member->repro_confirmed === 'yes';
                $isReproValid = false;
                
                if ($isReproConfirmed && $member->repro_waktuperpanjang) {
                    $isReproValid = \Carbon\Carbon::parse($member->repro_waktuperpanjang)->gte(\Carbon\Carbon::today());
                }
            @endphp
            
            <!-- Success Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Status Header -->
                @if($isReproValid)
                    <div class="bg-gradient-to-r from-green-500 to-emerald-500 p-4 text-white text-center">
                        <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <h2 class="text-xl font-bold">ANGGOTA TERVERIFIKASI</h2>
                        <p class="text-white/80 text-sm">Status REPRO Aktif</p>
                    </div>
                @elseif($member->aktivasi === 'yes')
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 p-4 text-white text-center">
                        <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h2 class="text-xl font-bold">ANGGOTA TERDAFTAR</h2>
                        <p class="text-white/80 text-sm">Anggota Terdaftar</p>
                    </div>
                @else
                    <div class="bg-gradient-to-r from-yellow-500 to-amber-500 p-4 text-white text-center">
                        <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <h2 class="text-xl font-bold">MENUNGGU AKTIVASI</h2>
                        <p class="text-white/80 text-sm">Belum aktif</p>
                    </div>
                @endif
                
                <!-- Member Info -->
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        @if($member->foto_profil)
                            <img src="{{ asset('storage/foto_profil/' . $member->foto_profil) }}" 
                                 alt="Foto Profil" 
                                 class="w-20 h-20 rounded-full object-cover border-4 border-gray-200">
                        @else
                            <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white text-2xl font-bold border-4 border-gray-200">
                                {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                        <div class="ml-4">
                            <h3 class="text-lg font-bold text-gray-900">
                                {{ $member->gelar_depan }} {{ $member->nama_depan }} {{ $member->gelar_belakang }}
                            </h3>
                            <p class="text-indigo-600 font-medium">{{ $member->nomeranggota }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500">Kawasan</span>
                            <span class="font-medium text-gray-900">{{ $member->kawasan ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500">Institusi</span>
                            <span class="font-medium text-gray-900 text-right max-w-[200px] truncate">{{ $member->institusi ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500">Bidang Ilmu</span>
                            <span class="font-medium text-gray-900 text-right max-w-[200px] truncate">{{ Str::limit($member->bidang_ilmu ?? '-', 25) }}</span>
                        </div>
                        @if($isReproValid)
                        <div class="flex justify-between py-2">
                            <span class="text-gray-500">REPRO Valid Hingga</span>
                            <span class="font-medium text-green-600">{{ \Carbon\Carbon::parse($member->repro_waktuperpanjang)->format('d M Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-gray-50 p-4 text-center border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        Diverifikasi pada {{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                    </p>
                </div>
            </div>
        @else
            <!-- Not Found Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-rose-500 p-4 text-white text-center">
                    <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <h2 class="text-xl font-bold">TIDAK DITEMUKAN</h2>
                    <p class="text-white/80 text-sm">Nomor anggota tidak valid</p>
                </div>
                
                <div class="p-6 text-center">
                    <p class="text-gray-600 mb-4">
                        Nomor anggota <span class="font-mono font-bold text-gray-900">{{ $nomorAnggota }}</span> tidak terdaftar dalam sistem kami.
                    </p>
                    <p class="text-sm text-gray-500">
                        Pastikan nomor anggota yang dimasukkan sudah benar atau hubungi sekretariat.
                    </p>
                </div>
            </div>
        @endif
        
        <!-- Back Link -->
        <div class="text-center mt-6">
            <a href="https://i4indonesia.org" class="text-indigo-600 hover:text-indigo-800 font-medium">
                &larr; Kembali ke Website
            </a>
        </div>
    </div>
</body>
</html>
