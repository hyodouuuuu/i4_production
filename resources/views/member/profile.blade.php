@extends('layouts.member')

@section('page-title', 'Profil Saya')

@section('content')
<style>
    .member-profile-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.5rem;
    }

    .member-profile-grid > * {
        min-width: 0;
    }

    .member-profile-fields {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1rem;
    }

    .member-profile-fields > * {
        min-width: 0;
    }

    .member-profile-full-field {
        grid-column: 1 / -1;
    }

    .member-profile-fields input,
    .member-profile-fields select,
    .member-profile-fields textarea {
        max-width: 100%;
        min-width: 0;
    }

    .member-profile-photo-control {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    }

    .member-profile-photo-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
        margin-top: 0.75rem;
        white-space: nowrap;
    }

    .member-profile-photo-button svg {
        display: inline-block;
    }

    @media (min-width: 768px) {
        .member-profile-fields {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.25rem;
        }
    }

    @media (min-width: 1024px) {
        .member-profile-grid {
            grid-template-columns: minmax(0, 1fr) minmax(0, 2fr);
        }
    }

    @media (max-width: 767px) {
        .member-profile-grid {
            gap: 1rem;
        }
    }
</style>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 member-profile-grid">
    <!-- Profile Card -->
    <div class="lg:col-span-1 member-profile-summary">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
            <div class="text-center">
                {{-- Profile Photo with Upload --}}
                <div class="member-profile-photo-control">
                <div class="relative inline-block group">
                    @if($member->foto_profil)
                        <img src="{{ asset('storage/foto_profil/' . $member->foto_profil) }}" 
                             alt="Foto Profil" 
                             class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-white dark:border-gray-700 shadow-lg">
                    @else
                        <div class="w-28 h-28 mx-auto bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white text-4xl font-bold border-4 border-white dark:border-gray-700 shadow-lg">
                            {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                    
                    {{-- Photo Upload Overlay --}}
                    <div class="absolute inset-0 rounded-full bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer"
                         onclick="document.getElementById('photoUploadModal').classList.remove('hidden')">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                </div>
                
                <button type="button" onclick="document.getElementById('photoUploadModal').classList.remove('hidden')" 
                        class="text-xs text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium member-profile-photo-button">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    {{ $member->foto_profil ? 'Ganti Foto' : 'Upload Foto' }}
                </button>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-4">
                    {{ $member->gelar_depan }} {{ $member->nama_depan }} {{ $member->gelar_belakang }}
                </h3>
                <p class="text-gray-500 dark:text-gray-400">{{ $member->nomeranggota ?? 'Belum ada nomor anggota' }}</p>
                @if($member->status_keilmuwan)
                <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400 mt-1">
                    Status: {{ $member->status_keilmuwan }}
                </p>
                @endif
                
                <div class="mt-4 space-y-2 text-left">
                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $member->kawasan ?? '-' }}
                    </div>
                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        {{ $member->institusi ?? '-' }}
                    </div>
                    <div class="flex items-start text-sm text-gray-600 dark:text-gray-400">
                        <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        <span>{{ $member->bidang_ilmu ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Form -->
    <div class="lg:col-span-2 space-y-6 member-profile-details">
        <!-- Basic Info -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Informasi Dasar</h3>
            </div>
            <form action="{{ route('member.profile.update') }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 member-profile-fields">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Depan</label>
                        <input type="text" name="nama_depan" value="{{ $member->nama_depan }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gelar Depan</label>
                        <input type="text" name="gelar_depan" value="{{ $member->gelar_depan }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gelar Belakang</label>
                        <input type="text" name="gelar_belakang" value="{{ $member->gelar_belakang }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">Pilih...</option>
                            <option value="Laki-laki" {{ $member->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ $member->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Negara Domisili</label>
                        <input type="text" name="negara_domisili" value="{{ $member->negara_domisili }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kawasan</label>
                        <select name="kawasan" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">Pilih Kawasan...</option>
                            <option value="Indonesia" {{ $member->kawasan == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                            <option value="AS dan Kanada" {{ $member->kawasan == 'AS dan Kanada' ? 'selected' : '' }}>AS dan Kanada</option>
                            <option value="Asia Tenggara" {{ $member->kawasan == 'Asia Tenggara' ? 'selected' : '' }}>Asia Tenggara</option>
                            <option value="Asia Timur" {{ $member->kawasan == 'Asia Timur' ? 'selected' : '' }}>Asia Timur</option>
                            <option value="Eropa & Inggris Raya" {{ $member->kawasan == 'Eropa & Inggris Raya' ? 'selected' : '' }}>Eropa & Inggris Raya</option>
                            <option value="Australia" {{ $member->kawasan == 'Australia' ? 'selected' : '' }}>Australia</option>
                            <option value="Timur Tengah dan Afrika" {{ $member->kawasan == 'Timur Tengah dan Afrika' ? 'selected' : '' }}>Timur Tengah dan Afrika</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 member-profile-full-field">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Institusi</label>
                        <input type="text" name="institusi" value="{{ $member->institusi }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pendidikan Terakhir</label>
                        <select name="pendidikan" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">Pilih Pendidikan...</option>
                            <option value="S3" {{ $member->pendidikan == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                            <option value="S2" {{ $member->pendidikan == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                            <option value="S1" {{ $member->pendidikan == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                            <option value="D4" {{ $member->pendidikan == 'D4' ? 'selected' : '' }}>D4</option>
                            <option value="D3" {{ $member->pendidikan == 'D3' ? 'selected' : '' }}>D3</option>
                            <option value="SMA" {{ $member->pendidikan == 'SMA' ? 'selected' : '' }}>SMA</option>
                            <option value="SMK" {{ $member->pendidikan == 'SMK' ? 'selected' : '' }}>SMK</option>
                        </select>
                    </div>
                    
                    {{-- Bidang Ilmu Multi-Select --}}
                    <div class="md:col-span-2 member-profile-full-field">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bidang Ilmu</label>
                        <input type="hidden" name="bidang_ilmu" id="bidangIlmuInput" value="{{ $member->bidang_ilmu }}">
                        <div class="relative">
                            <button type="button" onclick="openBidangIlmuModal()" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-left flex items-center justify-between">
                                <span id="bidangIlmuDisplay" class="truncate">
                                    @if($member->bidang_ilmu)
                                        {{ $member->bidang_ilmu }}
                                    @else
                                        <span class="text-gray-400">Klik untuk memilih bidang ilmu...</span>
                                    @endif
                                </span>
                                <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>
                        {{-- Selected Tags Preview --}}
                        <div id="selectedTagsPreview" class="flex flex-wrap gap-2 mt-2">
                            {{-- Tags will be rendered by JavaScript --}}
                        </div>
                    </div>
                    
                    <div class="md:col-span-2 member-profile-full-field">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Google Scholar</label>
                        <input type="url" name="google_scholar" value="{{ $member->google_scholar }}" placeholder="https://scholar.google.com/..." class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>

                    {{-- Social Media URL --}}
                    <div class="md:col-span-2 member-profile-full-field">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat URL Social Media</label>
                        <input type="url" name="hindex_google" value="{{ $member->hindex_google }}" placeholder="https://linkedin.com/in/..." class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-400">Masukkan URL profil LinkedIn, Facebook, atau media sosial lainnya</p>
                    </div>

                    {{-- ORCID URL --}}
                    <div class="md:col-span-2 member-profile-full-field">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">URL Orcid</label>
                        <input type="url" name="hindex_scopus" value="{{ $member->hindex_scopus }}" placeholder="https://orcid.org/0000-0000-0000-0000" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-400">Masukkan URL profil Orcid Anda</p>
                    </div>

                    {{-- Kerjasama Mitra --}}
                    <div class="md:col-span-2 member-profile-full-field">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kerjasama Mitra</label>
                        <textarea name="kerjasama_mitra" rows="4" placeholder="Sebutkan mitra kerjasama yang pernah dilakukan beserta tahun dan deskripsi singkat" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ $member->kerjasama_mitra }}</textarea>
                        <p class="mt-1 text-xs text-gray-400">Data kerjasama dengan institusi mitra yang pernah Anda lakukan</p>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Update Password -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Ubah Password</h3>
            </div>
            <form action="{{ route('member.profile.update-password') }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password Lama</label>
                        <input type="password" name="current_password" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password Baru</label>
                        <input type="password" name="new_password" required minlength="8" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter</p>
                        @error('new_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" required minlength="8" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('new_password_confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Education History -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Pendidikan</h3>
                <button onclick="openAddEducationModal()" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">+ Tambah</button>
            </div>
            <div class="p-6">
                @forelse($educations as $edu)
                <div class="flex justify-between items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0">
                    <div>
                        <h4 class="font-medium text-gray-900 dark:text-white">{{ $edu->jenjang_pendidikan }} - {{ $edu->nama_sekolah }}</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $edu->jurusan }} ({{ $edu->tahun_mulai }} - {{ $edu->tahun_selesai ?? 'Sekarang' }})</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="openEditEducationModal(this)" data-id="{{ $edu->id_riwayat }}" data-jenjang="{{ $edu->jenjang_pendidikan }}" data-sekolah="{{ $edu->nama_sekolah }}" data-jurusan="{{ $edu->jurusan }}" data-kota="{{ $edu->kota }}" data-negara="{{ $edu->negara }}" data-mulai="{{ $edu->tahun_mulai }}" data-selesai="{{ $edu->tahun_selesai }}" data-status-lulus="{{ $edu->status_lulus }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Edit</button>
                        <form action="{{ route('member.education.destroy', $edu->id_riwayat) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm" onclick="return confirm('Hapus riwayat ini?')">Hapus</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 dark:text-gray-400 text-center py-4">Belum ada riwayat pendidikan</p>
                @endforelse
            </div>
        </div>

        <!-- Employment History -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Pekerjaan</h3>
                <button onclick="openAddEmploymentModal()" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">+ Tambah</button>
            </div>
            <div class="p-6">
                @forelse($employments as $emp)
                <div class="flex justify-between items-start py-3 border-b border-gray-100 dark:border-gray-700 last:border-0">
                    <div>
                        <h4 class="font-medium text-gray-900 dark:text-white">{{ $emp->jabatan }} - {{ $emp->nama_perusahaan }}</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $emp->kota ?? '' }} ({{ $emp->tahun_mulai }} - {{ $emp->tahun_selesai ?? 'Sekarang' }})</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="openEditEmploymentModal(this)" data-id="{{ $emp->id_pekerjaan }}" data-perusahaan="{{ $emp->nama_perusahaan }}" data-jabatan="{{ $emp->jabatan }}" data-kota="{{ $emp->kota }}" data-negara="{{ $emp->negara }}" data-mulai="{{ $emp->tahun_mulai }}" data-selesai="{{ $emp->tahun_selesai }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Edit</button>
                        <form action="{{ route('member.employment.destroy', $emp->id_pekerjaan) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm" onclick="return confirm('Hapus riwayat ini?')">Hapus</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 dark:text-gray-400 text-center py-4">Belum ada riwayat pekerjaan</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Bidang Ilmu Selection Modal -->
<div id="bidangIlmuModal" class="hidden fixed inset-0 bg-black/50 flex items-start sm:items-center justify-center z-50 p-4 overflow-y-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-2xl max-h-[calc(100vh-2rem)] my-4 flex flex-col">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pilih Bidang Ilmu</h3>
            <button type="button" onclick="closeBidangIlmuModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Centang bidang ilmu yang sesuai dengan keahlian Anda (bisa pilih lebih dari satu)</p>
        
        <div class="overflow-y-auto flex-1 min-h-0 space-y-2 pr-2">
            @foreach($keahlianOptions as $keahlian)
            <label class="flex items-center p-3 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer transition">
                <input type="checkbox" value="{{ $keahlian }}" class="bidang-ilmu-checkbox w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                <span class="ml-3 text-sm text-gray-700 dark:text-gray-300">{{ $keahlian }}</span>
            </label>
            @endforeach
        </div>
        
        <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                <span id="selectedCount">0</span> bidang ilmu dipilih
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="clearBidangIlmu()" class="px-4 py-2 text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200">
                    Hapus Semua
                </button>
                <button type="button" onclick="saveBidangIlmu()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Simpan Pilihan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Add Education Modal -->
<div id="addEducationModal" class="hidden fixed inset-0 bg-black/50 flex items-start sm:items-center justify-center z-50 p-4 overflow-y-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tambah Riwayat Pendidikan</h3>
        <form action="{{ route('member.education.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenjang</label>
                    <select name="jenjang_pendidikan" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="S1" {{ old('jenjang_pendidikan') === 'S1' ? 'selected' : '' }}>S1</option>
                        <option value="S2" {{ old('jenjang_pendidikan') === 'S2' ? 'selected' : '' }}>S2</option>
                        <option value="S3" {{ old('jenjang_pendidikan') === 'S3' ? 'selected' : '' }}>S3</option>
                        <option value="D3" {{ old('jenjang_pendidikan') === 'D3' ? 'selected' : '' }}>D3</option>
                        <option value="D4" {{ old('jenjang_pendidikan') === 'D4' ? 'selected' : '' }}>D4</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Institusi</label>
                    <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah') }}" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jurusan</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan') }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kota</label>
                        <input type="text" name="kota" value="{{ old('kota') }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Negara</label>
                        <input type="text" name="negara" value="{{ old('negara') }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Mulai</label>
                        <input type="text" name="tahun_mulai" value="{{ old('tahun_mulai') }}" placeholder="2020" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Selesai</label>
                        <input type="text" name="tahun_selesai" value="{{ old('tahun_selesai') }}" placeholder="2024" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status Lulus</label>
                    <select name="status_lulus" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="lulus" {{ old('status_lulus', 'lulus') === 'lulus' ? 'selected' : '' }}>Lulus</option>
                        <option value="belum" {{ old('status_lulus') === 'belum' ? 'selected' : '' }}>Belum Lulus</option>
                        <option value="sedang" {{ old('status_lulus') === 'sedang' ? 'selected' : '' }}>Masih Berjalan</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="document.getElementById('addEducationModal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Employment Modal -->
<div id="addEmploymentModal" class="hidden fixed inset-0 bg-black/50 flex items-start sm:items-center justify-center z-50 p-4 overflow-y-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tambah Riwayat Pekerjaan</h3>
        <form action="{{ route('member.employment.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Perusahaan/Institusi</label>
                    <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan') }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kota</label>
                    <input type="text" name="kota" value="{{ old('kota') }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Negara</label>
                    <input type="text" name="negara" value="{{ old('negara') }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Mulai</label>
                        <input type="text" name="tahun_mulai" value="{{ old('tahun_mulai') }}" placeholder="2020" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Selesai</label>
                        <input type="text" name="tahun_selesai" value="{{ old('tahun_selesai') }}" placeholder="Kosongkan jika masih" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="document.getElementById('addEmploymentModal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Education Modal -->
<div id="editEducationModal" class="hidden fixed inset-0 bg-black/50 flex items-start sm:items-center justify-center z-50 p-4 overflow-y-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md my-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Edit Riwayat Pendidikan</h3>
        <form id="editEducationForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenjang</label>
                    <select name="jenjang_pendidikan" id="edit_edu_jenjang" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="S1" {{ old('jenjang_pendidikan') === 'S1' ? 'selected' : '' }}>S1</option>
                        <option value="S2" {{ old('jenjang_pendidikan') === 'S2' ? 'selected' : '' }}>S2</option>
                        <option value="S3" {{ old('jenjang_pendidikan') === 'S3' ? 'selected' : '' }}>S3</option>
                        <option value="D3" {{ old('jenjang_pendidikan') === 'D3' ? 'selected' : '' }}>D3</option>
                        <option value="D4" {{ old('jenjang_pendidikan') === 'D4' ? 'selected' : '' }}>D4</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Institusi</label>
                    <input type="text" name="nama_sekolah" id="edit_edu_sekolah" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jurusan</label>
                    <input type="text" name="jurusan" id="edit_edu_jurusan" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kota</label>
                    <input type="text" name="kota" id="edit_edu_kota" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Negara</label>
                    <input type="text" name="negara" id="edit_edu_negara" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Mulai</label>
                        <input type="text" name="tahun_mulai" id="edit_edu_mulai" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Selesai</label>
                        <input type="text" name="tahun_selesai" id="edit_edu_selesai" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status Lulus</label>
                    <select name="status_lulus" id="edit_edu_status_lulus" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="lulus">Lulus</option>
                        <option value="belum">Belum Lulus</option>
                        <option value="sedang">Masih Berjalan</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeEditEducationModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Employment Modal -->
<div id="editEmploymentModal" class="hidden fixed inset-0 bg-black/50 flex items-start sm:items-center justify-center z-50 p-4 overflow-y-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md my-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Edit Riwayat Pekerjaan</h3>
        <form id="editEmploymentForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Perusahaan/Institusi</label>
                    <input type="text" name="nama_perusahaan" id="edit_emp_perusahaan" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jabatan</label>
                    <input type="text" name="jabatan" id="edit_emp_jabatan" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kota</label>
                    <input type="text" name="kota" id="edit_emp_kota" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Negara</label>
                    <input type="text" name="negara" id="edit_emp_negara" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Mulai</label>
                        <input type="text" name="tahun_mulai" id="edit_emp_mulai" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Selesai</label>
                        <input type="text" name="tahun_selesai" id="edit_emp_selesai" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeEditEmploymentModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Update</button>
            </div>
        </form>
    </div>
</div>
<!-- Photo Upload Modal -->
<div id="photoUploadModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Upload Foto Profil</h3>
            <button type="button" onclick="closePhotoModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        {{-- Current Photo Preview --}}
        <div class="text-center mb-4">
            @if($member->foto_profil)
                <img src="{{ asset('storage/foto_profil/' . $member->foto_profil) }}" 
                     alt="Foto Saat Ini" 
                     class="w-32 h-32 mx-auto rounded-full object-cover border-4 border-gray-200 dark:border-gray-600">
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Foto saat ini</p>
            @else
                <div class="w-32 h-32 mx-auto bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white text-5xl font-bold border-4 border-gray-200 dark:border-gray-600">
                    {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Belum ada foto</p>
            @endif
        </div>
        
        {{-- Upload Form --}}
        <form action="{{ route('member.profile.photo.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pilih Foto Baru</label>
                    <div class="relative">
                        <input type="file" name="foto_profil" id="photoInput" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" required
                               class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                               onchange="previewPhoto(this)">
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG, GIF, WEBP. Maksimal 2MB.</p>
                </div>
                
                {{-- Preview New Photo --}}
                <div id="photoPreviewContainer" class="hidden">
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Preview:</p>
                    <img id="photoPreview" src="" alt="Preview" class="w-32 h-32 mx-auto rounded-full object-cover border-4 border-indigo-500">
                </div>
            </div>
            
            <div class="flex justify-between items-center mt-6">
                @if($member->foto_profil)
                    <button type="button" onclick="confirmDeletePhoto()" class="text-red-600 hover:text-red-800 text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus Foto
                    </button>
                @else
                    <div></div>
                @endif
                <div class="flex gap-3">
                    <button type="button" onclick="closePhotoModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200">Batal</button>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">Upload</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Delete Photo Form (Hidden) --}}
<form id="deletePhotoForm" action="{{ route('member.profile.photo.delete') }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
function openAddEducationModal() {
    document.getElementById('addEducationModal').classList.remove('hidden');
}

function closeAddEducationModal() {
    const modal = document.getElementById('addEducationModal');
    modal.classList.add('hidden');
    const form = modal.querySelector('form');
    if (form) form.reset();
}

function openAddEmploymentModal() {
    document.getElementById('addEmploymentModal').classList.remove('hidden');
}

function closeAddEmploymentModal() {
    const modal = document.getElementById('addEmploymentModal');
    modal.classList.add('hidden');
    const form = modal.querySelector('form');
    if (form) form.reset();
}

function openEditEducationModal(button) {
    document.getElementById('editEducationForm').action = '/member/education/' + button.dataset.id;
    document.getElementById('edit_edu_jenjang').value = button.dataset.jenjang || '';
    document.getElementById('edit_edu_sekolah').value = button.dataset.sekolah || '';
    document.getElementById('edit_edu_jurusan').value = button.dataset.jurusan || '';
    document.getElementById('edit_edu_kota').value = button.dataset.kota || '';
    document.getElementById('edit_edu_negara').value = button.dataset.negara || '';
    document.getElementById('edit_edu_mulai').value = button.dataset.mulai || '';
    document.getElementById('edit_edu_selesai').value = button.dataset.selesai || '';
    document.getElementById('edit_edu_status_lulus').value = button.dataset.statusLulus || 'lulus';
    document.getElementById('editEducationModal').classList.remove('hidden');
}

function closeEditEducationModal() {
    document.getElementById('editEducationModal').classList.add('hidden');
}

function openEditEmploymentModal(button) {
    document.getElementById('editEmploymentForm').action = '/member/employment/' + button.dataset.id;
    document.getElementById('edit_emp_perusahaan').value = button.dataset.perusahaan || '';
    document.getElementById('edit_emp_jabatan').value = button.dataset.jabatan || '';
    document.getElementById('edit_emp_kota').value = button.dataset.kota || '';
    document.getElementById('edit_emp_negara').value = button.dataset.negara || '';
    document.getElementById('edit_emp_mulai').value = button.dataset.mulai || '';
    document.getElementById('edit_emp_selesai').value = button.dataset.selesai || '';
    document.getElementById('editEmploymentModal').classList.remove('hidden');
}

function closeEditEmploymentModal() {
    document.getElementById('editEmploymentModal').classList.add('hidden');
}

// Photo Upload Modal Functions
function closePhotoModal() {
    document.getElementById('photoUploadModal').classList.add('hidden');
    document.body.style.overflow = '';
    // Reset preview
    document.getElementById('photoPreviewContainer').classList.add('hidden');
    document.getElementById('photoInput').value = '';
}

function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photoPreview').src = e.target.result;
            document.getElementById('photoPreviewContainer').classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function confirmDeletePhoto() {
    if (confirm('Apakah Anda yakin ingin menghapus foto profil?')) {
        document.getElementById('deletePhotoForm').submit();
    }
}

// Close modal when clicking backdrop
document.getElementById('photoUploadModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closePhotoModal();
    }
});

document.getElementById('addEducationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddEducationModal();
    }
});

document.getElementById('addEmploymentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddEmploymentModal();
    }
});

