@extends('layouts.admin')

@section('page-title', 'Aktivasi OTP User')

@section('content')
<!-- Filter and Search Bar -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm mb-6 p-4">
    <form method="GET" action="{{ route('admin.user-approval.index') }}" class="flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[200px]">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari nama, email, atau username..." 
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
            >
        </div>
        <div>
            <select 
                name="filter" 
                class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white"
            >
                <option value="">Semua Pending</option>
                <option value="email_failed" {{ request('filter') === 'email_failed' ? 'selected' : '' }}>Email Gagal</option>
                <option value="pending" {{ request('filter') === 'pending' ? 'selected' : '' }}>Pending Aktivasi</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Filter
            </button>
            <a href="{{ route('admin.user-approval.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Bulk Action Bar -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm mb-6 p-4">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <label class="inline-flex items-center">
                <input type="checkbox" id="selectAll" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Pilih Semua</span>
            </label>
            <span id="selectedCount" class="text-sm text-gray-500 dark:text-gray-400">(0 dipilih)</span>
        </div>
        <div class="flex items-center space-x-3">
            <form id="bulkForm" action="{{ route('admin.user-approval.bulk-approve') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="user_ids" id="bulkUserIds">
                <button 
                    type="submit" 
                    id="bulkApproveBtn" 
                    disabled 
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Approve yang Dipilih
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Daftar User Pending Aktivasi OTP ({{ $users->total() }})
        </h3>
    </div>
    <div class="overflow-x-auto p-4 md:p-6">
        @if($users->count() > 0)
            <table class="w-full datatable stripe hover" id="usersTable">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase w-10">
                            <span class="sr-only">Pilih</span>
                        </th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">User</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Email</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal Daftar</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status Email</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-3 py-4 text-center">
                                <input 
                                    type="checkbox" 
                                    class="user-checkbox w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" 
                                    value="{{ $user->id_anggota }}"
                                >
                            </td>
                            <td class="px-3 py-4">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $user->name }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ '@' . $user->username }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-4">
                                <div class="text-sm text-gray-900 dark:text-white">{{ $user->email }}</div>
                            </td>
                            <td class="px-3 py-4">
                                <div class="text-sm text-gray-900 dark:text-white">
                                    {{ $user->tanggaldaftar ? \Carbon\Carbon::parse($user->tanggaldaftar)->format('d M Y') : '-' }}
                                </div>
                            </td>
                            <td class="px-3 py-4">
                                @if($user->email_verified_at)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        Terverifikasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                        Belum Terverifikasi
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a 
                                        href="{{ route('admin.user-approval.show', $user->id_anggota) }}" 
                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-indigo-700 bg-indigo-100 rounded hover:bg-indigo-200 dark:bg-indigo-900 dark:text-indigo-200"
                                        title="Detail"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <form 
                                        action="{{ route('admin.user-approval.approve', $user->id_anggota) }}" 
                                        method="POST" 
                                        class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin mengaktifkan user ini?')"
                                    >
                                        @csrf
                                        <button 
                                            type="submit" 
                                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-green-700 bg-green-100 rounded hover:bg-green-200 dark:bg-green-900 dark:text-green-200"
                                            title="Approve"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Tidak ada user pending</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Semua user sudah diaktifkan.</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Select All functionality
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.user-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateSelectedCount();
    });

    // Update selected count
    document.querySelectorAll('.user-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    function updateSelectedCount() {
        const selected = document.querySelectorAll('.user-checkbox:checked');
        const count = selected.length;
        document.getElementById('selectedCount').textContent = `(${count} dipilih)`;
        document.getElementById('bulkApproveBtn').disabled = count === 0;
        
        // Update hidden input for bulk form
        const userIds = Array.from(selected).map(cb => cb.value);
        document.getElementById('bulkUserIds').value = JSON.stringify(userIds);
    }

    // Initialize on page load
    updateSelectedCount();

    // Bulk form submission
    document.getElementById('bulkForm').addEventListener('submit', function(e) {
        const userIds = JSON.parse(document.getElementById('bulkUserIds').value || '[]');
        if (userIds.length === 0) {
            e.preventDefault();
            alert('Pilih minimal satu user untuk di-approve');
            return false;
        }
        if (!confirm(`Apakah Anda yakin ingin mengaktifkan ${userIds.length} user?`)) {
            e.preventDefault();
            return false;
        }
    });
</script>
@endpush
@endsection



