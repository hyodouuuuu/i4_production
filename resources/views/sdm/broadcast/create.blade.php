@extends('layouts.sdm')

@section('page-title', 'Buat Broadcast Message')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Buat Broadcast Message Baru</h3>
    </div>
    <div class="p-4 md:p-6">
        <form method="POST" action="{{ route('sdm.broadcast.store') }}" id="broadcastForm">
            @csrf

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
                        <strong>Info:</strong> Pilih tipe pengiriman di bawah untuk melihat opsi filter yang tersedia. 
                        Data yang tersedia: <strong>{{ $members->count() }} user</strong>, 
                        <strong>{{ $kawasanOptions->count() }} kawasan</strong>, 
                        <strong>{{ $negaraOptions->count() }} negara</strong>, 
                        <strong>{{ $statusKeilmuwanOptions->count() }} klaster</strong>.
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
                        <option value="all" {{ old('send_type') === 'all' ? 'selected' : '' }}>Semua Anggota Aktif ({{ $members->count() }} user)</option>
                        <option value="single" {{ old('send_type') === 'single' ? 'selected' : '' }}>Single User</option>
                        <option value="selected" {{ old('send_type') === 'selected' ? 'selected' : '' }}>User Terpilih (Multiple)</option>
                        <option value="kawasan" {{ old('send_type') === 'kawasan' ? 'selected' : '' }}>Berdasarkan Kawasan ({{ $kawasanOptions->count() }} kawasan)</option>
                        <option value="negara" {{ old('send_type') === 'negara' ? 'selected' : '' }}>Berdasarkan Negara ({{ $negaraOptions->count() }} negara)</option>
                        <option value="klaster" {{ old('send_type') === 'klaster' ? 'selected' : '' }}>Berdasarkan Klaster Keilmuwan ({{ $statusKeilmuwanOptions->count() }} klaster)</option>
                    </select>
                    @error('send_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Single User Option -->
                <div id="single_user_option" class="hidden">
                    <label for="single_username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih User <span class="text-red-500">*</span>
                        <span class="text-xs text-gray-500">({{ $members->count() }} user tersedia)</span>
                    </label>
                    <select 
                        id="single_username" 
                        name="single_username" 
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="">-- Pilih User --</option>
                        @forelse($members as $member)
                            <option value="{{ $member->username }}" {{ old('single_username') === $member->username ? 'selected' : '' }}>
                                {{ $member->nama_depan ?? 'N/A' }} (@{{ $member->username }}) - {{ $member->kawasan ?? '-' }}
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada user tersedia</option>
                        @endforelse
                    </select>
                    @error('single_username')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Selected Users Option -->
                <div id="selected_users_option" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih User (Multiple) <span class="text-red-500">*</span>
                        <span class="text-xs text-gray-500">({{ $members->count() }} user tersedia)</span>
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
                            @forelse($members as $member)
                                <label class="flex items-center p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded cursor-pointer">
                                    <input 
                                        type="checkbox" 
                                        name="selected_usernames[]" 
                                        value="{{ $member->username }}"
                                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 member-checkbox"
                                        {{ in_array($member->username, old('selected_usernames', [])) ? 'checked' : '' }}
                                    >
                                    <span class="ml-2 text-sm text-gray-900 dark:text-white">
                                        {{ $member->nama_depan ?? 'N/A' }} (@{{ $member->username }}) - {{ $member->kawasan ?? '-' }}
                                    </span>
                                </label>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400 p-2">Tidak ada user tersedia</p>
                            @endforelse
                        </div>
                    </div>
                    @error('selected_usernames')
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
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="">-- Pilih Kawasan --</option>
                        @forelse($kawasanOptions as $kawasan)
                            <option value="{{ $kawasan }}" {{ old('filter_kawasan') === $kawasan ? 'selected' : '' }}>
                                {{ $kawasan }}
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
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="">-- Pilih Negara --</option>
                        @forelse($negaraOptions as $negara)
                            <option value="{{ $negara }}" {{ old('filter_negara') === $negara ? 'selected' : '' }}>
                                {{ $negara }}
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
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                    >
                        <option value="">-- Pilih Klaster Keilmuwan --</option>
                        @forelse($statusKeilmuwanOptions as $klaster)
                            <option value="{{ $klaster }}" {{ old('filter_klaster') === $klaster ? 'selected' : '' }}>
                                {{ $klaster }}
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada klaster tersedia</option>
                        @endforelse
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Filter berdasarkan status keilmuwan atau bidang ilmu yang mengandung kata kunci tersebut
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
                <a href="{{ route('sdm.broadcast.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Batal
                </a>
                <button 
                    type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                >
                    Kirim Broadcast
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function toggleRecipientOptions() {
        const sendTypeEl = document.getElementById('send_type');
        if (!sendTypeEl) return;
        
        const sendType = sendTypeEl.value;
        
        // Get all option elements
        const singleUserOption = document.getElementById('single_user_option');
        const selectedUsersOption = document.getElementById('selected_users_option');
        const kawasanOption = document.getElementById('kawasan_option');
        const negaraOption = document.getElementById('negara_option');
        const klasterOption = document.getElementById('klaster_option');
        const recipientPreview = document.getElementById('recipient_preview');
        const recipientCount = document.getElementById('recipient_count');
        
        // Hide all options first
        if (singleUserOption) singleUserOption.classList.add('hidden');
        if (selectedUsersOption) selectedUsersOption.classList.add('hidden');
        if (kawasanOption) kawasanOption.classList.add('hidden');
        if (negaraOption) negaraOption.classList.add('hidden');
        if (klasterOption) klasterOption.classList.add('hidden');
        if (recipientPreview) recipientPreview.classList.add('hidden');
        
        // Show relevant option based on send type
        if (sendType === 'single' && singleUserOption) {
            singleUserOption.classList.remove('hidden');
            if (recipientPreview) {
                recipientPreview.classList.remove('hidden');
                if (recipientCount) recipientCount.textContent = '1';
            }
        } else if (sendType === 'selected' && selectedUsersOption) {
            selectedUsersOption.classList.remove('hidden');
        } else if (sendType === 'kawasan' && kawasanOption) {
            kawasanOption.classList.remove('hidden');
        } else if (sendType === 'negara' && negaraOption) {
            negaraOption.classList.remove('hidden');
        } else if (sendType === 'klaster' && klasterOption) {
            klasterOption.classList.remove('hidden');
        } else if (sendType === 'all' && recipientPreview) {
            recipientPreview.classList.remove('hidden');
            if (recipientCount) recipientCount.textContent = '{{ $members->count() }}';
        }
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

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Call toggle on page load to show/hide based on old value
        toggleRecipientOptions();
        
        // Update recipient count when selection changes for multiple user selection
        const checkboxes = document.querySelectorAll('.member-checkbox');
        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                const selected = document.querySelectorAll('.member-checkbox:checked').length;
                const recipientPreview = document.getElementById('recipient_preview');
                const recipientCount = document.getElementById('recipient_count');
                
                if (selected > 0 && recipientPreview && recipientCount) {
                    recipientPreview.classList.remove('hidden');
                    recipientCount.textContent = selected;
                } else if (selected === 0 && recipientPreview) {
                    recipientPreview.classList.add('hidden');
                }
            });
        });
        
        // Also trigger on change for single user select
        const singleUsernameSelect = document.getElementById('single_username');
        if (singleUsernameSelect) {
            singleUsernameSelect.addEventListener('change', function() {
                const recipientPreview = document.getElementById('recipient_preview');
                const recipientCount = document.getElementById('recipient_count');
                
                if (this.value && recipientPreview && recipientCount) {
                    recipientPreview.classList.remove('hidden');
                    recipientCount.textContent = '1';
                }
            });
        }
    });
</script>
@endpush
@endsection
