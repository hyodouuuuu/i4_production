<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-6 mb-4">
            <h2 class="text-xl font-semibold text-green-800 dark:text-green-200 mb-4">
                Pendaftaran Berhasil!
            </h2>
            
            <p class="mb-4">
                Terima kasih telah mendaftar di I4 Indonesia. Kami telah mengirimkan email aktivasi ke:
            </p>
            
            <p class="font-semibold text-lg mb-4">
                {{ session('email', 'email Anda') }}
            </p>
            
            <p class="mb-4">
                Silakan cek <strong>Inbox</strong> atau <strong>Spam folder</strong> email Anda untuk mengaktifkan akun.
            </p>
            
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mt-4">
                <p class="text-sm text-blue-800 dark:text-blue-200">
                    <strong>Penting:</strong> Anda tidak dapat login ke Sistem jika belum melakukan Aktivasi melalui email.
                </p>
            </div>
            
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mt-4">
                <p class="text-sm text-yellow-800 dark:text-yellow-200">
                    <strong>Catatan:</strong> Jika Anda tidak menerima email, ada kemungkinan karena Anda menggunakan email institusi yang memblokir email dari sistem kami. Gunakan alamat email lain seperti Gmail atau Hotmail.
                </p>
                <p class="text-sm text-yellow-800 dark:text-yellow-200 mt-2">
                    Jika masih mengalami kendala, hubungi kami melalui email dengan menyebutkan permasalahannya ke <strong>sdm@i4indonesia.org</strong>
                </p>
                <p class="text-sm text-yellow-800 dark:text-yellow-200 mt-2">
                    <strong>Alternatif:</strong> Jika email tidak terkirim, admin akan melakukan approval manual untuk akun Anda. Silakan cek kembali dalam beberapa waktu.
                </p>
            </div>
        </div>
        
        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('login') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                Sudah punya akun? Login
            </a>
            
            <a href="{{ route('register') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                Daftar lagi
            </a>
        </div>
    </div>
</x-guest-layout>
