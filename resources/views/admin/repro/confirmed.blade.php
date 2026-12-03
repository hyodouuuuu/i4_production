@extends('layouts.admin')

@section('page-title', 'Anggota REPRO (Confirmed)')

@section('content')
<style>
    .repro-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .repro-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
    }

    .repro-title {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #111827;
    }

    .repro-table-wrap {
        padding: 20px;
        overflow-x: auto;
    }

    .repro-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1200px;
        background: #ffffff;
    }

    .repro-table thead th {
        background: #eef2f7;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        text-align: left;
        padding: 14px 12px;
        border-bottom: 1px solid #dbe2ea;
        white-space: nowrap;
    }

    .repro-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf2f7;
        vertical-align: top;
        font-size: 14px;
        color: #1f2937;
    }

    .repro-table tbody tr:hover {
        background: #f8fafc;
    }

    .repro-name {
        font-weight: 700;
        color: #111827;
    }

    .repro-email {
        color: #2563eb;
        word-break: break-word;
    }

    .repro-money {
        font-weight: 700;
        color: #15803d;
    }

    .repro-muted {
        color: #6b7280;
    }

    .repro-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        white-space: nowrap;
    }

    .repro-link {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        color: #1d4ed8;
        background: #dbeafe;
        border: 1px solid #bfdbfe;
        text-decoration: none;
        white-space: nowrap;
    }

    .repro-link:hover {
        background: #bfdbfe;
        color: #1e40af;
    }

    .repro-empty {
        text-align: center;
        color: #6b7280;
        padding: 28px 12px;
    }
</style>

<div class="repro-card">
    <div class="repro-card-header">
        <h3 class="repro-title">Daftar Anggota REPRO ({{ $members->count() }})</h3>
        <a href="{{ route('admin.repro.confirmed.export') }}" class="repro-link" style="text-decoration:none;">
            Download Excel Template
        </a>
    </div>

    <div class="repro-table-wrap">
        <table class="datatable stripe hover repro-table" style="table-layout: auto;">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Institusi</th>
                    <th>Metode Bayar</th>
                    <th>Nominal</th>
                    <th>Tanggal Bayar</th>
                    <th>Tahun</th>
                    <th>Masa Berlaku</th>
                    <th>Status</th>
                    <th class="no-export no-search" style="text-align:center;">Bukti</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td class="repro-name">
                        {{ trim(($member->nama_depan ?? '') . ' ' . ($member->nama_belakang ?? '')) ?: '-' }}
                    </td>
                    <td>{{ $member->username ?? '-' }}</td>
                    <td class="repro-email">{{ optional($member->user)->email ?? '-' }}</td>
                    <td>{{ $member->institusi ?? '-' }}</td>
                    <td>{{ $member->metodebayar ?? '-' }}</td>
                    <td class="repro-money">{{ $member->nominalbayar ?? '-' }}</td>
                    <td>{{ $member->tanggalbayar ? \Carbon\Carbon::parse($member->tanggalbayar)->format('d M Y') : '-' }}</td>
                    <td>{{ $member->tahunbayar ?? '-' }}</td>
                    <td>
                        @if($member->repro_waktuperpanjang)
                            {{ \Carbon\Carbon::parse($member->repro_waktuperpanjang)->format('d M Y') }}
                        @elseif($member->repro_waktubayar)
                            {{ \Carbon\Carbon::parse($member->repro_waktubayar)->format('d M Y') }}
                        @else
                            <span class="repro-muted">-</span>
                        @endif
                    </td>
                    <td><span class="repro-badge">Confirmed</span></td>
                    <td style="text-align:center;">
                        @if($member->buktibayar)
                            <a href="{{ route('secure.repro', ['file' => $member->buktibayar]) }}" target="_blank" class="repro-link">Lihat Bukti</a>
                        @else
                            <span class="repro-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="repro-empty">Belum ada anggota REPRO yang terkonfirmasi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection







