# Bootstrap akun admin

Untuk database hosting yang baru:

1. Atur tiga secret environment terpisah di hosting:
   - `INITIAL_ADMIN_PASSWORD`
   - `INITIAL_ADMIN_SDM_PASSWORD`
   - `INITIAL_ADMIN_BENDAHARA_PASSWORD`
2. Pastikan migrasi sudah dijalankan: `php artisan migrate --force`.
3. Jalankan seeder secara eksplisit: `php artisan db:seed --class=AdminUserSeeder --force`.

Setiap password harus unik dan minimal 16 karakter. Nilainya tidak boleh dimasukkan ke Git atau dibagikan. Seeder membuat akun yang belum ada, menandainya terverifikasi, dan tidak mengganti password akun yang sudah ada. Perintah `php artisan db:seed` biasa tidak menjalankan seeder admin ini.

Akun yang dibuat:

| Username | Email |
|---|---|
| `admin` | `admin@i4indonesia.org` |
| `adminsdm` | `sdm@i4indonesia.org` |
| `adminbendahara` | `bendahara@i4indonesia.org` |
