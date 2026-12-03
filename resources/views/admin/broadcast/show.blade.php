@extends('layouts.admin')

@section('page-title', 'Detail Broadcast Message')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Broadcast Message</h3>
        <div class="flex items-center space-x-2">
            @if($broadcast->status === 'draft')
                <a href="{{ route('admin.broadcast.edit', $broadcast->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>
                <form action="{{ route('admin.broadcast.send', $broadcast) }}" method="POST" class="inline">
                    @csrf
                    <button 
                        type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors"
                        onclick="return confirm('Apakah Anda yakin ingin mengirim broadcast ini?')"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Kirim
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.broadcast.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                Kembali
            </a>
        </div>
    </div>
    <div class="p-4 md:p-6">
        <div class="space-y-6">
            <!-- Basic Information -->
            <div>
                <h4 class="text-md font-semibold text-gray-900 dark:text-white mb-4">Informasi Broadcast</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul</label>
                        <p class="text-gray-900 dark:text-white">{{ $broadcast->title }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject</label>
                        <p class="text-gray-900 dark:text-white">{{ $broadcast->subject }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tipe Pengiriman</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($broadcast->send_type === 'all') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                            @elseif($broadcast->send_type === 'single') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                            @elseif($broadcast->send_type === 'selected') bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200
                            @elseif($broadcast->send_type === 'kawasan') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                            @elseif($broadcast->send_type === 'negara') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                            @else bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200
                            @endif">
                            @if($broadcast->send_type === 'all') Semua Anggota
                            @elseif($broadcast->send_type === 'single') Single User
                            @elseif($broadcast->send_type === 'selected') User Terpilih
                            @elseif($broadcast->send_type === 'kawasan') Kawasan: {{ $broadcast->recipient_filters['kawasan'] ?? '-' }}
                            @elseif($broadcast->send_type === 'negara') Negara: {{ $broadcast->recipient_filters['negara'] ?? '-' }}
                            @else Klaster: {{ $broadcast->recipient_filters['klaster'] ?? '-' }}
                            @endif
                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        @if($broadcast->status === 'sent')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                Terkirim
                            </span>
                        @elseif($broadcast->status === 'draft')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                Draft
                            </span>
                        @elseif($broadcast->status === 'sending')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                Mengirim
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                Gagal
                            </span>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Penerima</label>
                        <p class="text-gray-900 dark:text-white">
                            {{ number_format($broadcast->total_sent) }} / {{ number_format($broadcast->total_recipients) }} berhasil dikirim
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dibuat</label>
                        <p class="text-gray-900 dark:text-white">
                            {{ $broadcast->created_at->format('d M Y H:i') }}
                            @if($broadcast->creator)
                                oleh {{ $broadcast->creator->name }}
                            @endif
                        </p>
                    </div>
                    @if($broadcast->sent_at)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dikirim</label>
                        <p class="text-gray-900 dark:text-white">
                            {{ $broadcast->sent_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Message Content -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Isi Pesan</label>
                @if(!empty($broadcast->image_path))
                    <div class="mb-4">
                        <img src="{{ $broadcast->image_url }}" alt="{{ $broadcast->subject }}" class="max-h-72 rounded-lg border border-gray-200 dark:border-gray-700 object-contain bg-white dark:bg-gray-800 p-2">
                    </div>
                @endif
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg border border-gray-200 dark:border-gray-600">
                    <div class="prose prose-lg dark:prose-invert max-w-none">
                        {!! $broadcast->message !!}
                    </div>
                </div>
            </div>

            <!-- Recipients List -->
            @if($recipients->count() > 0)
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Daftar Penerima ({{ $recipients->count() }})
                </label>
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 max-h-96 overflow-y-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-600 sticky top-0">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Nama</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Username</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Kawasan</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Negara</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                            @foreach($recipients as $recipient)
                            <tr class="hover:bg-gray-100 dark:hover:bg-gray-600">
                                <td class="px-4 py-2 text-gray-900 dark:text-white">{{ $recipient->nama_depan ?? '-' }}</td>
                                <td class="px-4 py-2 text-gray-900 dark:text-white">@{{ $recipient->username }}</td>
                                <td class="px-4 py-2 text-gray-900 dark:text-white">{{ $recipient->kawasan ?? '-' }}</td>
                                <td class="px-4 py-2 text-gray-900 dark:text-white">{{ $recipient->negara_domisili ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
