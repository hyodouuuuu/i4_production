@extends('layouts.admin')

@section('page-title', 'Data Anggota')

@section('content')
<!-- Members Table -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                Daftar Anggota ({{ $members->total() }})
            </h3>
            
            <div class="flex gap-2 items-center w-full md:w-auto">
                <form method="POST" action="{{ route('admin.members.generate-numbers') }}" id="generateNumberForm">
                    @csrf
                    <button type="submit" id="generateNumberBtn" disabled class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition inline-flex items-center gap-2" style="text-decoration:none; white-space:nowrap; opacity:.6; cursor:not-allowed;">
                        <i class="bi bi-upc-scan"></i>
                        <span>Generate Nomor Terpilih</span>
                    </button>
                </form>
                <a href="{{ route('admin.members.export', ['search' => request('search'), 'nomor' => request('nomor')]) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition inline-flex items-center gap-2" style="text-decoration:none; white-space:nowrap;">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                    <span>Download Excel Template</span>
                </a>
            </div>

            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.members') }}" class="w-full md:w-auto">
                <div class="flex gap-2">
                    <select name="nomor" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white w-full md:w-auto">
                        <option value="">Semua Nomor</option>
                        <option value="missing" {{ request('nomor') === 'missing' ? 'selected' : '' }}>Tanpa Nomor Anggota</option>
                        <option value="filled" {{ request('nomor') === 'filled' ? 'selected' : '' }}>Sudah Punya Nomor Anggota</option>
                    </select>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari nama, username, atau nomor anggota..."
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white w-full md:w-64"
                    >
                    <button 
                        type="submit" 
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                    @if(request('search'))
                    <a 
                        href="{{ route('admin.members') }}" 
                        class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition"
                    >
                        Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
    <div class="overflow-x-auto p-4 md:p-6">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                        <input type="checkbox" id="selectAllGenerate" title="Pilih semua yang belum punya nomor anggota">
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Anggota</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nomor Anggota</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Lokasi</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Institusi</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Pendidikan & Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status REPRO</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase no-export no-search">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($members as $member)
                @php
                    // Calculate expected status based on pendidikan
                    $expectedStatus = null;
                    $statusMismatch = false;
                    $displayStatus = null;
                    
                    if ($member->pendidikan) {
                        $expectedStatus = match($member->pendidikan) {
                            'S3' => 'Anggota Prima',
                            'S2' => 'Anggota Madya',
                            'S1', 'D4' => 'Anggota Muda',
                            default => 'Mahasiswa',
                        };
                        
                        // If status_keilmuwan is empty, use expected status for display
                        if (empty($member->status_keilmuwan)) {
                            $displayStatus = $expectedStatus;
                            $statusMismatch = false; // No mismatch if status is empty
                        } else {
                            $displayStatus = $member->status_keilmuwan;
                            $statusMismatch = $member->status_keilmuwan !== $expectedStatus;
                        }
                    } else {
                        $displayStatus = $member->status_keilmuwan ?? null;
                    }
                @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 {{ $statusMismatch ? 'bg-yellow-50 dark:bg-yellow-900/10' : '' }}">
                    {{-- Anggota: Nama + Negara + No Anggota --}}
                    <td class="px-4 py-3 text-center align-top">
                        @if(empty($member->nomeranggota) || $member->nomeranggota === '-')
                            <input form="generateNumberForm" type="checkbox" name="usernames[]" value="{{ $member->username }}" class="generate-checkbox">
                        @else
                            <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 align-top">
                        <div class="flex items-start">
                            <div class="w-9 h-9 rounded-full bg-indigo-500 flex items-center justify-center text-white text-sm font-bold mr-3 flex-shrink-0">
                                {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $member->nama_depan ?? '-' }}
                                </div>
                                @if($member->negara_domisili)
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $member->negara_domisili }}
                                </div>
                                @endif
                                @if($member->nomeranggota)
                                    <div class="text-xs text-indigo-600 dark:text-indigo-400 mt-1 font-medium">
                                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                        {{ $member->nomeranggota }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    
                    <td class="px-4 py-3 align-top">
                        @if($member->nomeranggota)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{ $member->nomeranggota }}</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Belum ada</span>
                        @endif
                    </td>

                    {{-- Lokasi: Kawasan --}}
                    <td class="px-4 py-3 align-top">
                        <div class="text-sm text-gray-900 dark:text-white">
                            <svg class="w-3 h-3 inline mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $member->kawasan ?? '-' }}
                        </div>
                    </td>
                    
                    {{-- Institusi --}}
                    <td class="px-4 py-3 align-top">
                        <div class="text-sm text-gray-900 dark:text-white" title="{{ $member->institusi }}">
                            <svg class="w-3 h-3 inline mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            {{ Str::limit($member->institusi ?? '-', 35) }}
                        </div>
                        @if($member->bidang_ilmu)
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                            {{ Str::limit($member->bidang_ilmu, 30) }}
                        </div>
                        @endif
                    </td>
                    
                    {{-- Pendidikan & Status Keanggotaan (Gabungan) --}}
                    <td class="px-4 py-3 text-center align-top">
                        <div class="flex flex-col items-center gap-2">
                            {{-- Pendidikan --}}
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $member->pendidikan ?: '-' }}
                            </div>
                            
                            {{-- Status Keanggotaan --}}
                            <div class="flex flex-col items-center gap-1">
                                @if($displayStatus)
                                    @if($statusMismatch)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 border border-yellow-300">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                            </svg>
                                            {{ $displayStatus }}
                                        </span>
                                        <span class="text-xs text-yellow-600 dark:text-yellow-400" title="Seharusnya: {{ $expectedStatus }}">
                                            Tidak sesuai
                                        </span>
                                    @elseif(empty($member->status_keilmuwan) && $expectedStatus)
                                        {{-- Status kosong tapi ada pendidikan, tampilkan expected dengan style berbeda --}}
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-200 text-gray-700 dark:bg-gray-600 dark:text-gray-300 border border-dashed border-gray-400" title="Status otomatis berdasarkan pendidikan (belum disimpan)">
                                            {{ $displayStatus }}
                                        </span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            (Otomatis)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                            @if($displayStatus == 'Anggota Prima') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                            @elseif($displayStatus == 'Anggota Madya') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                            @elseif($displayStatus == 'Anggota Muda') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                            @elseif($displayStatus == 'Mahasiswa') bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200
                                            @else bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400
                                            @endif">
                                            {{ $displayStatus }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-sm text-gray-400 dark:text-gray-500">-</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    
                    {{-- Status REPRO --}}
                    <td class="px-4 py-3 text-center align-top">
                        @if($member->reward_program === 'yes')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                REPRO
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400">
                                -
                            </span>
                        @endif
                    </td>
                    
                    {{-- Aksi --}}
                    <td class="px-4 py-3 text-center align-top">
                        <div class="flex items-center justify-center space-x-1">
                            {{-- Edit Status Button --}}
                            <button type="button" onclick="openEditStatusModal('{{ $member->username }}', '{{ addslashes($member->nama_depan) }}', '{{ $member->pendidikan ?? '' }}', '{{ $member->status_keilmuwan ?? '' }}')" 
                                    class="inline-flex items-center justify-center w-8 h-8 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors" 
                                    title="Edit Status Keanggotaan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            
                            {{-- Detail Button --}}
                            <a href="{{ route('admin.members.detail', $member->username) }}" target="_blank" class="inline-flex items-center justify-center w-8 h-8 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors" title="Lihat Detail">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            
                            {{-- Reset Password Button --}}
                            <button type="button" onclick="confirmResetPassword('{{ $member->username }}', '{{ addslashes($member->nama_depan) }}')" class="inline-flex items-center justify-center w-8 h-8 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition-colors" title="Reset Password">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Tidak ada data anggota</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-4 md:px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-sm text-gray-600 dark:text-gray-400">
                Menampilkan {{ $members->firstItem() ?? 0 }} sampai {{ $members->lastItem() ?? 0 }} dari {{ $members->total() }} anggota
            </div>
            <div class="flex items-center gap-2">
                {{ $members->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Edit Status Modal -->
<div id="editStatusModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Status & Pendidikan Keanggotaan</h3>
            <button type="button" onclick="closeEditStatusModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form id="editStatusForm" method="POST">
            @csrf
            <input type="hidden" name="username" id="editStatusUsername">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Anggota</label>
                    <p class="text-sm text-gray-900 dark:text-white" id="editStatusNama">-</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pendidikan Terakhir <span class="text-red-500">*</span>
                    </label>
                    <select name="pendidikan" id="editPendidikanSelect" required
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">-- Pilih Pendidikan --</option>
                        <option value="S3">S3 (Doktor)</option>
                        <option value="S2">S2 (Magister)</option>
                        <option value="S1">S1 (Sarjana)</option>
                        <option value="D4">D4</option>
                        <option value="D3">D3</option>
                        <option value="SMA">SMA</option>
                        <option value="SMK">SMK</option>
                    </select>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1" id="editStatusExpected">-</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Status Keanggotaan <span class="text-red-500">*</span>
                    </label>
                    <select name="status_keilmuwan" id="editStatusSelect" required
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">-- Pilih Status --</option>
                        <option value="Anggota Prima">Anggota Prima</option>
                        <option value="Anggota Madya">Anggota Madya</option>
                        <option value="Anggota Muda">Anggota Muda</option>
                        <option value="Mahasiswa">Mahasiswa</option>
                    </select>
                    <div id="editStatusWarning" class="mt-2 p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg hidden">
                        <p class="text-sm text-yellow-800 dark:text-yellow-200">
                            <strong>Peringatan:</strong> Status yang dipilih tidak sesuai dengan logika pendidikan. 
                            Berdasarkan pendidikan <strong id="warningPendidikan"></strong>, seharusnya status adalah <strong id="warningExpected"></strong>.
                        </p>
                    </div>
                    <div id="editStatusAutoUpdate" class="mt-2 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg hidden">
                        <p class="text-sm text-blue-800 dark:text-blue-200">
                            <strong>Info:</strong> Status akan otomatis diupdate menjadi <strong id="autoUpdateStatus"></strong> berdasarkan pendidikan yang dipilih.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeEditStatusModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200">Batal</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Reset Password Form (Hidden) --}}
<form id="resetPasswordForm" action="" method="POST" class="hidden">
    @csrf
</form>

<script>

function openEditStatusModal(username, nama, pendidikan, currentStatus) {
    document.getElementById('editStatusModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    document.getElementById('editStatusUsername').value = username;
    document.getElementById('editStatusNama').textContent = nama;
    
    // Set pendidikan select value
    const pendidikanSelect = document.getElementById('editPendidikanSelect');
    if (pendidikan) {
        // Extract just the education level (S3, S2, S1, etc.) from string like "Spesialis Farmakologi Klinik / S2"
        const pendidikanMatch = pendidikan.match(/\b(S3|S2|S1|D4|D3|SMA|SMK)\b/i);
        const pendidikanValue = pendidikanMatch ? pendidikanMatch[1].toUpperCase() : pendidikan.trim();
        pendidikanSelect.value = pendidikanValue;
    } else {
        pendidikanSelect.value = '';
    }
    
    // Set status select value
    document.getElementById('editStatusSelect').value = currentStatus || '';
    
    // Set form action
    document.getElementById('editStatusForm').action = '{{ route("admin.members.update-status") }}';
    
    // Update expected status based on current pendidikan
    updateExpectedStatus();
    
    // Check warning
    checkStatusWarning();
    
    // Remove old event listeners and add new ones
    const pendidikanSelectNew = document.getElementById('editPendidikanSelect');
    const statusSelectNew = document.getElementById('editStatusSelect');
    
    // Clone and replace to remove old listeners
    const pendidikanSelectClone = pendidikanSelectNew.cloneNode(true);
    const statusSelectClone = statusSelectNew.cloneNode(true);
    pendidikanSelectNew.parentNode.replaceChild(pendidikanSelectClone, pendidikanSelectNew);
    statusSelectNew.parentNode.replaceChild(statusSelectClone, statusSelectNew);
    
    // Add new event listeners
    document.getElementById('editPendidikanSelect').addEventListener('change', function() {
        updateExpectedStatus();
        checkStatusWarning();
        autoUpdateStatusIfNeeded();
    });
    
    document.getElementById('editStatusSelect').addEventListener('change', function() {
        checkStatusWarning();
        hideAutoUpdateInfo();
    });
}

function closeEditStatusModal() {
    document.getElementById('editStatusModal').classList.add('hidden');
    document.body.style.overflow = '';
    document.getElementById('editStatusWarning').classList.add('hidden');
    document.getElementById('editStatusAutoUpdate').classList.add('hidden');
}

function getExpectedStatus(pendidikan) {
    if (!pendidikan) return null;
    
    const statusMap = {
        'S3': 'Anggota Prima',
        'S2': 'Anggota Madya',
        'S1': 'Anggota Muda',
        'D4': 'Anggota Muda',
    };
    
    return statusMap[pendidikan] || 'Mahasiswa';
}

function updateExpectedStatus() {
    const pendidikanSelect = document.getElementById('editPendidikanSelect');
    const pendidikan = pendidikanSelect.value;
    const expectedStatus = getExpectedStatus(pendidikan);
    const expectedDiv = document.getElementById('editStatusExpected');
    
    if (expectedStatus) {
        expectedDiv.textContent = 'Seharusnya: ' + expectedStatus;
    } else {
        expectedDiv.textContent = '';
    }
}

function checkStatusWarning() {
    const pendidikanSelect = document.getElementById('editPendidikanSelect');
    const statusSelect = document.getElementById('editStatusSelect');
    const pendidikan = pendidikanSelect.value;
    const selectedStatus = statusSelect.value;
    const expectedStatus = getExpectedStatus(pendidikan);
    const warningDiv = document.getElementById('editStatusWarning');
    
    if (pendidikan && expectedStatus && selectedStatus && selectedStatus !== expectedStatus) {
        document.getElementById('warningPendidikan').textContent = pendidikan;
        document.getElementById('warningExpected').textContent = expectedStatus;
        warningDiv.classList.remove('hidden');
    } else {
        warningDiv.classList.add('hidden');
    }
}

function autoUpdateStatusIfNeeded() {
    const pendidikanSelect = document.getElementById('editPendidikanSelect');
    const statusSelect = document.getElementById('editStatusSelect');
    const pendidikan = pendidikanSelect.value;
    const currentStatus = statusSelect.value;
    const expectedStatus = getExpectedStatus(pendidikan);
    const autoUpdateDiv = document.getElementById('editStatusAutoUpdate');
    
    if (pendidikan && expectedStatus) {
        // Auto-update status if it's empty or doesn't match
        if (!currentStatus || currentStatus !== expectedStatus) {
            statusSelect.value = expectedStatus;
            document.getElementById('autoUpdateStatus').textContent = expectedStatus;
            autoUpdateDiv.classList.remove('hidden');
            checkStatusWarning(); // Re-check warning after auto-update
        } else {
            autoUpdateDiv.classList.add('hidden');
        }
    } else {
        autoUpdateDiv.classList.add('hidden');
    }
}

function hideAutoUpdateInfo() {
    document.getElementById('editStatusAutoUpdate').classList.add('hidden');
}

function confirmResetPassword(username, nama) {
    if (confirm('Apakah Anda yakin ingin mereset password untuk "' + nama + '" (' + username + ')?\n\nPassword akan direset menjadi: 12345678')) {
        const form = document.getElementById('resetPasswordForm');
        form.action = '/admin/members/' + username + '/reset-password';
        form.submit();
    }
}

// Close modal on backdrop click
document.getElementById('editStatusModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditStatusModal();
    }
});
</script>

<style>
/* Pagination Styles */
.pagination {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.pagination li {
    display: inline-block;
}

.pagination a,
.pagination span {
    display: inline-block;
    padding: 0.5rem 0.75rem;
    border-radius: 0.375rem;
    text-decoration: none;
    transition: all 0.2s;
    font-size: 0.875rem;
}

.pagination a {
    color: #4b5563;
    background-color: #f3f4f6;
    border: 1px solid #e5e7eb;
}

.pagination a:hover {
    background-color: #e5e7eb;
    color: #1f2937;
}

.pagination .active span {
    background-color: #4f46e5;
    color: white;
    border-color: #4f46e5;
}

.pagination .disabled span {
    color: #9ca3af;
    background-color: #f3f4f6;
    border-color: #e5e7eb;
    cursor: not-allowed;
}

/* Dark mode pagination */
.dark .pagination a {
    color: #d1d5db;
    background-color: #374151;
    border-color: #4b5563;
}

.dark .pagination a:hover {
    background-color: #4b5563;
    color: #f3f4f6;
}

.dark .pagination .active span {
    background-color: #6366f1;
    border-color: #6366f1;
}

.dark .pagination .disabled span {
    color: #6b7280;
    background-color: #374151;
    border-color: #4b5563;
}
</style>
@endsection



<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.generate-checkbox');
    const btn = document.getElementById('generateNumberBtn');
    const form = document.getElementById('generateNumberForm');
    const selectAll = document.getElementById('selectAllGenerate');

    function syncGenerateButton() {
        if (!btn) return;

        const checked = Array.from(checkboxes).filter(cb => cb.checked).length;
        btn.disabled = checked === 0;
        btn.style.opacity = checked === 0 ? '0.6' : '1';
        btn.style.cursor = checked === 0 ? 'not-allowed' : 'pointer';

        if (selectAll) {
            const total = checkboxes.length;
            selectAll.checked = total > 0 && checked === total;
            selectAll.indeterminate = checked > 0 && checked < total;
        }
    }

    checkboxes.forEach(cb => cb.addEventListener('change', syncGenerateButton));

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(cb => {
                cb.checked = selectAll.checked;
            });
            syncGenerateButton();
        });
    }

    syncGenerateButton();

    if (form) {
        form.addEventListener('submit', function (e) {
            const checked = Array.from(checkboxes).filter(cb => cb.checked).length;
            if (checked === 0) {
                e.preventDefault();
                alert('Pilih minimal satu data yang belum memiliki nomor anggota.');
                return;
            }

            if (!confirm('Generate nomor anggota untuk data terpilih yang belum memiliki nomor anggota?')) {
                e.preventDefault();
            }
        });
    }
});
</script>
