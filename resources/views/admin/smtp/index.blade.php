@extends('layouts.admin')

@section('header', 'SMTP Settings')

@section('content')
<div class="container mx-auto px-4 sm:px-8">
    <div class="py-8 space-y-6">
        <div>
            <h2 class="text-2xl font-semibold leading-tight">Konfigurasi Email SMTP</h2>
            <p class="text-gray-600 text-sm mt-1">Pilih konfigurasi default dari daftar, lalu tambahkan konfigurasi SMTP baru lewat form.</p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Daftar Konfigurasi SMTP</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Host</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Port</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">From</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($smtpSettings as $smtp)
                            <tr>
                                <td class="px-6 py-4">{{ $smtp->name }}</td>
                                <td class="px-6 py-4">{{ $smtp->mail_host }}</td>
                                <td class="px-6 py-4">{{ $smtp->mail_port }}</td>
                                <td class="px-6 py-4">{{ $smtp->mail_username }}</td>
                                <td class="px-6 py-4">{{ $smtp->mail_from_address }}</td>
                                <td class="px-6 py-4">
                                    @if($smtp->is_active)
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">Default Aktif</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs font-semibold">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.smtp.edit', $smtp) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-3 rounded inline-block">Edit</a>

                                    @if(!$smtp->is_active)
                                        <form action="{{ route('admin.smtp.activate', $smtp) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-2 px-3 rounded">Jadikan Default</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.smtp.destroy', $smtp) }}" method="POST" class="inline" onsubmit="return confirm('Hapus konfigurasi SMTP ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-3 rounded" {{ $smtp->is_active && $smtpSettings->count() === 1 ? 'disabled' : '' }}>Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">Belum ada konfigurasi SMTP tersimpan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">Tambah Konfigurasi SMTP Baru</h3>
                <form action="{{ route('admin.smtp.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Nama Konfigurasi</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mail_mailer">Mail Mailer</label>
                            <input id="mail_mailer" name="mail_mailer" type="text" value="{{ old('mail_mailer', 'smtp') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mail_host">Mail Host</label>
                            <input id="mail_host" name="mail_host" type="text" value="{{ old('mail_host') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mail_port">Mail Port</label>
                            <input id="mail_port" name="mail_port" type="text" value="{{ old('mail_port') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mail_encryption">Mail Encryption</label>
                            <input id="mail_encryption" name="mail_encryption" type="text" value="{{ old('mail_encryption') }}" placeholder="tls / ssl / kosong" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mail_username">Mail Username</label>
                            <input id="mail_username" name="mail_username" type="text" value="{{ old('mail_username') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mail_password">Mail Password</label>
                            <div class="relative">
                                <input id="mail_password" name="mail_password" type="password" value="{{ old('mail_password') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 pr-10" required>
                                <button type="button" onclick="togglePassword()" class="absolute right-2 top-2 text-gray-500 hover:text-gray-700">
                                    <svg id="eye_icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    <svg id="eye_off_icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mail_from_address">From Address</label>
                            <input id="mail_from_address" name="mail_from_address" type="email" value="{{ old('mail_from_address') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mail_from_name">From Name</label>
                            <input id="mail_from_name" name="mail_from_name" type="text" value="{{ old('mail_from_name') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" type="submit">Tambah Konfigurasi</button>
                    </div>
                </form>
            </div>

            <div class="bg-gray-50 p-6 rounded-lg shadow-md border border-gray-200 h-fit">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">Ujicoba Pengiriman</h3>
                <p class="text-sm text-gray-600 mb-4">Email test memakai konfigurasi SMTP yang sedang aktif sebagai default.</p>
                @if($activeSmtp)
                    <div class="mb-4 text-sm text-gray-700 bg-white border rounded p-3">
                        <div><strong>Aktif:</strong> {{ $activeSmtp->name }}</div>
                        <div><strong>Host:</strong> {{ $activeSmtp->mail_host }}</div>
                        <div><strong>Username:</strong> {{ $activeSmtp->mail_username }}</div>
                    </div>
                @endif
                <form action="{{ route('admin.smtp.test') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="test_email">Email Tujuan Ujicoba</label>
                        <input id="test_email" name="test_email" type="email" required placeholder="email@contoh.com" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded" type="submit">Kirim Email Ujicoba</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('mail_password');
    const eyeIcon = document.getElementById('eye_icon');
    const eyeOffIcon = document.getElementById('eye_off_icon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.add('hidden');
        eyeOffIcon.classList.remove('hidden');
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('hidden');
        eyeOffIcon.classList.add('hidden');
    }
}
</script>
@endsection
