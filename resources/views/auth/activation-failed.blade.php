<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-6 mb-4">
            <h2 class="text-xl font-semibold text-red-800 dark:text-red-200 mb-4">
                Aktivasi Gagal
            </h2>
            
            <p class="mb-4 text-red-700 dark:text-red-300">
                {{ $message ?? 'Link aktivasi tidak valid atau sudah digunakan.' }}
            </p>
            
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mt-4">
                <p class="text-sm text-blue-800 dark:text-blue-200">
                    <strong>Kemungkinan penyebab:</strong>
                </p>
                <ul class="list-disc list-inside text-sm text-blue-800 dark:text-blue-200 mt-2 space-y-1">
                    <li>Link aktivasi sudah pernah digunakan</li>
                    <li>Link aktivasi sudah kedaluwarsa</li>
                    <li>Link aktivasi tidak valid</li>
                </ul>
            </div>
            
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mt-4">
                <p class="text-sm text-yellow-800 dark:text-yellow-200">
                    Jika Anda yakin belum pernah mengaktifkan akun, silakan hubungi kami di <strong>sdm@i4indonesia.org</strong> untuk mendapatkan bantuan.
                </p>
            </div>
        </div>
        
        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('login') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                Kembali ke Login
            </a>
            
            <a href="{{ route('register') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                Daftar Baru
            </a>
        </div>
    </div>
</x-guest-layout>
