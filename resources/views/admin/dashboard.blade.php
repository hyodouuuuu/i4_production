@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[9999] hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-2xl flex flex-col items-center gap-4">
        <div class="relative w-16 h-16">
            <div class="absolute inset-0 border-4 border-indigo-200 dark:border-indigo-800 rounded-full"></div>
            <div class="absolute inset-0 border-4 border-transparent border-t-indigo-600 dark:border-t-indigo-400 rounded-full animate-spin"></div>
        </div>
        <p class="text-gray-700 dark:text-gray-300 font-medium">Memproses backup...</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-indigo-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Total Anggota Aktif</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($stats['total_members']) }}</p>
            </div>
            <div class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center">
                <svg class="w-7 h-7 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Menunggu Aktivasi</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($stats['pending_activation']) }}</p>
            </div>
            <div class="w-14 h-14 bg-yellow-100 dark:bg-yellow-900 rounded-full flex items-center justify-center">
                <svg class="w-7 h-7 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Anggota REPRO Aktif</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($stats['repro_active']) }}</p>
            </div>
            <div class="w-14 h-14 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                <svg class="w-7 h-7 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-red-500">
        <a href="{{ route('admin.announcements.index') }}" class="block">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Pengumuman</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($stats['total_announcements'] ?? 0) }}</p>
                </div>
                <div class="w-14 h-14 bg-red-100 dark:bg-red-900/50 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                    </svg>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Quick Announcements Section -->
