<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetKoordinatorKlasterPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'koordinator:reset-password {--dry-run : Show what would be done without actually resetting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display koordinator klaster users and reset their passwords to 12345678';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        // Get all koordinator klaster users
        $users = User::whereNotNull('klaster')
            ->where('klaster', '!=', '')
            ->orderBy('username')
            ->get();

        if ($users->isEmpty()) {
            $this->info('Tidak ada user koordinator klaster ditemukan.');
            return 0;
        }

        $this->info("Ditemukan {$users->count()} user koordinator klaster:");
        $this->newLine();

        // Display table
        $tableData = [];
        foreach ($users as $user) {
            $tableData[] = [
                'Username' => $user->username,
                'Name' => $user->name ?? '-',
                'Email' => $user->email ?? '-',
                'Klaster' => $user->klaster,
                'Status' => $user->status,
            ];
        }

        $this->table(
            ['Username', 'Name', 'Email', 'Klaster', 'Status'],
            $tableData
        );

        $this->newLine();
        $this->info("Total: {$users->count()} user koordinator klaster");
        $this->newLine();

        if ($isDryRun) {
            $this->warn('DRY RUN MODE - Password tidak akan direset');
            return 0;
        }

        // Ask for confirmation
        if (!$this->confirm('Apakah Anda yakin ingin mereset semua password menjadi "12345678"?', true)) {
            $this->info('Operasi dibatalkan.');
            return 0;
        }

        // Reset passwords
        $this->info('Mereset password...');
        $bar = $this->output->createProgressBar($users->count());
        $bar->start();

        $resetCount = 0;
        foreach ($users as $user) {
            $user->password = Hash::make('12345678');
            $user->save();
            $resetCount++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("✓ Berhasil mereset password {$resetCount} user koordinator klaster menjadi '12345678'");
        $this->warn('⚠ PENTING: Pastikan semua user koordinator klaster mengubah password mereka setelah login!');

        return 0;
    }
}
