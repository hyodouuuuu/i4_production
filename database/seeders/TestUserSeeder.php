<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Member;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create User (datadiri)
        $user = User::create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'status' => 'aktif',
            'level' => 'member',
            'tanggaldaftar' => now()->format('Y-m-d'),
        ]);

        // Create Member (data_i4)
        Member::create([
            'username' => 'testuser',
            'nama_depan' => 'Test',
            'gelar_belakang' => 'User',
            'negara_domisili' => 'Indonesia',
            'reward_program' => 'no', // Initially no, to test registration
        ]);
        
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'username' => 'adminuser',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'status' => 'aktif',
            'level' => 'admin',
            'tanggaldaftar' => now()->format('Y-m-d'),
        ]);
        
        Member::create([
            'username' => 'adminuser',
            'nama_depan' => 'Admin',
            'gelar_belakang' => 'User',
        ]);
    }
}
