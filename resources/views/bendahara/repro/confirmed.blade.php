@extends('layouts.bendahara')

@section('page-title', 'Anggota REPRO (Confirmed)')

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:16px;">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <h3 class="h4 mb-1 fw-bold text-dark">Daftar Anggota REPRO ({{ $members->count() }})</h3>
                <div class="text-muted small">Pencarian, filter tahun pembayaran, sorting, dan export data.</div>
            </div>
            <a href="{{ route('bendahara.repro.confirmed.export', ['search' => request('search'), 'tahun_bayar' => request('tahun_bayar'), 'sort' => request('sort')]) }}" class="btn btn-success">
                <i class="bi bi-file-earmark-spreadsheet me-2"></i>Download Excel
            </a>
        </div>

        <form method="GET" action="{{ route('bendahara.repro.confirmed') }}" class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama, username, institusi, metode, nominal...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun Membayar</label>
                <select name="tahun_bayar" class="form-select">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunOptions as $tahun)
                        <option value="{{ $tahun }}" {{ request('tahun_bayar') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Sorting</label>
                <select name="sort" class="form-select">
                    <option value="tanggal_desc" {{ request('sort', 'tanggal_desc') === 'tanggal_desc' ? 'selected' : '' }}>Terbaru</option>
                    <option value="tahun_desc" {{ request('sort') === 'tahun_desc' ? 'selected' : '' }}>Tahun Terbaru</option>
                    <option value="tahun_asc" {{ request('sort') === 'tahun_asc' ? 'selected' : '' }}>Tahun Terlama</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('bendahara.repro.confirmed') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Institusi</th>
                        <th>Metode Bayar</th>
                        <th>Nominal</th>
                        <th>Tanggal Bayar</th>
                        <th>Tahun Bayar</th>
                        <th>Masa Berlaku</th>
                        <th>Bukti Transfer</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>{{ trim($member->nama_depan ?? '') ?: '-' }}</td>
                            <td>{{ $member->username ?: '-' }}</td>
                            <td>{{ $member->institusi ?: '-' }}</td>
                            <td>{{ $member->metodebayar ?: '-' }}</td>
                            <td>{{ $member->nominalbayar ?: '-' }}</td>
                            <td>{{ $member->tanggalbayar ?: '-' }}</td>
                            <td>{{ $member->tanggalbayar ? \Carbon\Carbon::parse($member->tanggalbayar)->format('Y') : '-' }}</td>
                            <td>{{ $member->repro_waktuperpanjang ?: '-' }}</td>
                            <td>
                                @if($member->buktibayar)
                                    <a href="{{ route('secure.repro', ['file' => $member->buktibayar]) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-image me-1"></i>Lihat
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td><span class="badge text-bg-success">Confirmed</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">Tidak ada data REPRO confirmed.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
