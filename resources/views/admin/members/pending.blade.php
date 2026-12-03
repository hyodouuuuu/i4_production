@extends('layouts.admin')

@section('page-title', 'Aktivasi Nomer Anggota')

@section('content')
<!-- Bulk Action Bar -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm mb-6 p-4">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <label class="inline-flex items-center">
                <input type="checkbox" id="selectAll" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Pilih Semua</span>
            </label>
            <span id="selectedCount" class="text-sm text-gray-500 dark:text-gray-400">(0 dipilih)</span>
        </div>
        <div class="flex items-center space-x-3">
            <button type="button" id="bulkActivateBtn" disabled onclick="bulkActivate()" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Aktivasi yang Dipilih
            </button>
        </div>
    </div>
</div>

<!-- Members Table -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Anggota Pending ({{ $members->count() }})</h3>
    </div>
    <div class="overflow-x-auto p-4 md:p-6">
        <form id="bulkForm" action="{{ route('admin.members.bulk-activate') }}" method="POST">
            @csrf
            <table class="w-full datatable stripe hover" id="pendingTable">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase w-10">
                            <span class="sr-only">Pilih</span>
                        </th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Identitas</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Institusi & Pendidikan</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Info Lainnya</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($members as $member)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        {{-- Checkbox --}}
                        <td class="px-3 py-3 text-center align-top">
                            <input type="checkbox" name="usernames[]" value="{{ $member->username }}" class="member-checkbox w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 mt-1">
                        </td>
                        
                        {{-- Identitas: Nama, Username, Negara --}}
                        <td class="px-3 py-3 align-top">
                            <div class="flex items-start">
                                <div class="w-9 h-9 rounded-full bg-yellow-500 flex items-center justify-center text-white text-sm font-bold mr-3 flex-shrink-0">
                                    {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $member->nama_depan }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $member->username }}</div>
                                    <div class="text-xs text-indigo-600 dark:text-indigo-400 mt-1">
                                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        {{ $member->negara_domisili ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        {{-- Institusi & Pendidikan: Institusi, Pendidikan, Bidang Kerja --}}
                        <td class="px-3 py-3 align-top">
                            <div class="space-y-1">
                                <div class="text-sm text-gray-900 dark:text-white font-medium" title="{{ $member->institusi }}">
                                    <svg class="w-3 h-3 inline mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    {{ Str::limit($member->institusi ?? '-', 30) }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                                    {{ $member->pendidikan ?? '-' }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400" title="{{ $member->bidang_kerja }}">
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    {{ Str::limit($member->bidang_kerja ?? '-', 25) }}
                                </div>
                            </div>
                        </td>
                        
                        {{-- Info Lainnya: Diperbarui, Kerjasama Mitra --}}
                        <td class="px-3 py-3 align-top">
                            <div class="space-y-1">
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Update: {{ $member->diperbarui_pada ?? '-' }}
                                </div>
                                <div class="text-xs">
                                    @if($member->kerjasama_mitra && $member->kerjasama_mitra !== '-')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            Mitra: {{ $member->kerjasama_mitra }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500">Tanpa mitra</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        
                        {{-- Status Keilmuwan --}}
                        <td class="px-3 py-3 align-top">
                            <select name="status_keilmuwan[{{ $member->username }}]" class="status-select w-full text-xs border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1.5">
                                <option value="">-- Pilih --</option>
                                <option value="Anggota Prima" {{ $member->status_keilmuwan === 'Anggota Prima' ? 'selected' : '' }}>Anggota Prima</option>
                                <option value="Anggota Madya" {{ $member->status_keilmuwan === 'Anggota Madya' ? 'selected' : '' }}>Anggota Madya</option>
                                <option value="Anggota Muda" {{ $member->status_keilmuwan === 'Anggota Muda' ? 'selected' : '' }}>Anggota Muda</option>
                                <option value="Mahasiswa" {{ $member->status_keilmuwan === 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            </select>
                        </td>
                        
                        {{-- Aksi --}}
                        <td class="px-3 py-3 text-center align-top">
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('admin.members.activate', $member->username) }}" method="POST" onsubmit="return confirm('Aktifkan anggota ini dan generate nomor anggota?')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded-md hover:bg-green-700 transition-colors" title="Aktifkan anggota">
                                        AKTIFKAN
                                    </button>
                                </form>
                                <a href="{{ route('admin.members.detail', $member->username) }}" target="_blank" class="inline-flex items-center justify-center w-8 h-8 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">Tidak ada anggota yang perlu aktivasi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </form>
    </div>
</div>

<script>
// Select All functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.member-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
    updateSelectedCount();
});

// Individual checkbox change
document.querySelectorAll('.member-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

// Update selected count and button state
function updateSelectedCount() {
    const checked = document.querySelectorAll('.member-checkbox:checked').length;
    const total = document.querySelectorAll('.member-checkbox').length;
    document.getElementById('selectedCount').textContent = `(${checked} dipilih)`;
    document.getElementById('bulkActivateBtn').disabled = checked === 0;
    
    // Update select all checkbox
    document.getElementById('selectAll').checked = checked === total && total > 0;
    document.getElementById('selectAll').indeterminate = checked > 0 && checked < total;
}

// Bulk Activate function
function bulkActivate() {
    const checked = document.querySelectorAll('.member-checkbox:checked').length;
    if (checked === 0) {
        alert('Pilih minimal satu anggota untuk diaktivasi');
        return;
    }
    
    if (confirm(`Apakah Anda yakin ingin mengaktivasi ${checked} anggota yang dipilih?`)) {
        document.getElementById('bulkForm').submit();
    }
}

// Auto-save status keilmuwan on change
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const username = this.name.match(/\[(.*?)\]/)[1];
        const status = this.value;
        
        if (!status) return;
        
        // AJAX call to update status
        fetch('{{ route("admin.members.update-status") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                username: username,
                status_keilmuwan: status
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success feedback
                this.classList.add('ring-2', 'ring-green-500');
                setTimeout(() => this.classList.remove('ring-2', 'ring-green-500'), 1000);
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>
@endsection

