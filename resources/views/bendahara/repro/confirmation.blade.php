@extends('layouts.bendahara')

@section('page-title', 'Konfirmasi REPRO')

@section('content')
<!-- Members Table -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Konfirmasi REPRO ({{ $members->count() }})</h3>
    </div>
    <div class="p-4 md:p-6">
        <table class="w-full datatable stripe hover" style="table-layout: auto;">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider" style="width: 20%;">Anggota</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider" style="width: 35%;">Pembayaran</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider" style="width: 20%;">Masa Berlaku</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider no-export no-search" style="width: 25%;">Bukti & Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                @forelse($members as $member)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    {{-- Anggota: Nama + Username --}}
                    <td class="px-4 py-3 align-top">
                        <div class="flex items-start">
                            <div class="w-9 h-9 rounded-full bg-purple-500 flex items-center justify-center text-white text-sm font-bold mr-3 flex-shrink-0">
                                {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-semibold text-gray-900 dark:text-white leading-tight">{{ $member->nama_depan }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $member->username }}</div>
                            </div>
                        </div>
                    </td>
                    
                    {{-- Pembayaran: Metode + Nominal + Tanggal + Tahun --}}
                    <td class="px-4 py-3 align-top">
                        <div class="space-y-1.5">
                            <div class="text-sm text-gray-900 dark:text-white">
                                <svg class="w-3.5 h-3.5 inline mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                <span class="font-medium">{{ $member->metodebayar ?? '-' }}</span>
                            </div>
                            <div class="text-sm font-semibold text-green-600 dark:text-green-400">
                                <svg class="w-3.5 h-3.5 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $member->nominalbayar ?? '-' }}
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <svg class="w-3 h-3 inline mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $member->tanggalbayar ? \Carbon\Carbon::parse($member->tanggalbayar)->format('d M Y') : '-' }}
                            </div>
                            @if($member->reward_program_keterangan)
                            <div class="text-xs text-indigo-600 dark:text-indigo-400 font-medium">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                                Tahun: {{ $member->reward_program_keterangan }}
                            </div>
                            @endif
                        </div>
                    </td>
                    
                    {{-- Masa Berlaku: Berlaku Sampai --}}
                    <td class="px-4 py-3 align-top">
                        <div class="text-sm text-gray-900 dark:text-white">
                            <svg class="w-3.5 h-3.5 inline mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-medium">{{ $member->repro_waktuperpanjang ? \Carbon\Carbon::parse($member->repro_waktuperpanjang)->format('d M Y') : '-' }}</span>
                        </div>
                    </td>
                    
                    {{-- Bukti & Aksi --}}
                    <td class="px-4 py-3 text-center align-top">
                        <div class="flex flex-col items-center space-y-2">
                            @if($member->buktibayar)
                                <button onclick="openImageModal('{{ route('secure.repro', ['file' => $member->buktibayar]) }}', '{{ addslashes($member->nama_depan) }} - Bukti Bayar')" class="inline-flex items-center px-2.5 py-1.5 bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-200 dark:hover:bg-indigo-800 rounded-md text-xs font-medium transition-colors">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    Bukti
                                </button>
                            @else
                                <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                            @endif
                            <form action="{{ route('bendahara.repro.confirm', $member->username) }}" method="POST" onsubmit="return confirm('Konfirmasi pembayaran REPRO untuk {{ addslashes($member->nama_depan) }}?');" class="w-full">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-1.5 bg-green-600 text-white rounded-md hover:bg-green-700 text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Konfirmasi
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Tidak ada pengajuan REPRO yang perlu dikonfirmasi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Image Preview Modal -->
<div id="imageModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden z-50 d-flex align-items-center justify-content-center p-3">
    <div class="relative mx-auto p-4 p-md-5 border shadow-lg rounded-4 bg-white dark:bg-gray-800" style="width: 100%; max-width: 820px; max-height: 92vh; overflow: hidden;">
        <!-- Modal Header -->
        <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white" id="modalTitle">Preview Bukti Bayar</h3>
            <button onclick="closeImageModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="mt-4">
            <div class="max-h-96 overflow-auto bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <img id="modalImage" src="" alt="Bukti Bayar" class="mx-auto d-block rounded-3 shadow-sm" style="max-width: 100%; width: auto; height: auto; max-height: 56vh; object-fit: contain;">
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex justify-between items-center pt-4 border-t border-gray-200 dark:border-gray-700 mt-4">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Preview bukti transfer
            </div>
            <div class="flex space-x-2">
                <button onclick="closeImageModal()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">
                    Tutup
                </button>
                <a id="downloadBtn" href="" download class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                    Download
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Ensure table alignment consistency */
.datatable thead th,
.datatable tbody td {
    vertical-align: top;
}

/* Ensure column search row has same padding as header */
.datatable thead tr.column-search th {
    padding: 0.5rem 1rem !important;
}

/* Ensure consistent column widths */
.datatable thead th:first-child,
.datatable tbody td:first-child {
    width: 20% !important;
}

.datatable thead th:nth-child(2),
.datatable tbody td:nth-child(2) {
    width: 35% !important;
}

.datatable thead th:nth-child(3),
.datatable tbody td:nth-child(3) {
    width: 20% !important;
}

.datatable thead th:nth-child(4),
.datatable tbody td:nth-child(4) {
    width: 25% !important;
}

/* Ensure search inputs don't break alignment */
.datatable thead input.column-filter {
    width: 100% !important;
    box-sizing: border-box;
}
</style>

<script>
// Modal functionality
function openImageModal(imageUrl, title) {
    document.getElementById('modalImage').src = imageUrl;
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('downloadBtn').href = imageUrl;
    document.getElementById('imageModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    // Clear image src to free memory
    document.getElementById('modalImage').src = '';
}

// Close modal when clicking outside
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('imageModal').classList.contains('hidden')) {
        closeImageModal();
    }
});
</script>
@endsection
