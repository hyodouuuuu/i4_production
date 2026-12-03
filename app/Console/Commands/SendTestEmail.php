<?php

namespace App\Console\Commands;

use App\Mail\ActivationEmail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendTestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email=ra.atmoko@ub.ac.id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send test activation email to specified address';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Mengirim email test ke: {$email}");
        
        try {
            // Create a dummy user for testing
            $testUser = new User();
            $testUser->name = 'Test User';
            $testUser->email = $email;
            $testUser->id_anggota = 999999; // Dummy ID
            
            // Generate a test activation token
            $activationToken = bin2hex(random_bytes(32));
            $activationUrl = route('activate', ['token' => $activationToken]);
            
            // Send the email
            Mail::to($email)->send(new ActivationEmail($testUser, $activationUrl));
            
            $this->info("✓ Email test berhasil dikirim ke {$email}");
            $this->line("Link aktivasi (test): {$activationUrl}");
            $this->warn("Catatan: Link aktivasi ini tidak akan bekerja karena ini hanya test.");
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error("✗ Gagal mengirim email: " . $e->getMessage());
            Log::error('Test email failed: ' . $e->getMessage());
            $this->error("Trace: " . $e->getTraceAsString());
            
            return Command::FAILURE;
        }
    }
}
