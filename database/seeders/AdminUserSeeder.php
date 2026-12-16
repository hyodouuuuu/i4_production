<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Admin I4 Indonesia',
                'username' => 'admin',
                'email' => 'admin@i4indonesia.org',
                'level' => 'admin',
                'status' => 'aktif',
                'pejabat' => null,
                'tanggaldaftar' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Admin SDM',
                'username' => 'adminsdm',
                'email' => 'sdm@i4indonesia.org',
                'level' => 'admin',
                'status' => 'aktif',
                'pejabat' => 'sdm',
                'tanggaldaftar' => now()->format('Y-m-d'),
            ],
            [
                'name' => 'Admin Bendahara',
                'username' => 'adminbendahara',
                'email' => 'bendahara@i4indonesia.org',
                'level' => 'admin',
                'status' => 'aktif',
                'pejabat' => 'bendahara',
                'tanggaldaftar' => now()->format('Y-m-d'),
            ],
        ];

        $passwordEnvironmentVariables = [
            'admin' => 'INITIAL_ADMIN_PASSWORD',
            'adminsdm' => 'INITIAL_ADMIN_SDM_PASSWORD',
            'adminbendahara' => 'INITIAL_ADMIN_BENDAHARA_PASSWORD',
        ];
        $passwords = [];

        foreach ($admins as $data) {
            if (User::where('username', $data['username'])->exists()) {
                continue;
            }

            $password = config('admin_accounts.initial_passwords.'.$data['username']);
            if (!is_string($password) || strlen($password) < 16) {
                throw new RuntimeException(sprintf(
                    '%s must be set to a unique password of at least 16 characters before creating %s.',
                    $passwordEnvironmentVariables[$data['username']],
                    $data['username']
                ));
            }

            if (in_array($password, $passwords, true)) {
                throw new RuntimeException(sprintf(
                    '%s must use a different password from the other new admin accounts.',
                    $passwordEnvironmentVariables[$data['username']]
                ));
            }

            $passwords[$data['username']] = $password;
        }

        $created = DB::transaction(function () use ($admins, $passwords): int {
            $created = 0;

            foreach ($admins as $data) {
                $username = $data['username'];
                if (!isset($passwords[$username])) {
                    continue;
                }

                $user = User::firstOrCreate(
                    ['username' => $username],
                    array_merge($data, [
                        'password' => Hash::make($passwords[$username]),
                        'email_verified_at' => now(),
                    ])
                );

                if ($user->wasRecentlyCreated) {
                    $created++;
                }
            }

            return $created;
        });

        $this->command->info(sprintf(
            '%d admin account(s) created. Existing accounts were left unchanged.',
            $created
        ));
    }
}