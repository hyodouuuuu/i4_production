@extends('layouts.admin')

@section('page-title', 'Kelola Peserta & e-Sertifikat')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.events.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-900">&larr; Kembali ke Daftar Event</a>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mt-1">Peserta: {{ $event->title }}</h3>
            <p class="text-sm text-gray-500">Tanggal: {{ $event->event_date->isoFormat('D MMMM YYYY') }} | Total Pendaftar: {{ $registrations->total() }}</p>
        </div>

        <div class="flex items-center space-x-3">
            <form action="{{ route('admin.events.notifications.retry', $event->id_event) }}" method="POST" data-confirm="Kirim ulang hanya email yang gagal atau belum dikirim?">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-bold transition-colors shadow-sm">
                    Retry Email Gagal/Tertunda
                </button>
            </form>
            <form action="{{ route('admin.events.generate-certificates', $event->id_event) }}" method="POST" data-confirm="Terbitkan e-Sertifikat otomatis untuk seluruh peserta yang berstatus HADIR?">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-bold transition-colors shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Terbitkan e-Sertifikat Otomatis
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 m-4 bg-green-50 text-green-700 border border-green-200 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 m-4 bg-red-50 text-red-700 border border-red-200 rounded-lg">
        {{ session('error') }}
    </div>
    @endif

    <div class="overflow-x-auto p-4 md:p-6">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3">Kode Registrasi</th>
                    <th class="px-4 py-3">Nama & Email</th>
                    <th class="px-4 py-3">Email Event</th>
                    <th class="px-4 py-3">Institusi</th>
                    <th class="px-4 py-3 text-center">Kehadiran</th>
                    <th class="px-4 py-3">No. Sertifikat</th>
                    <th class="px-4 py-3 text-center">Aksi / Unduh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($registrations as $reg)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="px-4 py-3 font-mono text-xs font-bold text-gray-900 dark:text-white">
                        {{ $reg->registration_code }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-bold text-gray-900 dark:text-white">{{ $reg->name }}</div>
                        <div class="text-xs text-gray-500">{{ $reg->email }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        @php
                            $delivery = $reg->notificationDelivery;
                        @endphp
                        @if(!$delivery)
                            <span class="text-gray-500">Belum diproses</span>
                        @else
                            @php
                                $deliveryLabels = [
                                    'pending' => 'Dalam antrean',
                                    'sent' => 'Terkirim',
                                    'failed' => 'Gagal',
                                    'invalid' => 'Email tidak valid',
                                    'duplicate' => 'Email duplikat',
                                    'test_skipped' => 'Dilewati (mode uji)',
                                ];
                            @endphp
                            <span class="{{ $delivery->status === 'sent' ? 'text-green-700' : ($delivery->status === 'failed' ? 'text-red-700' : 'text-gray-600') }}">
                                {{ $deliveryLabels[$delivery->status] ?? $delivery->status }}
                            </span>
                            @if($delivery->sent_at)
                                <div class="text-gray-500">{{ $delivery->sent_at->format('d/m/Y H:i') }}</div>
                            @elseif($delivery->error)
                                <div class="text-red-600" title="{{ $delivery->error }}">{{ \Illuminate\Support\Str::limit($delivery->error, 60) }}</div>
                            @endif
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        {{ $reg->institution ?? '-' }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <form action="{{ route('admin.events.registrations.toggle-attendance', $reg->id_registration) }}" method="POST">
                            @csrf
                            @if($reg->attendance_status === 'attended')
                            <button type="submit" class="px-3 py-1 bg-green-100 text-green-800 border border-green-300 hover:bg-green-200 rounded-full text-xs font-bold transition-colors" title="Klik untuk ubah ke Terdaftar">
                                ✓ HADIR
                            </button>
                            @else
                            <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 border border-gray-300 hover:bg-gray-200 rounded-full text-xs font-bold transition-colors" title="Klik untuk konfirmasi Hadir">
                                Terdaftar (Belum Presensi)
                            </button>
                            @endif
                        </form>
                    </td>
                    <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-300">
                        {{ $reg->certificate_number ?? '-' }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($reg->attendance_status === 'attended')
                        <a href="{{ route('events.certificate.download', $reg->registration_code) }}" class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded text-xs font-semibold">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Unduh Sertifikat
                        </a>
                        @else
                        <span class="text-xs text-gray-400 font-italic">Perlu Presensi Hadir</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada peserta yang mendaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
        {{ $registrations->links() }}
    </div>
</div>
@endsection
