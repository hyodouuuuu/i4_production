<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function show()
    {
        return view('admin.password');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();
        $current = $validated['current_password'];

        // Hash::check untuk Bcrypt/Argon; akun legacy menyimpan MD5 32 karakter
        $valid = Hash::check($current, $user->password)
            || (strlen((string) $user->password) === 32 && hash_equals((string) $user->password, md5($current)));

        if (!$valid) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        return back()->with('success', 'Password berhasil diubah. Gunakan password baru pada login berikutnya.');
    }
}
