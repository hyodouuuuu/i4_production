@extends('layouts.admin')

@section('page-title', 'Detail Aktivasi OTP User')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail User</h3>
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.user-approval.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                Kembali
            </a>
        </div>
    </div>
    <div class="p-4 md:p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- User Information -->
            <div class="space-y-4">
                <h4 class="text-md font-semibold text-gray-900 dark:text-white mb-4">Informasi User</h4>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap</label>
                    <p class="text-gray-900 dark:text-white">{{ $user->name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username</label>
                    <p class="text-gray-900 dark:text-white">{{ '@' . $user->username }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <p class="text-gray-900 dark:text-white">{{ $user->email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Daftar</label>
                    <p class="text-gray-900 dark:text-white">
                        {{ $user->tanggaldaftar ? \Carbon\Carbon::parse($user->tanggaldaftar)->format('d M Y H:i') : '-' }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    @if($user->status === 'aktif')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                            Nonaktif
                        </span>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Verification</label>
                    @if($user->email_verified_at)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Terverifikasi ({{ \Carbon\Carbon::parse($user->email_verified_at)->format('d M Y H:i') }})
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                            Belum Terverifikasi
                        </span>
                    @endif
                </div>
            </div>

            <!-- Member Information (if exists) -->
            <div class="space-y-4">
                <h4 class="text-md font-semibold text-gray-900 dark:text-white mb-4">Informasi Member</h4>
                
                @if($member)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Depan</label>
                        <p class="text-gray-900 dark:text-white">{{ $member->nama_depan ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Aktivasi</label>
                        @if($member->aktivasi === 'yes')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                Pending
                            </span>
                        @endif
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400">Data member belum tersedia</p>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 flex flex-wrap gap-4">
            @if($user->status === 'nonaktif')
                <form action="{{ route('admin.user-approval.approve', $user->id_anggota) }}" method="POST" class="inline">
                    @csrf
                    <button 
                        type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors"
                        onclick="return confirm('Apakah Anda yakin ingin mengaktifkan user ini?')"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        OTP Manual Activation
                    </button>
                </form>
            @endif

            @if(!$user->email_verified_at && $user->activation_token)
                <form action="{{ route('admin.user-approval.resend-email', $user->id_anggota) }}" method="POST" class="inline">
                    @csrf
                    <button 
                        type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Kirim Ulang Email Aktivasi
                    </button>
                </form>
            @endif

            <form 
                action="{{ route('admin.user-approval.reject', $user->id_anggota) }}" 
                method="POST" 
                class="inline"
                onsubmit="return confirm('Apakah Anda yakin ingin menolak dan menghapus user ini? Tindakan ini tidak dapat dibatalkan!')"
            >
                @csrf
                @method('DELETE')
                <button 
                    type="submit" 
                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Tolak & Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection



