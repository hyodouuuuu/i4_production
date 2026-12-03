<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ActivateAccountController extends Controller
{
    /**
     * Activate user account via email link
     */
    public function activate(Request $request, string $token): RedirectResponse|View
    {
        $user = User::where('activation_token', $token)
            ->whereNull('email_verified_at')
            ->first();

        if (!$user) {
            return view('auth.activation-failed', [
                'message' => 'Link aktivasi tidak valid atau sudah digunakan.'
            ]);
        }

        // Activate the account
        $user->activation_token = null;
        $user->email_verified_at = now();
        $user->status = 'aktif';
        $user->save();

        // Auto login after activation
        Auth::login($user);

        // Redirect based on user role
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Akun Anda berhasil diaktifkan! Selamat datang di I4 Indonesia.');
        }
        
        if ($user->isKoordinatorKlaster()) {
            return redirect()->route('klaster-coordinator.dashboard')
                ->with('success', 'Akun Anda berhasil diaktifkan! Selamat datang di I4 Indonesia.');
        }

        return redirect()->route('member.dashboard')
            ->with('success', 'Akun Anda berhasil diaktifkan! Selamat datang di I4 Indonesia.');
    }
}
