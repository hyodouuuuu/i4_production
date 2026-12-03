@extends('layouts.admin')

@section('page-title', 'Detail Anggota')

@section('content')
<a href="{{ route('admin.members') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 mb-6">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    Kembali ke Daftar Anggota
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
            <div class="text-center">
                <div class="w-24 h-24 mx-auto bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white text-3xl font-bold mb-4">
                    {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                    {{ $member->gelar_depan }} {{ $member->nama_depan }} {{ $member->gelar_belakang }}
                </h3>
                <p class="text-indigo-600 font-medium">{{ $member->nomeranggota ?? 'Belum ada nomor' }}</p>
                <p class="text-gray-500 dark:text-gray-400 text-sm">{{ $member->username }}</p>
                
                <div class="mt-4 flex justify-center gap-2">
                    @if($member->aktivasi === 'yes')
                        <span class="px-3 py-1 text-xs bg-green-100 text-green-800 rounded-full">Aktif</span>
                    @else
                        <span class="px-3 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">Pending</span>
                    @endif
                    @if($member->reward_program === 'yes')
                        <span class="px-3 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">REPRO</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Info -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Informasi Lengkap</h3>
            </div>
            <div class="p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $user->email ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Telepon</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->nomor_telepon ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Jenis Kelamin</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->jenis_kelamin ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Kawasan</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->kawasan ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Negara Domisili</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->negara_domisili ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Institusi</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->institusi ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Bidang Ilmu</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->bidang_ilmu ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Pendidikan Terakhir</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->pendidikan ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Aktivasi</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->tgl_aktivasi ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Google Scholar</dt>
                        <dd class="mt-1">
                            @if($member->google_scholar)
                                <a href="{{ $member->google_scholar }}" target="_blank" class="text-indigo-600 hover:text-indigo-800">Lihat Profil</a>
                            @else
                                <span class="text-gray-500">-</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- REPRO Info -->
        @if($member->reward_program === 'yes')
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Informasi REPRO</h3>
            </div>
            <div class="p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Bayar</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->repro_waktubayar ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Berlaku Sampai</dt>
                        <dd class="mt-1 text-gray-900 dark:text-white">{{ $member->repro_waktuperpanjang ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status Konfirmasi</dt>
                        <dd class="mt-1">
                            @if($member->repro_confirmed)
                                <span class="text-green-600">Terkonfirmasi ({{ $member->repro_confirmed }})</span>
                            @else
                                <span class="text-yellow-600">Menunggu Konfirmasi</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
        @endif
    </div>

    <!-- Additional Details (Education, Employment, etc) -->
    <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-8 mt-6">
        
        <!-- Education -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm h-full">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Pendidikan</h3>
            </div>
            <div class="p-6">
                @forelse($education as $edu)
                <div class="mb-4 last:mb-0 border-l-4 border-indigo-500 pl-4">
                    <h4 class="font-bold text-gray-800 dark:text-white">{{ $edu->nama_sekolah }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $edu->jenjang_pendidikan }} - {{ $edu->jurusan }}</p>
                    <p class="text-xs text-gray-500">{{ $edu->tahun_mulai }} - {{ $edu->tahun_selesai }}</p>
                </div>
                @empty
                <p class="text-gray-500 italic">Belum ada data pendidikan.</p>
                @endforelse
            </div>
        </div>

        <!-- Employment -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm h-full">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Pekerjaan</h3>
            </div>
            <div class="p-6">
                @forelse($employment as $emp)
                <div class="mb-4 last:mb-0 border-l-4 border-green-500 pl-4">
                    <h4 class="font-bold text-gray-800 dark:text-white">{{ $emp->nama_perusahaan }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $emp->jabatan }}</p>
                    <p class="text-xs text-gray-500">{{ $emp->tahun_mulai }} - {{ $emp->tahun_selesai }} | {{ $emp->kota }}</p>
                </div>
                @empty
                <p class="text-gray-500 italic">Belum ada data pekerjaan.</p>
                @endforelse
            </div>
        </div>

        <!-- Organization -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm h-full">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Organisasi</h3>
            </div>
            <div class="p-6">
                @forelse($organization as $org)
                <div class="mb-4 last:mb-0 border-l-4 border-yellow-500 pl-4">
                    <h4 class="font-bold text-gray-800 dark:text-white">{{ $org->nama_organisasi }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $org->jabatan }}</p>
                    <p class="text-xs text-gray-500">{{ $org->tahun_mulai }} - {{ $org->tahun_selesai }}</p>
                </div>
                @empty
                <p class="text-gray-500 italic">Belum ada data organisasi.</p>
                @endforelse
            </div>
        </div>

        <!-- Research -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm h-full">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Penelitian</h3>
            </div>
            <div class="p-6">
                @forelse($research as $res)
                <div class="mb-4 last:mb-0 border-l-4 border-red-500 pl-4">
                    <h4 class="font-bold text-gray-800 dark:text-white">{{ $res->judul_jurnal }}</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $res->penerbit }} ({{ $res->tahun_terbit }})</p>
                    @if($res->link_jurnal)
                    <a href="{{ $res->link_jurnal }}" target="_blank" class="text-xs text-indigo-600 hover:text-indigo-800 break-all">{{ $res->link_jurnal }}</a>
                    @endif
                </div>
                @empty
                <p class="text-gray-500 italic">Belum ada data penelitian.</p>
                @endforelse
            </div>
        </div>

    </div>
@endsection
