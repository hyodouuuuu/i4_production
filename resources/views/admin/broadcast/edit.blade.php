@extends('layouts.admin')

@section('page-title', 'Edit Broadcast Message')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Broadcast Message</h3>
    </div>
    <div class="p-4 md:p-6">
        <form method="POST" action="{{ route('admin.broadcast.update', $broadcast->id) }}" id="broadcastForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="space-y-6 mb-8">
                <h4 class="text-md font-semibold text-gray-900 dark:text-white mb-4">Informasi Dasar</h4>
                
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Judul Broadcast <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        value="{{ old('title', $broadcast->title) }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Subject Pesan <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="subject" 
                        name="subject" 
                        value="{{ old('subject', $broadcast->subject) }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                    @error('subject')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Isi Pesan <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="message" 
                        name="message" 
                        rows="10"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >{{ old('message', $broadcast->message) }}</textarea>
                    @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Gambar Header / Flyer Email <span class="text-xs text-gray-500 dark:text-gray-400 font-normal">(Opsional - JPG, PNG, WEBP maks 5MB)</span>
                    </label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                        onchange="previewBroadcastImage(this)"
                    >
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @if(!empty($broadcast->image_path))
                        <div class="mt-2 text-xs text-gray-600 dark:text-gray-300">
                            Gambar saat ini: <a href="{{ $broadcast->image_url }}" target="_blank" class="text-indigo-600 underline">{{ $broadcast->image_path }}</a>
                        </div>
                    @endif
                    <div id="imagePreviewContainer" class="mt-3 {{ empty($broadcast->image_path) ? 'hidden' : '' }}">
                        <p class="text-xs text-gray-500 mb-1">Pratinjau Gambar:</p>
                        <img id="imagePreview" src="{{ $broadcast->image_url ?? '' }}" alt="Pratinjau" class="max-h-60 rounded-lg border border-gray-200 dark:border-gray-700 object-contain bg-gray-50 dark:bg-gray-900 p-1">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="from_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nama Pengirim <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="from_name" 
                            name="from_name" 
                            value="{{ old('from_name', $broadcast->from_name) }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        >
                    </div>

                    <div>
                        <label for="from_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Email Pengirim <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="from_email" 
                            name="from_email" 
                            value="{{ old('from_email', $broadcast->from_email) }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        >
                    </div>
                </div>
            </div>

            <!-- Send Type Selection -->
            <div class="space-y-6 mb-8">
                <h4 class="text-md font-semibold text-gray-900 dark:text-white mb-4">Pilih Tipe Pengiriman</h4>

                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-4">
                    <p class="text-sm text-blue-800 dark:text-blue-200">
                        <strong>Info Penerima Email:</strong> Total <strong>{{ number_format($totalEmailCount) }} email aktif</strong> siap menerima broadcast (tersebar di {{ $kawasanOptions->count() }} kawasan, {{ $negaraOptions->count() }} negara, dan {{ $statusKeilmuwanOptions->count() }} klaster keilmuwan).
                    </p>
                </div>

                <div>
                    <label for="send_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tipe Pengiriman <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="send_type"
                        name="send_type"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        onchange="toggleRecipientOptions()"
                    >
                        <option value="all" data-count="{{ $totalEmailCount }}" {{ old('send_type', $broadcast->send_type) === 'all' ? 'selected' : '' }}>Semua Anggota Aktif ({{ number_format($totalEmailCount) }} email)</option>
                        <option value="single" data-count="1" {{ old('send_type', $broadcast->send_type) === 'single' ? 'selected' : '' }}>Single User (1 email)</option>
                        <option value="selected" data-count="0" {{ old('send_type', $broadcast->send_type) === 'selected' ? 'selected' : '' }}>User Terpilih (Multiple)</option>
                        <option value="kawasan" data-count="0" {{ old('send_type', $broadcast->send_type) === 'kawasan' ? 'selected' : '' }}>Berdasarkan Kawasan ({{ $kawasanOptions->count() }} kawasan - {{ number_format($kawasanCounts->sum()) }} email)</option>
                        <option value="negara" data-count="0" {{ old('send_type', $broadcast->send_type) === 'negara' ? 'selected' : '' }}>Berdasarkan Negara ({{ $negaraOptions->count() }} negara - {{ number_format($negaraCounts->sum()) }} email)</option>
                        <option value="klaster" data-count="0" {{ old('send_type', $broadcast->send_type) === 'klaster' ? 'selected' : '' }}>Berdasarkan Klaster Keilmuwan ({{ $statusKeilmuwanOptions->count() }} klaster)</option>
                        <option value="repro_confirmed" data-count="{{ $reproEmailCount }}" {{ old('send_type', $broadcast->send_type) === 'repro_confirmed' ? 'selected' : '' }}>Berdasarkan REPRO Confirmed ({{ number_format($reproEmailCount) }} email)</option>
                    </select>
                </div>

                <!-- Single User Option -->
                <div id="single_user_option" class="hidden">
                    <label for="single_username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih User <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="single_username"
                        name="single_username"
                        onchange="updateRecipientCountPreview()"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="">-- Pilih User --</option>
                        @foreach($members as $member)
                            <option value="{{ $member->username }}" {{ old('single_username', $broadcast->recipient_usernames[0] ?? '') === $member->username ? 'selected' : '' }}>
                                {{ $member->nama_depan }} (@{{ $member->username }}) - {{ $member->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Selected Users Option -->
                <div id="selected_users_option" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih User (Multiple) <span class="text-red-500">*</span>
                    </label>
                    <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4 max-h-64 overflow-y-auto">
                        <div class="mb-2">
                            <input
                                type="text"
                                id="search_members"
                                placeholder="Cari user..."
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
                                onkeyup="filterMembers()"
                            >
                        </div>
                        <div class="space-y-2" id="members_list">
                            @foreach($members as $member)
                                <label class="flex items-center p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="selected_usernames[]"
                                        value="{{ $member->username }}"
                                        onchange="updateRecipientCountPreview()"
                                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 member-checkbox"
                                        {{ in_array($member->username, old('selected_usernames', $broadcast->recipient_usernames ?? [])) ? 'checked' : '' }}
                                    >
                                    <span class="ml-2 text-sm text-gray-900 dark:text-white">
                                        {{ $member->nama_depan }} (@{{ $member->username }}) - {{ $member->email }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Kawasan Option -->
                <div id="kawasan_option" class="hidden">
                    <label for="filter_kawasan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih Kawasan <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="filter_kawasan"
                        name="filter_kawasan"
                        onchange="updateRecipientCountPreview()"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="" data-count="0">-- Pilih Kawasan --</option>
                        @foreach($kawasanOptions as $kawasan)
                            @php $kCount = $kawasanCounts[$kawasan] ?? 0; @endphp
                            <option value="{{ $kawasan }}" data-count="{{ $kCount }}" {{ old('filter_kawasan', $broadcast->recipient_filters['kawasan'] ?? '') === $kawasan ? 'selected' : '' }}>
                                {{ $kawasan }} ({{ number_format($kCount) }} email)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Negara Option -->
                <div id="negara_option" class="hidden">
                    <label for="filter_negara" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih Negara <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="filter_negara"
                        name="filter_negara"
                        onchange="updateRecipientCountPreview()"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="" data-count="0">-- Pilih Negara --</option>
                        @foreach($negaraOptions as $negara)
                            @php $nCount = $negaraCounts[$negara] ?? 0; @endphp
                            <option value="{{ $negara }}" data-count="{{ $nCount }}" {{ old('filter_negara', $broadcast->recipient_filters['negara'] ?? '') === $negara ? 'selected' : '' }}>
                                {{ $negara }} ({{ number_format($nCount) }} email)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Klaster Option -->
                <div id="klaster_option" class="hidden">
                    <label for="filter_klaster" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih Klaster Keilmuwan <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="filter_klaster"
                        name="filter_klaster"
                        onchange="updateRecipientCountPreview()"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="" data-count="0">-- Pilih Klaster Keilmuwan --</option>
                        @foreach($statusKeilmuwanOptions as $klaster)
                            @php $cCount = $klasterCounts[$klaster] ?? 0; @endphp
                            <option value="{{ $klaster }}" data-count="{{ $cCount }}" {{ old('filter_klaster', $broadcast->recipient_filters['klaster'] ?? '') === $klaster ? 'selected' : '' }}>
                                {{ $klaster }} ({{ number_format($cCount) }} email)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Preview Recipients Count -->
            <div id="recipient_preview" class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg hidden">
                <p class="text-sm text-blue-800 dark:text-blue-200">
                    <strong>Preview:</strong> <span id="recipient_count">0</span> penerima akan menerima pesan ini
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.broadcast.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Batal
                </a>
                <button 
                    type="submit" 
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function updateRecipientCountPreview() {
        const sendTypeEl = document.getElementById('send_type');
        const recipientPreview = document.getElementById('recipient_preview');
        const recipientCount = document.getElementById('recipient_count');
        if (!sendTypeEl || !recipientPreview || !recipientCount) return;

        const sendType = sendTypeEl.value;
        if (!sendType) {
            recipientPreview.classList.add('hidden');
            return;
        }

        let count = 0;
        let label = 'penerima';

        switch (sendType) {
            case 'all':
                count = parseInt(sendTypeEl.options[sendTypeEl.selectedIndex]?.dataset?.count || '0', 10);
                label = 'email aktif terdaftar';
                break;

            case 'single':
                const singleUser = document.getElementById('single_username')?.value;
                count = singleUser ? 1 : 0;
                label = 'email terpilih';
                break;

            case 'selected':
                const selected = document.querySelectorAll('.member-checkbox:checked').length;
                count = selected;
                label = 'email terpilih';
                break;

            case 'kawasan':
                const kawasanSelect = document.getElementById('filter_kawasan');
                count = parseInt(kawasanSelect?.options[kawasanSelect.selectedIndex]?.dataset?.count || '0', 10);
                label = `email di kawasan "${kawasanSelect?.value || '-'}"`;
                break;

            case 'negara':
                const negaraSelect = document.getElementById('filter_negara');
                count = parseInt(negaraSelect?.options[negaraSelect.selectedIndex]?.dataset?.count || '0', 10);
                label = `email di negara "${negaraSelect?.value || '-'}"`;
                break;

            case 'klaster':
                const klasterSelect = document.getElementById('filter_klaster');
                count = parseInt(klasterSelect?.options[klasterSelect.selectedIndex]?.dataset?.count || '0', 10);
                label = `email di klaster "${klasterSelect?.value || '-'}"`;
                break;

            case 'repro_confirmed':
                count = parseInt(sendTypeEl.options[sendTypeEl.selectedIndex]?.dataset?.count || '0', 10);
                label = 'email anggota REPRO confirmed';
                break;
        }

        recipientCount.textContent = `${count.toLocaleString()} ${label}`;
        recipientPreview.classList.remove('hidden');
    }

    function toggleRecipientOptions() {
        const sendType = document.getElementById('send_type').value;

        document.getElementById('single_user_option').classList.add('hidden');
        document.getElementById('selected_users_option').classList.add('hidden');
        document.getElementById('kawasan_option').classList.add('hidden');
        document.getElementById('negara_option').classList.add('hidden');
        document.getElementById('klaster_option').classList.add('hidden');

        if (sendType === 'single') {
            document.getElementById('single_user_option').classList.remove('hidden');
        } else if (sendType === 'selected') {
            document.getElementById('selected_users_option').classList.remove('hidden');
        } else if (sendType === 'kawasan') {
            document.getElementById('kawasan_option').classList.remove('hidden');
        } else if (sendType === 'negara') {
            document.getElementById('negara_option').classList.remove('hidden');
        } else if (sendType === 'klaster') {
            document.getElementById('klaster_option').classList.remove('hidden');
        }

        updateRecipientCountPreview();
    }

    function filterMembers() {
        const search = document.getElementById('search_members').value.toLowerCase();
        const members = document.querySelectorAll('#members_list label');

        members.forEach(member => {
            const text = member.textContent.toLowerCase();
            if (text.includes(search)) {
                member.style.display = 'flex';
            } else {
                member.style.display = 'none';
            }
        });
    }

    function previewBroadcastImage(input) {
        const container = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');

        if (!input.files || !input.files[0]) {
            return;
        }

        preview.src = URL.createObjectURL(input.files[0]);
        container.classList.remove('hidden');
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleRecipientOptions();
    });
</script>
@endpush
@endsection