document.getElementById('editEducationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditEducationModal();
    }
});

document.getElementById('editEmploymentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditEmploymentModal();
    }
});

// Bidang Ilmu Multi-Select Logic
let selectedBidangIlmu = [];

// Initialize from existing value
document.addEventListener('DOMContentLoaded', function() {
    const existingValue = document.getElementById('bidangIlmuInput').value;
    if (existingValue) {
        selectedBidangIlmu = existingValue.split(', ').map(item => item.trim()).filter(item => item);
    }
    updateTagsPreview();
});

function openBidangIlmuModal() {
    document.getElementById('bidangIlmuModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Set checkboxes based on current selection
    const checkboxes = document.querySelectorAll('.bidang-ilmu-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = selectedBidangIlmu.includes(cb.value);
    });
    updateSelectedCount();
}

function closeBidangIlmuModal() {
    document.getElementById('bidangIlmuModal').classList.add('hidden');
    document.body.style.overflow = '';
}

function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.bidang-ilmu-checkbox:checked');
    document.getElementById('selectedCount').textContent = checkboxes.length;
}

function clearBidangIlmu() {
    const checkboxes = document.querySelectorAll('.bidang-ilmu-checkbox');
    checkboxes.forEach(cb => cb.checked = false);
    updateSelectedCount();
}

