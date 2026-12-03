<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Member;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ActivateAllUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:activate-all {--dry-run : Show what would be activated without actually doing it}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Activate all existing users in datadiri table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->info('🔍 DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        // Get all users from datadiri table
        $users = User::all();
        $totalUsers = $users->count();

        $this->info("Found {$totalUsers} users in datadiri table");
        $this->newLine();

        if ($totalUsers === 0) {
            $this->warn('No users found in datadiri table.');
            return Command::SUCCESS;
        }

        // Count users by status
        $activeCount = $users->where('status', 'aktif')->count();
        $inactiveCount = $users->filter(function($user) {
            return $user->status === 'nonaktif' || is_null($user->status);
        })->count();
        $unverifiedCount = $users->filter(function($user) {
            return is_null($user->email_verified_at);
        })->count();

        $this->table(
            ['Status', 'Count'],
            [
                ['Total Users', $totalUsers],
                ['Already Active', $activeCount],
                ['Inactive/Null Status', $inactiveCount],
                ['Unverified Email', $unverifiedCount],
            ]
        );

        $this->newLine();

        if (!$dryRun && !$this->confirm('Do you want to activate all users?', true)) {
            $this->info('Operation cancelled.');
            return Command::SUCCESS;
        }

        $bar = $this->output->createProgressBar($totalUsers);
        $bar->start();

        $activated = 0;
        $skipped = 0;
        $memberUpdated = 0;
        $errors = [];

        DB::beginTransaction();
        
        try {
            foreach ($users as $user) {
                try {
                    $needsUpdate = false;
                    $updateData = [];

                    // Check if user needs activation
                    if ($user->status !== 'aktif' || is_null($user->status)) {
                        $updateData['status'] = 'aktif';
                        $needsUpdate = true;
                    }

                    // Check if email needs verification
                    if (is_null($user->email_verified_at)) {
                        $updateData['email_verified_at'] = now();
                        $needsUpdate = true;
                    }

                    // Clear activation token if exists
                    if (!is_null($user->activation_token)) {
                        $updateData['activation_token'] = null;
                        $needsUpdate = true;
                    }

                    // Update user if needed
                    if ($needsUpdate && !$dryRun) {
                        $user->update($updateData);
                        $activated++;
                    } elseif ($needsUpdate && $dryRun) {
                        $activated++;
                    } else {
                        $skipped++;
                    }

                    // Update member record if exists
                    $member = Member::where('username', $user->username)->first();
                    if ($member) {
                        if ($member->aktivasi !== 'yes' || is_null($member->aktivasi)) {
                            if (!$dryRun) {
                                $member->update([
                                    'aktivasi' => 'yes',
                                    'tgl_aktivasi' => now()->format('Y-m-d'),
                                ]);
                            }
                            $memberUpdated++;
                        }
                    }

                    $bar->advance();
                } catch (\Exception $e) {
                    $errors[] = "User ID {$user->id_anggota} ({$user->username}): " . $e->getMessage();
                    $bar->advance();
                }
            }

            if (!$dryRun) {
                DB::commit();
            } else {
                DB::rollBack();
            }

            $bar->finish();
            $this->newLine(2);

            // Show results
            $this->info('✅ Activation completed!');
            $this->newLine();

            $this->table(
                ['Action', 'Count'],
                [
                    ['Activated', $activated],
                    ['Skipped (already active)', $skipped],
                    ['Member records updated', $memberUpdated],
                ]
            );

            if (!empty($errors)) {
                $this->newLine();
                $this->error('Errors encountered:');
                foreach ($errors as $error) {
                    $this->line("  - {$error}");
                }
            }

            if ($dryRun) {
                $this->newLine();
                $this->warn('This was a DRY RUN. No actual changes were made.');
                $this->info('Run without --dry-run to apply changes.');
            }

            return Command::SUCCESS;
        } catch (\Exception $e) {
            DB::rollBack();
            $bar->finish();
            $this->newLine(2);
            $this->error('Error during activation: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
