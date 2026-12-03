@extends('layouts.sdm')

@section('title', 'Dashboard SDM')
@section('page-title', 'Dashboard SDM')

@section('content')
<div class="space-y-6">
    <!-- Header Info -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2 text-dark">Dashboard SDM</h1>
                <p class="text-dark text-lg">Panel Manajemen SDM</p>
            </div>
            <div class="bg-white/20 rounded-lg p-4 backdrop-blur-sm">
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-6 mb-8">
        <div class="rounded-4 p-4 p-lg-5 shadow-sm text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #2563eb 100%);">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-white-50 text-sm mb-1">Total Anggota Aktif</p>
                    <p class="display-6 fw-bold text-white mb-0">{{ number_format($stats['total_members']) }}</p>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:rgba(255,255,255,.18);">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-8">
        <!-- Field Chart (Full Width) -->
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

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Members -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Anggota Terbaru</h3>
                    <a href="{{ route('sdm.members') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">
                        Lihat semua
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentMembers as $member)
                    <div class="flex items-center space-x-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                        <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white text-sm font-bold">
                            {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $member->nama_depan }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $member->username }}</p>
                        </div>
                        <a href="{{ route('sdm.members.detail', $member->username) }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">Tidak ada anggota</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Broadcasts -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Broadcast Terbaru</h3>
                    <a href="{{ route('sdm.broadcast.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">
                        Lihat semua
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentBroadcasts as $broadcast)
                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $broadcast->title }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $broadcast->created_at->format('d M Y') }}</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium mt-2
                            {{ $broadcast->status === 'sent' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : '' }}
                            {{ $broadcast->status === 'sending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : '' }}
                            {{ $broadcast->status === 'failed' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : '' }}
                        ">
                            {{ ucfirst($broadcast->status) }}
                        </span>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">Tidak ada broadcast</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent News -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Berita Terbaru</h3>
                    <a href="{{ route('sdm.news.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">
                        Lihat semua
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentNews as $news)
                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $news->judul_news }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $news->date_news ? \Carbon\Carbon::parse($news->date_news)->format('d M Y') : '-' }}</p>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">Tidak ada berita</p>
                    @endforelse
                </div>
            </div>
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
        const regionData = @json($regionStats ?? []);
        new Chart(regionCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(regionData),
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: Object.values(regionData),
                    backgroundColor: '#6366f1',
                    borderRadius: 4
                }]
            },
            options: commonOptions
        });

        // 2. Education Chart
        const eduCtx = document.getElementById('educationChart').getContext('2d');
        const eduData = @json($educationStats ?? []);
        new Chart(eduCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(eduData),
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: Object.values(eduData),
                    backgroundColor: '#10b981',
                    borderRadius: 4
                }]
            },
            options: commonOptions
        });

        // 3. Classification Chart
        const classCtx = document.getElementById('classificationChart').getContext('2d');
        const classData = @json($classificationStats ?? []);
        new Chart(classCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(classData),
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: Object.values(classData),
                    backgroundColor: '#f59e0b',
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
                    backgroundColor: '#8b5cf6',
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

        // 5. REPRO Chart (Doughnut)
        const reproCtx = document.getElementById('reproChart').getContext('2d');
        const reproData = @json($reproStats ?? []);
        new Chart(reproCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(reproData),
                datasets: [{
                    data: Object.values(reproData),
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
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

        // Field Chart
        const fieldCtx = document.getElementById('fieldChart').getContext('2d');
        const fieldData = @json($fieldCounts ?? []);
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
                ...commonOptions,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection
