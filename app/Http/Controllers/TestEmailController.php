<?php

namespace App\Http\Controllers;

use App\Mail\ActivationEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestEmailController extends Controller
{
    /**
     * Test sending activation email to specific address
     */
    public function testActivationEmail(Request $request)
    {
        $email = $request->input('email', 'ra.atmoko@ub.ac.id');
        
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
            
            return response()->json([
                'success' => true,
                'message' => 'Email test berhasil dikirim ke ' . $email,
                'activation_url' => $activationUrl,
                'note' => 'Ini adalah email test. Link aktivasi tidak akan bekerja karena ini hanya test.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Test email failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Simple test email view
     */
    public function testEmailPage()
    {
        return view('test-email');
    }
    
    /**
     * Send test email directly via GET request
     */
    public function sendTestEmailDirect($email = 'ra.atmoko@ub.ac.id')
    {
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
            
            return response()->json([
                'success' => true,
                'message' => 'Email test berhasil dikirim ke ' . $email,
                'activation_url' => $activationUrl,
                'note' => 'Ini adalah email test. Link aktivasi tidak akan bekerja karena ini hanya test.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Test email failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email: ' . $e->getMessage(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}
