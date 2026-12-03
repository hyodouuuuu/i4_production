<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Admin I4 Indonesia',
                'username' => 'admin',
                'email' => 'admin@i4indonesia.org',
                'password' => Hash::make('admin123'),
                'level' => 'admin',
                'status' => 'aktif',
                'pejabat' => null,
                'tanggaldaftar' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Admin SDM',
                'username' => 'adminsdm',
                'email' => 'sdm@i4indonesia.org',
                'password' => Hash::make('admin123'),
                'level' => 'admin',
                'status' => 'aktif',
                'pejabat' => 'sdm',
                'tanggaldaftar' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Admin Bendahara',
                'username' => 'adminbendahara',
                'email' => 'bendahara@i4indonesia.org',
                'password' => Hash::make('admin123'),
                'level' => 'admin',
                'status' => 'aktif',
                'pejabat' => 'bendahara',
                'tanggaldaftar' => now()->format('Y-m-d'),
            ],
        ];

        foreach ($admins as $data) {
            User::updateOrCreate(
                ['username' => $data['username']],
                $data
            );
        }

        $this->command->info('Admin users seeded successfully!');
    }
}