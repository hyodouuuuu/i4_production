<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Generate username from email (e.g. john@example.com -> john)
        $username = explode('@', $request->email)[0];
        // Ensure uniqueness? For now, let's assume valid or append timestamp if needed.
        // Simple logic: if exists, append random number.
        if (User::where('username', $username)->exists()) {
            $username .= rand(100, 999);
        }

        // Generate activation token
        $activationToken = bin2hex(random_bytes(32));

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $username,
            'password' => Hash::make($request->password),
            'status' => 'nonaktif', // Set to nonaktif until email is verified
            'level' => 'member', // Default level
            'tanggaldaftar' => now()->format('Y-m-d'),
            'activation_token' => $activationToken,
        ]);

        // Create associated Member record
        Member::create([
            'username' => $user->username,
            'nama_depan' => $user->name,
            'reward_program' => 'no', // Default to no
            'status_milist' => '', // Default to empty string (field is nullable but may not have default in DB)
            'status_pending' => '', // Default to empty string
        ]);

        event(new Registered($user));

        // Generate activation URL
        $activationUrl = route('activate', ['token' => $activationToken]);

        // Send activation email
        $emailSent = false;
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\ActivationEmail($user, $activationUrl));
            $emailSent = true;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Activation Email failed: ' . $e->getMessage());
            // User tetap dibuat dengan status nonaktif, admin bisa approve manual
        }

        // Don't login automatically - redirect to confirmation page
        return redirect()->route('register.confirmation')
            ->with('email', $user->email);
    }
}
