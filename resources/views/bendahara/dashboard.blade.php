@extends('layouts.bendahara')

@section('title', 'Dashboard Bendahara')
@section('page-title', 'Dashboard Bendahara')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #1d4ed8 0%, #4338ca 100%); color: #fff; border-radius: 18px;">
        <div class="card-body p-4 p-lg-5 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
            <div>
                <h1 class="h2 fw-bold mb-2 text-white">Dashboard Bendahara</h1>
                <div class="text-white-50 mb-1">Panel Manajemen REPRO</div>
                <div class="small text-white-50">Kelola konfirmasi pembayaran dan data anggota REPRO.</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('bendahara.repro.confirmation') }}" class="btn btn-light text-primary fw-semibold">
                    <i class="bi bi-hourglass-split me-2"></i>Konfirmasi REPRO
                </a>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:72px;height:72px;background:rgba(255,255,255,.18);">
                    <i class="bi bi-cash-coin" style="font-size:2rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius:16px; border-left:4px solid #ffc107 !important;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">Menunggu Konfirmasi</div>
                        <div class="display-6 fw-bold text-dark mt-2">{{ $pendingCount }}</div>
                        <a href="{{ route('bendahara.repro.confirmation') }}" class="text-decoration-none text-warning fw-semibold small">Lihat detail</a>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:#fff3cd;color:#b58105;">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius:16px; border-left:4px solid #198754 !important;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">Terkonfirmasi</div>
                        <div class="display-6 fw-bold text-dark mt-2">{{ $confirmedCount }}</div>
                        <a href="{{ route('bendahara.repro.confirmed') }}" class="text-decoration-none text-success fw-semibold small">Lihat detail</a>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:#d1e7dd;color:#146c43;">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius:16px; border-left:4px solid #0d6efd !important;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">Total REPRO</div>
                        <div class="display-6 fw-bold text-dark mt-2">{{ $totalRepro }}</div>
                        <span class="text-primary fw-semibold small">Semua pendaftar REPRO</span>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:#cfe2ff;color:#0d6efd;">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h2 class="h4 mb-1 text-dark fw-bold">Pengajuan REPRO Terbaru</h2>
                    <p class="text-muted small mb-0">Daftar anggota yang menunggu konfirmasi pembayaran.</p>
                </div>
                <div class="card-body p-4">
                    @if($recentPending->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Metode</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPending as $member)
                                        <tr>
                                            <td class="fw-semibold text-dark">{{ $member->nama_depan ?: '-' }}</td>
                                            <td>{{ $member->username }}</td>
                                            <td>{{ $member->tanggalbayar ?: '-' }}</td>
                                            <td>{{ $member->metodebayar ?: '-' }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('bendahara.repro.confirmation') }}" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-eye me-1"></i>Lihat
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                            Tidak ada pengajuan REPRO yang menunggu konfirmasi.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold text-dark mb-3">Aksi Cepat</h3>
                    <div class="d-grid gap-2">
                        <a href="{{ route('bendahara.repro.confirmation') }}" class="btn btn-success">
                            <i class="bi bi-hourglass-split me-2"></i>Konfirmasi Pembayaran
                        </a>
                        <a href="{{ route('bendahara.repro.confirmed') }}" class="btn btn-outline-success">
                            <i class="bi bi-check-circle me-2"></i>Data REPRO Terkonfirmasi
                        </a>
                        <a href="{{ route('bendahara.change-password') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-key me-2"></i>Ganti Password
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold text-dark mb-3">Ringkasan</h3>
                    <div class="mb-3 d-flex justify-content-between">
                        <span class="text-muted">Pending</span>
                        <span class="fw-semibold text-warning">{{ $pendingCount }}</span>
                    </div>
                    <div class="mb-3 d-flex justify-content-between">
                        <span class="text-muted">Confirmed</span>
                        <span class="fw-semibold text-success">{{ $confirmedCount }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total</span>
                        <span class="fw-semibold text-primary">{{ $totalRepro }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection