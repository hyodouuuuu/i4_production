@extends('layouts.admin')

@section('page-title', 'Ganti Password')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Ganti Password</h3>
        <p class="mt-1 text-sm text-gray-500">Ubah password akun dashboard Anda.</p>

        @if($errors->any())
            <div class="mt-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.password.update') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="current_password" class="block mb-2 text-sm font-medium dark:text-white">Password Saat Ini <span class="text-red-500">*</span></label>
                <input type="password" name="current_password" id="current_password" required autocomplete="current-password" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white" placeholder="Masukkan password saat ini">
            </div>

            <div>
                <label for="password" class="block mb-2 text-sm font-medium dark:text-white">Password Baru <span class="text-red-500">*</span></label>
                <input type="password" name="password" id="password" required minlength="8" autocomplete="new-password" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white" placeholder="Minimal 8 karakter">
            </div>

            <div>
                <label for="password_confirmation" class="block mb-2 text-sm font-medium dark:text-white">Konfirmasi Password Baru <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white" placeholder="Ulangi password baru">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md font-medium text-sm">Simpan Password</button>
            </div>
        </form>
    </div>

    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 text-sm text-blue-800">
        <p class="font-semibold mb-2">Tips keamanan</p>
        <ul class="list-disc ml-5 space-y-1">
            <li>Minimal 8 karakter.</li>
            <li>Kombinasikan huruf besar, huruf kecil, angka, dan simbol.</li>
            <li>Jangan gunakan data pribadi yang mudah ditebak.</li>
        </ul>
    </div>
</div>
@endsection
