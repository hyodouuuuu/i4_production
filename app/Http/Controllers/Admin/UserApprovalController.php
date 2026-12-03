<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserApprovalController extends Controller
{
    /**
     * Display a listing of pending users
     */
    public function index(Request $request)
    {
        $query = User::where('status', 'nonaktif')
            ->orWhereNull('email_verified_at')
            ->orderBy('tanggaldaftar', 'desc');

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        // Filter by email verification status
        if ($request->has('filter')) {
            if ($request->filter === 'email_failed') {
                $query->whereNull('email_verified_at')
                      ->whereNotNull('activation_token');
            } elseif ($request->filter === 'pending') {
                $query->where('status', 'nonaktif');
            }
        }

        $users = $query->paginate(20);

        return view('admin.user-approval.index', compact('users'));
    }

    /**
     * Show the form for viewing user details
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        $member = Member::where('username', $user->username)->first();

        return view('admin.user-approval.show', compact('user', 'member'));
    }

    /**
     * Approve a user manually
     */
    public function approve(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Activate the user
        $user->status = 'aktif';
        $user->email_verified_at = now();
        $user->activation_token = null;
        $user->save();

        // Update member record if exists
        $member = Member::where('username', $user->username)->first();
        if ($member) {
            $member->update([
                'aktivasi' => 'yes',
                'tgl_aktivasi' => now()->format('Y-m-d'),
            ]);
        }

        // Try to send welcome email (optional, don't fail if email fails)
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeEmail($user));
        } catch (\Exception $e) {
            Log::warning('Welcome Email failed after manual approval: ' . $e->getMessage());
            // Don't throw error, just log it
        }

        return redirect()->route('admin.user-approval.index')
            ->with('success', "User {$user->name} berhasil diaktifkan secara manual.");
    }

    /**
     * Bulk approve users
     */
    public function bulkApprove(Request $request)
    {
        $userIdsJson = $request->input('user_ids', '[]');
        $userIds = json_decode($userIdsJson, true) ?? [];

        if (empty($userIds)) {
            return redirect()->back()->with('error', 'Tidak ada user yang dipilih');
        }

        $approved = 0;
        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if ($user && $user->status === 'nonaktif') {
                $user->status = 'aktif';
                $user->email_verified_at = now();
                $user->activation_token = null;
                $user->save();

                // Update member record
                $member = Member::where('username', $user->username)->first();
                if ($member) {
                    $member->update([
                        'aktivasi' => 'yes',
                        'tgl_aktivasi' => now()->format('Y-m-d'),
                    ]);
                }

                // Try to send welcome email (optional)
                try {
                    \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeEmail($user));
                } catch (\Exception $e) {
                    Log::warning('Welcome Email failed for user ' . $user->id_anggota . ': ' . $e->getMessage());
                }

                $approved++;
            }
        }

        return redirect()->back()
            ->with('success', "{$approved} user berhasil diaktifkan.");
    }

    /**
     * Reject/Delete a pending user
     */
    public function reject(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Delete associated member record
        Member::where('username', $user->username)->delete();

        // Delete user
        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.user-approval.index')
            ->with('success', "User {$userName} telah ditolak dan dihapus.");
    }

    /**
     * Resend activation email
     */
    public function resendEmail($id)
    {
        $user = User::findOrFail($id);

        if (!$user->activation_token) {
            $user->activation_token = bin2hex(random_bytes(32));
            $user->save();
        }

        $activationUrl = route('activate', ['token' => $user->activation_token]);

        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\ActivationEmail($user, $activationUrl));
            return redirect()->back()->with('success', 'Email aktivasi berhasil dikirim ulang.');
        } catch (\Exception $e) {
            Log::error('Resend activation email failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }
}