function saveBidangIlmu() {
    const checkboxes = document.querySelectorAll('.bidang-ilmu-checkbox:checked');
    selectedBidangIlmu = Array.from(checkboxes).map(cb => cb.value);
    
    // Update hidden input
    const joinedValue = selectedBidangIlmu.join(', ');
    document.getElementById('bidangIlmuInput').value = joinedValue;
    
    // Update display button
    const displaySpan = document.getElementById('bidangIlmuDisplay');
    if (selectedBidangIlmu.length > 0) {
        displaySpan.innerHTML = selectedBidangIlmu.length + ' bidang ilmu dipilih';
        displaySpan.classList.remove('text-gray-400');
    } else {
        displaySpan.innerHTML = '<span class="text-gray-400">Klik untuk memilih bidang ilmu...</span>';
    }
    
    updateTagsPreview();
    closeBidangIlmuModal();
}

function updateTagsPreview() {
    const container = document.getElementById('selectedTagsPreview');
    if (selectedBidangIlmu.length === 0) {
        container.innerHTML = '';
        return;
    }
    
    let html = '';
    selectedBidangIlmu.forEach((item, index) => {
        html += `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
            ${item}
            <button type="button" onclick="removeTag(${index})" class="ml-1.5 inline-flex items-center justify-center w-4 h-4 rounded-full hover:bg-indigo-200 dark:hover:bg-indigo-800">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </span>`;
    });
    container.innerHTML = html;
}

function removeTag(index) {
    selectedBidangIlmu.splice(index, 1);
    
    // Update hidden input
    document.getElementById('bidangIlmuInput').value = selectedBidangIlmu.join(', ');
    
    // Update display
    const displaySpan = document.getElementById('bidangIlmuDisplay');
    if (selectedBidangIlmu.length > 0) {
        displaySpan.innerHTML = selectedBidangIlmu.length + ' bidang ilmu dipilih';
    } else {
        displaySpan.innerHTML = '<span class="text-gray-400">Klik untuk memilih bidang ilmu...</span>';
    }
    
    updateTagsPreview();
}

// Update count when checkbox changes
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('bidang-ilmu-checkbox')) {
        updateSelectedCount();
    }
});

// Close modal on backdrop click
document.getElementById('bidangIlmuModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBidangIlmuModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeBidangIlmuModal();
        closeAddEducationModal();
        closeAddEmploymentModal();
        closeEditEducationModal();
        closeEditEmploymentModal();
        closePhotoModal();
    }
});
</script>
@endsection











