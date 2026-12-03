<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Member;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $smpn = User::where('username', 'smpn')->first();
        if(!$smpn) {
            User::create([
                'name' => 'User SMPN',
                'username' => 'smpn',
                'email' => 'smpn@example.com',
                'password' => Hash::make('password'),
                'status' => 'aktif',
                'level' => 'member',
                'tanggaldaftar' => now()->format('Y-m-d'),
            ]);
            Member::create(['username' => 'smpn', 'nama_depan' => 'SMPN', 'gelar_belakang' => 'User', 'negara_domisili' => 'Indonesia', 'status_milist' => 'no', 'reward_program' => 'no', 'status_pending' => 'no']);
        }
    }
}
