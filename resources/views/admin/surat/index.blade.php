@extends('layouts.admin')

@section('page-title', 'Verifikasi Surat PDF')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Surat Terverifikasi & QR Code</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Kelola PDF surat bertanda tangan digital QR Code dan pengiriman email resmi ke penerima.</p>
        </div>
        <a href="{{ route('admin.surat.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-medium text-sm transition-colors shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Upload Surat PDF
        </a>
    </div>

    @if(session('success'))
        <div class="m-4 md:m-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="m-4 md:m-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto p-4 md:p-6">
        <table class="w-full datatable stripe hover">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="p-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-300">Nomor & Tanggal</th>
                    <th class="p-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-300">Perihal</th>
                    <th class="p-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-300">Penandatangan</th>
                    <th class="p-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-300">Email Tujuan</th>
                    <th class="p-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-300">Status Email</th>
                    <th class="p-3 text-center text-xs font-semibold uppercase text-gray-600 dark:text-gray-300">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm">
            @forelse($documents as $doc)
                @php
                    $recipients = $doc->recipient_emails;
                    $recipientCount = count($recipients);
                @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="p-3 align-top font-medium text-gray-900 dark:text-white">
                        <div>{{ $doc->nomor_surat }}</div>
                        <div class="text-xs text-gray-500">{{ $doc->tanggal_surat->format('d/m/Y') }}</div>
                        <div class="mt-1"><code class="text-xs text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-gray-700 px-1.5 py-0.5 rounded">{{ $doc->kode_verifikasi }}</code></div>
                    </td>
                    <td class="p-3 align-top text-gray-800 dark:text-gray-200">
                        <div class="font-medium">{{ $doc->perihal }}</div>
                        @if($doc->tujuan)
                            <div class="text-xs text-gray-500">Tujuan: {{ $doc->tujuan }}</div>
                        @endif
                    </td>
                    <td class="p-3 align-top text-gray-700 dark:text-gray-300">
                        <div>{{ $doc->penandatangan ?: '-' }}</div>
                        @if($doc->jabatan_penandatangan)
                            <div class="text-xs text-gray-500">{{ $doc->jabatan_penandatangan }}</div>
                        @endif
                    </td>
                    <td class="p-3 align-top text-gray-700 dark:text-gray-300">
                        @if($recipientCount > 0)
                            <div class="flex flex-col gap-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 w-fit">
                                    {{ $recipientCount }} Email
                                </span>
                                <div class="text-xs text-gray-500 max-w-xs truncate" title="{{ implode(', ', $recipients) }}">
                                    {{ implode(', ', $recipients) }}
                                </div>
                            </div>
                        @else
                            <span class="text-xs text-gray-400 italic">Belum diatur</span>
                        @endif
                        <form action="{{ route('admin.surat.update-email', $doc->id) }}" method="POST" class="mt-2 flex flex-col gap-1">
                            @csrf
                            @method('PUT')
                            <div class="flex gap-1">
                                <input type="text" id="email_input_{{ $doc->id }}" name="email_tujuan" value="{{ $doc->email_tujuan }}" required placeholder="email1@contoh.com, email2@contoh.com" class="min-w-48 rounded border-gray-300 text-xs dark:bg-gray-700 dark:text-white">
                                <button type="button" data-member-picker="#email_input_{{ $doc->id }}" class="px-2 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-xs" title="Pilih email dari data anggota">Cari Anggota</button>
                                <button type="submit" class="px-2 py-1 bg-gray-700 hover:bg-gray-800 text-white rounded text-xs">Atur Email</button>
                            </div>
                        </form>
                    </td>
                    <td class="p-3 align-top text-xs">
                        @if($doc->sent_at)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-100 text-emerald-800">
                                Terkirim: {{ $doc->sent_at->format('d/m/Y H:i') }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-100 text-amber-800">
                                Belum Dikirim
                            </span>
                        @endif
                        @if($doc->last_send_status)
                            <div class="text-[11px] text-gray-500 mt-1 max-w-xs break-words">{{ $doc->last_send_status }}</div>
                        @endif
                    </td>
                    <td class="p-3 align-top text-center space-x-1 whitespace-nowrap">
                        <a href="{{ route('admin.surat.show', $doc->id) }}" class="inline-flex items-center px-2.5 py-1.5 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded text-xs font-medium" title="Detail">
                            Detail
                        </a>
                        <a href="{{ route('admin.surat.download', $doc->id) }}" class="inline-flex items-center px-2.5 py-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded text-xs font-medium" title="Download PDF QR">
                            PDF QR
                        </a>

                        @if($recipientCount > 0)
                            <form action="{{ route('admin.surat.send', $doc->id) }}" method="POST" class="inline" onsubmit="return confirm('Kirim email surat ini sekarang ke {{ $recipientCount }} alamat penerima:\n\n{{ implode('\n', $recipients) }}\n\nLanjutkan?');">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-medium" title="Kirim Email ke Penerima">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    {{ $doc->sent_at ? 'Kirim Ulang' : 'Kirim Email' }}
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.surat.destroy', $doc->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus surat nomor: {{ $doc->nomor_surat }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded text-xs font-medium" title="Hapus">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500 dark:text-gray-400">
                        Belum ada dokumen surat. <a href="{{ route('admin.surat.create') }}" class="text-indigo-600 hover:underline">Upload surat baru</a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('admin.surat.partials.member-picker')
@endsection