<div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pengumuman Terbaru (Dashboard Member)</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Pengumuman ini tampil langsung di dashboard anggota</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center px-3 py-1.5 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center px-3 py-1.5 text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                Kelola Semua
            </a>
        </div>
    </div>

    @if(isset($recentAnnouncements) && $recentAnnouncements->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($recentAnnouncements as $item)
        <div class="p-4 rounded-lg border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                    <span>{{ $item->date_news ? \Carbon\Carbon::parse($item->date_news)->format('d M Y') : '-' }}</span>
                    @if($item->image_news)
                        <span class="text-xs text-indigo-500 font-medium">Ada Gambar</span>
                    @endif
                </div>
                <h4 class="font-semibold text-gray-900 dark:text-white text-sm line-clamp-1 mb-1">
                    {{ $item->judul_news ?? 'Tanpa Judul' }}
                </h4>
                <p class="text-xs text-gray-600 dark:text-gray-300 line-clamp-2">
                    {{ strip_tags($item->isi_news ?? '') }}
                </p>
            </div>
            <div class="mt-3 pt-2 border-t border-gray-200 dark:border-gray-600 flex items-center justify-end gap-2 text-xs">
                <a href="{{ route('admin.announcements.show', $item->id_news) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">Lihat</a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('admin.announcements.edit', $item->id_news) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Edit</a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">Belum ada data pengumuman.</p>
    @endif
</div>

<!-- Database Backup Section -->
<div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm mb-8">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Backup Database</h3>
        <form action="{{ route('admin.backup.create') }}" method="POST" class="inline">
            @csrf
            <button type="submit" onclick="showLoading()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Buat Backup Sekarang
            </button>
        </form>
    </div>
    
    @if(count($backups) > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-4 py-3">Nama File</th>
                    <th class="px-4 py-3">Ukuran</th>
                    <th class="px-4 py-3">Tanggal Dibuat</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($backups as $backup)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-3 font-mono text-xs text-gray-900 dark:text-white">
                        {{ $backup['filename'] }}
                    </td>
                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                        {{ number_format($backup['size'] / 1024 / 1024, 2) }} MB
                    </td>
                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                        {{ $backup['created_at'] }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.backup.download', $backup['filename']) }}" 
                               class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300" 
                               title="Download">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                            </a>
                            <form action="{{ route('admin.backup.delete', $backup['filename']) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus backup ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-8 text-gray-500 dark:text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
        </svg>
        <p>Belum ada backup database</p>
        <p class="text-sm mt-2">Klik tombol "Buat Backup Sekarang" untuk membuat backup pertama</p>
    </div>
    @endif
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-8">
    <!-- Field Chart (Full Width) - MOVED UP and TALLER -->
    <div class="md:col-span-2 bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Bidang Ilmu (Scientific Fields)</h3>
        <div style="height: 400px;">
            <canvas id="fieldChart"></canvas>
        </div>
    </div>

    <!-- Region Chart -->
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Anggota per Kawasan</h3>
        <div style="height: 300px;">
            <canvas id="regionChart"></canvas>
        </div>
    </div>

    <!-- Education Chart -->
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Jenjang Pendidikan</h3>
        <div style="height: 300px;">
            <canvas id="educationChart"></canvas>
        </div>
    </div>

    <!-- Classification Chart -->
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Status Keanggotaan</h3>
        <div style="height: 300px;">
            <canvas id="classificationChart"></canvas>
        </div>
    </div>

    <!-- Klaster Keilmuwan Chart -->
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Anggota per Klaster Keilmuwan</h3>
        <div style="height: 300px;">
            <canvas id="klasterChart"></canvas>
        </div>
    </div>

    <!-- REPRO Chart -->
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Status REPRO</h3>
         <div style="height: 300px;">
            <canvas id="reproChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Common Options
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0, 0, 0, 0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { display: false }
            }
        };

        // 1. Region Chart
        const regionCtx = document.getElementById('regionChart').getContext('2d');
        const regionData = @json($regionStats);
        new Chart(regionCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(regionData),
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: Object.values(regionData),
                    backgroundColor: '#6366f1', // Indigo-500
                    borderRadius: 4
                }]
            },
            options: commonOptions
        });

        // 2. Education Chart
        const eduCtx = document.getElementById('educationChart').getContext('2d');
        const eduData = @json($educationStats);
        new Chart(eduCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(eduData),
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: Object.values(eduData),
                    backgroundColor: '#10b981', // Emerald-500
                    borderRadius: 4
                }]
            },
            options: commonOptions
        });

        // 3. Classification Chart
        const classCtx = document.getElementById('classificationChart').getContext('2d');
        const classData = @json($classificationStats);
        new Chart(classCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(classData),
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: Object.values(classData),
                    backgroundColor: '#f59e0b', // Amber-500
                    borderRadius: 4
                }]
            },
            options: commonOptions
        });

        // 4. Klaster Keilmuwan Chart
        const klasterCtx = document.getElementById('klasterChart').getContext('2d');
        const klasterData = @json($klasterStats ?? []);
        new Chart(klasterCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(klasterData),
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: Object.values(klasterData),
                    backgroundColor: '#8b5cf6', // Purple-500
                    borderRadius: 4
                }]
            },
            options: {
                ...commonOptions,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Anggota: ' + context.parsed.y;
                            }
                        }
                    }
                }
            }
        });

        // 5. REPRO Chart (Doughnut for variety/status)
        const reproCtx = document.getElementById('reproChart').getContext('2d');
        const reproData = @json($reproStats);
        new Chart(reproCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(reproData),
                datasets: [{
                    data: Object.values(reproData),
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444'], // Green, Amber, Red
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

// Field Chart logic
        const fieldCtx = document.getElementById('fieldChart').getContext('2d');
        const fieldData = @json($fieldCounts);
        new Chart(fieldCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(fieldData),
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: Object.values(fieldData),
                    backgroundColor: '#3b82f6',
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y', // Horizontal bar chart
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    y: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });

    // Loading functions for backup
    function showLoading() {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) {
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function hideLoading() {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) {
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }
</script>

<style>
@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}
.animate-spin {
    animation: spin 1s linear infinite;
}
</style>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Anggota Terbaru</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No. Anggota</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kawasan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">REPRO</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($recentMembers as $member)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $member->nomeranggota ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $member->nama_depan }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $member->kawasan ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($member->reward_program === 'yes')
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Aktif</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-800 rounded-full">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.members.detail', $member->username) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data anggota</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
