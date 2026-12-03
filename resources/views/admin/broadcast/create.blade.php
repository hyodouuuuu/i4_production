@extends('layouts.admin')

@section('page-title', 'Buat Broadcast Message')

@section('content')
@if(session('success') || session('error'))
<div id="broadcastResultModal" class="fixed inset-0 z-50">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-md p-6 text-center">
            <div class="mx-auto mb-4 w-16 h-16 rounded-full flex items-center justify-center {{ session('success') ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                @if(session('success'))
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                @else
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                @endif
            </div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ session('success') ? 'Broadcast Terkirim' : 'Broadcast Gagal' }}</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-5">{{ session('success') ?? session('error') }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Anda akan diarahkan kembali...</p>
            <button type="button" onclick="window.location.href='{{ route('admin.broadcast.index') }}'" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Kembali Sekarang</button>
        </div>
    </div>
</div>
<script>
setTimeout(function () {
    window.location.href = '{{ route('admin.broadcast.index') }}';
}, 2500);
</script>
@endif

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Buat Broadcast Message Baru</h3>
    </div>
    <div class="p-4 md:p-6">
        <form method="POST" action="{{ route('admin.broadcast.store') }}" id="broadcastForm" enctype="multipart/form-data">
            @csrf

            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <p class="text-sm font-semibold text-red-800 dark:text-red-200 mb-2">Terdapat kesalahan:</p>
                <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-300">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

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
                        value="{{ old('title') }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        placeholder="Contoh: Pengumuman Event I4 Indonesia 2026"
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
                        value="{{ old('subject') }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        placeholder="Contoh: Undangan Event I4 Indonesia 2026"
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
                        placeholder="Tulis isi pesan broadcast di sini..."
                    >{{ old('message') }}</textarea>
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
                    <div id="imagePreviewContainer" class="mt-3 hidden">
                        <p class="text-xs text-gray-500 mb-1">Pratinjau Gambar:</p>
                        <img id="imagePreview" src="" alt="Pratinjau" class="max-h-60 rounded-lg border border-gray-200 dark:border-gray-700 object-contain bg-gray-50 dark:bg-gray-900 p-1">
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
                            value="{{ old('from_name', 'Admin I4 Indonesia') }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        >
                        @error('from_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="from_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Email Pengirim <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="from_email" 
                            name="from_email" 
                            value="{{ old('from_email', 'sdm@i4indonesia.org') }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        >
                        @error('from_email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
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
                        <option value="">-- Pilih Tipe Pengiriman --</option>
                        <option value="all" data-count="{{ $totalEmailCount }}" {{ old('send_type') === 'all' ? 'selected' : '' }}>Semua Anggota Aktif ({{ number_format($totalEmailCount) }} email)</option>
                        <option value="single" data-count="1" {{ old('send_type') === 'single' ? 'selected' : '' }}>Single User (1 email)</option>
                        <option value="selected" data-count="0" {{ old('send_type') === 'selected' ? 'selected' : '' }}>Beberapa User (pilih user manual)</option>
                        <option value="individual_email" data-count="0" {{ old('send_type') === 'individual_email' ? 'selected' : '' }}>Email Individu / Beberapa Email (input langsung)</option>
                        <option value="kawasan" data-count="0" {{ old('send_type') === 'kawasan' ? 'selected' : '' }}>Berdasarkan Kawasan ({{ $kawasanOptions->count() }} kawasan - {{ number_format($kawasanCounts->sum()) }} email)</option>
                        <option value="negara" data-count="0" {{ old('send_type') === 'negara' ? 'selected' : '' }}>Berdasarkan Negara ({{ $negaraOptions->count() }} negara - {{ number_format($negaraCounts->sum()) }} email)</option>
                        <option value="klaster" data-count="0" {{ old('send_type') === 'klaster' ? 'selected' : '' }}>Berdasarkan Klaster Keilmuwan ({{ $statusKeilmuwanOptions->count() }} klaster)</option>
                        <option value="repro_confirmed" data-count="{{ $reproEmailCount }}" {{ old('send_type') === 'repro_confirmed' ? 'selected' : '' }}>Berdasarkan REPRO Confirmed ({{ number_format($reproEmailCount) }} email)</option>
                    </select>
                    @error('send_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Single User Option -->
                <div id="single_user_option" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih Email User <span class="text-red-500">*</span>
                    </label>
                    <input type="hidden" id="single_username" name="single_username" value="{{ old('single_username') }}">
                    <div class="flex gap-2">
                        <input id="single_user_display" type="text" readonly class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white bg-gray-50" placeholder="Belum ada email dipilih">
                        <button type="button" onclick="openUserPicker('single')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Pilih Email</button>
                    </div>
                    @error('single_username')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Selected Users Option -->
                <div id="selected_users_option" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih Beberapa Email User <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-2 mb-3">
                        <button type="button" onclick="openUserPicker('multiple')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Pilih Email</button>
                    </div>
                    <div id="selected_users_hidden"></div>
                    <div id="selected_users_preview" class="border border-gray-300 dark:border-gray-600 rounded-lg p-3 min-h-[56px] bg-gray-50 dark:bg-gray-700"></div>
                    @error('selected_usernames')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Individual Email Option -->
                <div id="individual_email_option" class="hidden">
                    <label for="email_addresses" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email Tujuan <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-2 mb-3">
                        <button type="button" onclick="openUserPicker('emails')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Pilih Email User</button>
                    </div>
                    <textarea
                        id="email_addresses"
                        name="email_addresses"
                        rows="4"
                        oninput="updateRecipientCountPreview()"
                        class="no-wysiwyg w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                        placeholder="Masukkan satu atau beberapa email, pisahkan dengan koma&#10;contoh: user1@email.com, user2@email.com"
                    >{{ old('email_addresses') }}</textarea>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Bisa isi manual atau pilih dari modal pencarian email user.</p>
                    @error('email_addresses')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kawasan Option -->
                <div id="kawasan_option" class="hidden">
                    <label for="filter_kawasan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih Kawasan <span class="text-red-500">*</span>
                        <span class="text-xs text-gray-500">({{ $kawasanOptions->count() }} kawasan tersedia)</span>
                    </label>
                    <select
                        id="filter_kawasan"
                        name="filter_kawasan"
                        onchange="updateRecipientCountPreview()"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="" data-count="0">-- Pilih Kawasan --</option>
                        @forelse($kawasanOptions as $kawasan)
                            @php $kCount = $kawasanCounts[$kawasan] ?? 0; @endphp
                            <option value="{{ $kawasan }}" data-count="{{ $kCount }}" {{ old('filter_kawasan') === $kawasan ? 'selected' : '' }}>
                                {{ $kawasan }} ({{ number_format($kCount) }} email)
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada kawasan tersedia</option>
                        @endforelse
                    </select>
                    @error('filter_kawasan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Negara Option -->
                <div id="negara_option" class="hidden">
                    <label for="filter_negara" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih Negara <span class="text-red-500">*</span>
                        <span class="text-xs text-gray-500">({{ $negaraOptions->count() }} negara tersedia)</span>
                    </label>
                    <select
                        id="filter_negara"
                        name="filter_negara"
                        onchange="updateRecipientCountPreview()"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="" data-count="0">-- Pilih Negara --</option>
                        @forelse($negaraOptions as $negara)
                            @php $nCount = $negaraCounts[$negara] ?? 0; @endphp
                            <option value="{{ $negara }}" data-count="{{ $nCount }}" {{ old('filter_negara') === $negara ? 'selected' : '' }}>
                                {{ $negara }} ({{ number_format($nCount) }} email)
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada negara tersedia</option>
                        @endforelse
                    </select>
                    @error('filter_negara')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Klaster Option -->
                <div id="klaster_option" class="hidden">
                    <label for="filter_klaster" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih Klaster Keilmuwan <span class="text-red-500">*</span>
                        <span class="text-xs text-gray-500">({{ $statusKeilmuwanOptions->count() }} klaster tersedia)</span>
                    </label>
                    <select
                        id="filter_klaster"
                        name="filter_klaster"
                        onchange="updateRecipientCountPreview()"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="" data-count="0">-- Pilih Klaster Keilmuwan --</option>
                        @forelse($statusKeilmuwanOptions as $klaster)
                            @php $cCount = $klasterCounts[$klaster] ?? 0; @endphp
                            <option value="{{ $klaster }}" data-count="{{ $cCount }}" {{ old('filter_klaster') === $klaster ? 'selected' : '' }}>
                                {{ $klaster }} ({{ number_format($cCount) }} email)
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada klaster tersedia</option>
                        @endforelse
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Menghitung anggota aktif dengan email valid pada status keilmuwan atau bidang ilmu terkait.
                    </p>
                    @error('filter_klaster')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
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
                    Kirim Broadcast
                </button>
            </div>
        </form>
    </div>
</div>

<!-- User Email Picker Modal -->
<div id="userPickerModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeUserPicker()"></div>
    <div class="relative flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl overflow-hidden" style="width: 60vw; height: 70vh; max-width: 60vw; max-height: 70vh;">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pilih Email User</h3>
                <button type="button" onclick="closeUserPicker()" class="text-gray-500 hover:text-gray-700 dark:text-gray-300">✕</button>
            </div>
            <div class="p-6" style="height: calc(70vh - 73px); overflow: hidden;">
                <input type="text" id="userPickerSearch" placeholder="Cari nama, username, atau email..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg mb-4 dark:bg-gray-700 dark:text-white" onkeyup="filterUserPicker()">
                <div id="userPickerList" class="space-y-2 overflow-y-auto" style="height: calc(70vh - 155px);"></div>
            </div>
        </div>
    </div>
</div>

<script>
    const broadcastMembers = @json($members);
    let pickerMode = null;

    function renderUserPicker(items = broadcastMembers) {
        const list = document.getElementById('userPickerList');
        if (!list) return;
        list.innerHTML = '';
        items.forEach(member => {
            const email = member.email || '';
            const row = document.createElement('button');
            row.type = 'button';
            row.className = 'w-full text-left p-3 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700';
            row.innerHTML = `
                <div class="font-medium text-gray-900 dark:text-white">${member.nama_depan ?? 'N/A'}</div>
                <div class="text-sm text-gray-600 dark:text-gray-300">@${member.username} • ${email || 'tanpa email'}</div>
                <div class="text-xs text-gray-500">${member.kawasan ?? '-'} • ${member.status_keilmuwan ?? '-'}</div>
            `;
            row.onclick = () => chooseUser(member);
            list.appendChild(row);
        });
    }

    function openUserPicker(mode) {
        pickerMode = mode;
        document.getElementById('userPickerModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        document.getElementById('userPickerSearch').value = '';
        renderUserPicker();
    }

    function closeUserPicker() {
        document.getElementById('userPickerModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    function filterUserPicker() {
        const q = document.getElementById('userPickerSearch').value.toLowerCase();
        const filtered = broadcastMembers.filter(member => {
            return (member.nama_depan || '').toLowerCase().includes(q)
                || (member.username || '').toLowerCase().includes(q)
                || (member.email || '').toLowerCase().includes(q);
        });
        renderUserPicker(filtered);
    }

    function chooseUser(member) {
        if (pickerMode === 'single') {
            document.getElementById('single_username').value = member.username;
            document.getElementById('single_user_display').value = `${member.nama_depan ?? 'N/A'} - ${member.email}`;
            closeUserPicker();
        } else if (pickerMode === 'multiple') {
            const hidden = document.getElementById('selected_users_hidden');
            const preview = document.getElementById('selected_users_preview');
            const exists = hidden.querySelector(`input[value="${member.username}"]`);
            if (!exists) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'selected_usernames[]';
                input.value = member.username;
                hidden.appendChild(input);

                const chip = document.createElement('span');
                chip.className = 'inline-flex items-center gap-2 px-3 py-1 mr-2 mb-2 bg-indigo-100 text-indigo-800 rounded-full text-sm';
                chip.dataset.username = member.username;
                chip.innerHTML = `${member.nama_depan ?? 'N/A'} - ${member.email} <button type="button" onclick="removeSelectedUser('${member.username}')">×</button>`;
                preview.appendChild(chip);
            }
        } else if (pickerMode === 'emails') {
            const textarea = document.getElementById('email_addresses');
            const current = textarea.value.split(',').map(v => v.trim()).filter(Boolean);
            if (member.email && !current.includes(member.email)) {
                current.push(member.email);
                textarea.value = current.join(', ');
            }
        }
        updateRecipientCountPreview();
    }

    function removeSelectedUser(username) {
        const hidden = document.getElementById('selected_users_hidden');
        const input = hidden.querySelector(`input[value="${username}"]`);
        if (input) input.remove();
        const chip = document.querySelector(`#selected_users_preview [data-username="${username}"]`);
        if (chip) chip.remove();
        updateRecipientCountPreview();
    }
</script>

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
                const selectedUsers = document.querySelectorAll('#selected_users_hidden input[name="selected_usernames[]"]');
                count = selectedUsers.length;
                label = 'email user terpilih';
                break;

            case 'individual_email':
                const rawEmails = (document.getElementById('email_addresses')?.value || '')
                    .split(',')
                    .map(e => e.trim().toLowerCase())
                    .filter(e => e.length > 3 && e.includes('@') && e.includes('.'));
                const uniqueEmails = [...new Set(rawEmails)];
                count = uniqueEmails.length;
                label = 'alamat email valid';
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
        const sendTypeEl = document.getElementById('send_type');
        if (!sendTypeEl) return;

        const sendType = sendTypeEl.value;

        // Get all option elements
        const singleUserOption = document.getElementById('single_user_option');
        const selectedUsersOption = document.getElementById('selected_users_option');
        const individualEmailOption = document.getElementById('individual_email_option');
        const kawasanOption = document.getElementById('kawasan_option');
        const negaraOption = document.getElementById('negara_option');
        const klasterOption = document.getElementById('klaster_option');

        // Hide all options first
        if (singleUserOption) singleUserOption.classList.add('hidden');
        if (selectedUsersOption) selectedUsersOption.classList.add('hidden');
        if (individualEmailOption) individualEmailOption.classList.add('hidden');
        if (kawasanOption) kawasanOption.classList.add('hidden');
        if (negaraOption) negaraOption.classList.add('hidden');
        if (klasterOption) klasterOption.classList.add('hidden');

        // Show relevant option based on send type
        if (sendType === 'single' && singleUserOption) {
            singleUserOption.classList.remove('hidden');
        } else if (sendType === 'selected' && selectedUsersOption) {
            selectedUsersOption.classList.remove('hidden');
        } else if (sendType === 'individual_email' && individualEmailOption) {
            individualEmailOption.classList.remove('hidden');
        } else if (sendType === 'kawasan' && kawasanOption) {
            kawasanOption.classList.remove('hidden');
        } else if (sendType === 'negara' && negaraOption) {
            negaraOption.classList.remove('hidden');
        } else if (sendType === 'klaster' && klasterOption) {
            klasterOption.classList.remove('hidden');
        }

        updateRecipientCountPreview();
    }

    function filterMembers() {
        const searchEl = document.getElementById('search_members');
        if (!searchEl) return;

        const search = searchEl.value.toLowerCase();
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
            container.classList.add('hidden');
            preview.src = '';
            return;
        }

        preview.src = URL.createObjectURL(input.files[0]);
        container.classList.remove('hidden');
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleRecipientOptions();
    });
</script>
@endpush
@endsection
