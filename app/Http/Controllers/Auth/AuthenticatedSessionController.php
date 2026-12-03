<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Ensure not rate limited (calls RateLimiter::tooManyAttempts)
        $request->ensureIsNotRateLimited();

        $credentials = $request->only('email', 'password');
        $loginIdentifier = $credentials['email'];
        
        // Look up user by email OR username
        $user = \App\Models\User::where('email', $loginIdentifier)
            ->orWhere('username', $loginIdentifier)
            ->first();

        // Check if user exists and account is activated
        if ($user && ($user->status === 'nonaktif' || is_null($user->email_verified_at))) {
            \Illuminate\Support\Facades\RateLimiter::hit($request->throttleKey());
            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => 'Akun Anda belum diaktifkan. Silakan cek email Anda untuk link aktivasi.',
            ]);
        }

        // 2. Check for Legacy MD5 Password BEFORE standard auth
        // MD5 hashes are 32 characters long. Bcrypt/Argon2 are much longer.
        // We only check this if the user exists and the stored password length is 32.
        if ($user && strlen($user->password) === 32 && $user->password === md5($credentials['password'])) {
            // Upgrade password to Bcrypt
            $user->password = \Illuminate\Support\Facades\Hash::make($credentials['password']);
            $user->save();

            // Log the user in
            Auth::login($user, $request->boolean('remember'));
            
            // Clear rate limiter as login was successful
            \Illuminate\Support\Facades\RateLimiter::clear($request->throttleKey());

            $request->session()->regenerate();
            return $this->redirectAfterLogin($user);
        }

        // 3. Attempt Standard Authentication
        // If the user has a modern password (or wrong password), this handles it.
        try {
            $request->authenticate();
        } catch (\RuntimeException $e) {
            // If the Hasher throws an exception (e.g. "password does not use Bcrypt"), 
            // it means we failed to catch the MD5 case or data is corrupt. 
            // We treat this as a failed login.
            \Illuminate\Support\Facades\RateLimiter::hit($request->throttleKey());
            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        return $this->redirectAfterLogin($user);
    }

    /**
     * Redirect user after login based on their role
     */
    private function redirectAfterLogin($user): RedirectResponse
    {
        // PRIORITY 1: Check if user is SDM
        if ($user->isSDM()) {
            return redirect()->intended(route('sdm.dashboard', absolute: false));
        }

        // PRIORITY 2: Check if user is bendahara
        if ($user->isBendahara()) {
            return redirect()->intended(route('bendahara.dashboard', absolute: false));
        }

        // PRIORITY 3: Check if user is koordinator klaster
        // Koordinator klaster should go to their own dashboard, NOT admin dashboard
        // even if they have level = 'admin'
        if ($user->isKoordinatorKlaster()) {
            return redirect()->intended(route('klaster-coordinator.dashboard', absolute: false));
        }

        // PRIORITY 4: Check if user is media division
        if ($user->isMedia()) {
            return redirect()->intended(route('admin.news.index', absolute: false));
        }

        // PRIORITY 4b: Check if user is sekretaris (sirculation only)
        if ($user->isSekretaris()) {
            return redirect()->intended(route('admin.surat.index', absolute: false));
        }

        // PRIORITY 5: Check if user is admin (only if NOT koordinator klaster, bendahara, or SDM)
        if ($user->isAdmin()) {
            return redirect()->intended('/admin');
        }

        // Default: redirect to member dashboard
        return redirect()->intended(route('member.dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
