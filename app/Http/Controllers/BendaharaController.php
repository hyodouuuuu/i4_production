<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use App\Mail\RewardProgramApprovedEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class BendaharaController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Check if user is bendahara
        if (!$user->isBendahara()) {
            abort(403, 'Akses ditolak. Hanya bendahara yang dapat mengakses halaman ini.');
        }

        // Get REPRO statistics
        $pendingCount = Member::where('reward_program', 'yes')
            ->where(function($q) {
                $q->whereNull('repro_confirmed')
                  ->orWhere('repro_confirmed', '');
            })
            ->count();

        $confirmedCount = Member::where('reward_program', 'confirmed')
            ->where('repro_confirmed', 'yes')
            ->count();

        $totalRepro = Member::whereIn('reward_program', ['yes', 'confirmed'])
            ->count();

        // Get recent pending REPRO (last 5)
        $recentPending = Member::where('reward_program', 'yes')
            ->where(function($q) {
                $q->whereNull('repro_confirmed')
                  ->orWhere('repro_confirmed', '');
            })
            ->orderBy('id_data', 'desc')
            ->limit(5)
            ->get();

        return view('bendahara.dashboard', compact(
            'user',
            'pendingCount',
            'confirmedCount',
            'totalRepro',
            'recentPending'
        ));
    }

    public function reproConfirmation()
    {
        $user = Auth::user();
        
        if (!$user->isBendahara()) {
            abort(403, 'Akses ditolak.');
        }

        // Get all pending REPRO
        $members = Member::where('reward_program', 'yes')
            ->where(function($q) {
                $q->whereNull('repro_confirmed')
                  ->orWhere('repro_confirmed', '');
            })
            ->orderBy('id_data', 'desc')
            ->get();

        return view('bendahara.repro.confirmation', compact('members'));
    }

    public function confirmRepro($username)
    {
        $user = Auth::user();
        
        if (!$user->isBendahara()) {
            abort(403, 'Akses ditolak.');
        }

        $member = Member::where('username', $username)->firstOrFail();

        $member->update([
            'repro_confirmed' => 'yes',
            'reward_program' => 'confirmed'
        ]);

        \App\Models\Keuangan::create([
            'user_id' => $username,
            'date_pembayaran' => now()->format('d-m-Y'),
            'metode_bayar' => $member->metodebayar,
            'nominal_bayar' => $member->nominalbayar,
            'bukti_bayar' => $member->buktibayar,
            'keterangan' => null,
            'status_approve' => null
        ]);

        $targetUser = User::where('username', $username)->first();
        if ($targetUser && !empty($targetUser->email)) {
            try {
                Mail::to($targetUser->email)->send(new RewardProgramApprovedEmail($targetUser, $member));
            } catch (\Exception $e) {
                Log::error('Gagal mengirim email konfirmasi REPRO ke ' . $username . ': ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'REPRO berhasil dikonfirmasi, dicatat di keuangan, dan notifikasi email dikirim ke user.');
    }

    public function reproConfirmedList(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isBendahara()) {
            abort(403, 'Akses ditolak.');
        }

        $query = Member::where('reward_program', 'confirmed')
            ->where('repro_confirmed', 'yes')
            ->select('data_i4.*')
            ->selectRaw('(SELECT MAX(k.id) FROM keuangan k WHERE k.user_id = data_i4.username) as latest_keuangan_id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('data_i4.nama_depan', 'like', "%{$search}%")
                  ->orWhere('data_i4.username', 'like', "%{$search}%")
                  ->orWhere('data_i4.institusi', 'like', "%{$search}%")
                  ->orWhere('data_i4.metodebayar', 'like', "%{$search}%")
                  ->orWhere('data_i4.nominalbayar', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tahun_bayar')) {
            $query->whereYear('data_i4.tanggalbayar', $request->tahun_bayar);
        }

        $sort = $request->get('sort', 'tanggal_desc');
        if ($sort === 'tahun_asc') {
            $query->orderByRaw('YEAR(data_i4.tanggalbayar) asc')->orderBy('data_i4.tanggalbayar', 'asc');
        } elseif ($sort === 'tahun_desc') {
            $query->orderByRaw('YEAR(data_i4.tanggalbayar) desc')->orderBy('data_i4.tanggalbayar', 'desc');
        } else {
            $query->orderByRaw('(SELECT MAX(k.id) FROM keuangan k WHERE k.user_id = data_i4.username) DESC')
                ->orderBy('data_i4.id_data', 'desc');
        }

        $members = $query->get();
        $tahunOptions = Member::where('reward_program', 'confirmed')
            ->where('repro_confirmed', 'yes')
            ->whereNotNull('tanggalbayar')
            ->selectRaw('YEAR(tanggalbayar) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('bendahara.repro.confirmed', compact('members', 'tahunOptions'));
    }

    public function exportReproConfirmed(Request $request)
    {
        $query = Member::where('reward_program', 'confirmed')
            ->where('repro_confirmed', 'yes')
            ->select('data_i4.*');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('data_i4.nama_depan', 'like', "%{$search}%")
                  ->orWhere('data_i4.username', 'like', "%{$search}%")
                  ->orWhere('data_i4.institusi', 'like', "%{$search}%")
                  ->orWhere('data_i4.metodebayar', 'like', "%{$search}%")
                  ->orWhere('data_i4.nominalbayar', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tahun_bayar')) {
            $query->whereYear('data_i4.tanggalbayar', $request->tahun_bayar);
        }

        $members = $query->orderBy('data_i4.tanggalbayar', 'desc')->get();
        $filename = 'bendahara_repro_confirmed_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ];

        $callback = function () use ($members) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['nama', 'username', 'institusi', 'metode_bayar', 'nominal_bayar', 'tanggal_bayar', 'masa_berlaku', 'bukti_bayar', 'status']);

            foreach ($members as $member) {
                fputcsv($handle, [
                    trim(($member->nama_depan ?? '') . ' ' . ($member->nama_belakang ?? '')),
                    $member->username,
                    $member->institusi,
                    $member->metodebayar,
                    $member->nominalbayar,
                    $member->tanggalbayar,
                    $member->repro_waktuperpanjang,
                    $member->buktibayar,
                    $member->repro_confirmed,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ============ CHANGE PASSWORD ============
    public function showChangePassword()
    {
        $user = Auth::user();
        
        if (!$user->isBendahara()) {
            abort(403, 'Akses ditolak.');
        }

        return view('bendahara.change-password');
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isBendahara()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        // Check current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return redirect()->back()
                ->with('error', 'Password saat ini tidak sesuai.');
        }

        // Update password
        $user->update([
            'password' => Hash::make($validated['new_password'])
        ]);

        return redirect()->route('bendahara.change-password')
            ->with('success', 'Password berhasil diubah.');
    }
}
