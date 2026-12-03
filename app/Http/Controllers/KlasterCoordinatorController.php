<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Hash;

class KlasterCoordinatorController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        
        // Check if user is koordinator klaster
        if (!$user->isKoordinatorKlaster()) {
            abort(403, 'Akses ditolak. Hanya koordinator klaster yang dapat mengakses halaman ini.');
        }

        $klaster = $user->klaster;
        $member = $user->member;

        // Get members with the same klaster
        // Klaster bisa match dengan status_keilmuwan atau bidang_ilmu (using LIKE for flexibility)
        // Join with datadiri to ensure they are active
        $query = Member::select([
                'data_i4.id_data',
                'data_i4.username',
                'data_i4.nomeranggota',
                'data_i4.nama_depan',
                'data_i4.gelar_depan',
                'data_i4.gelar_belakang',
                'data_i4.negara_domisili',
                'data_i4.kawasan',
                'data_i4.pendidikan',
                'data_i4.status_keilmuwan',
                'data_i4.institusi',
                'data_i4.bidang_ilmu',
                'data_i4.nomor_telepon',
                'datadiri.email',
                'datadiri.status'
            ])
            ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
            ->where('datadiri.status', 'aktif')
            ->where('data_i4.aktivasi', 'yes')
            ->where(function($q) use ($klaster) {
                // Match exact status_keilmuwan first
                $q->where('data_i4.status_keilmuwan', $klaster)
                  // Or match if status_keilmuwan contains klaster
                  ->orWhere('data_i4.status_keilmuwan', 'like', "%{$klaster}%")
                  // Or match if bidang_ilmu contains klaster
                  ->orWhere('data_i4.bidang_ilmu', 'like', "%{$klaster}%");
            });

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('data_i4.nama_depan', 'like', "%{$search}%")
                  ->orWhere('data_i4.nomeranggota', 'like', "%{$search}%")
                  ->orWhere('data_i4.username', 'like', "%{$search}%")
                  ->orWhere('data_i4.negara_domisili', 'like', "%{$search}%")
                  ->orWhere('data_i4.institusi', 'like', "%{$search}%")
                  ->orWhere('data_i4.nomor_telepon', 'like', "%{$search}%")
                  ->orWhere('datadiri.email', 'like', "%{$search}%");
            });
        }

        // Filter by negara
        if ($request->has('negara') && $request->negara) {
            $query->where('data_i4.negara_domisili', $request->negara);
        }

        // Filter by pendidikan
        if ($request->has('pendidikan') && $request->pendidikan) {
            $query->where('data_i4.pendidikan', $request->pendidikan);
        }

        // Get total count
        $totalCount = $query->count();

        // Get members with pagination
        $members = $query->orderBy('data_i4.nama_depan', 'asc')
            ->paginate(20)
            ->withQueryString();

        // Get filter options
        $negaraOptions = Member::select('data_i4.negara_domisili')
            ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
            ->where('datadiri.status', 'aktif')
            ->where('data_i4.aktivasi', 'yes')
            ->where(function($q) use ($klaster) {
                $q->where('data_i4.status_keilmuwan', $klaster)
                  ->orWhere('data_i4.status_keilmuwan', 'like', "%{$klaster}%")
                  ->orWhere('data_i4.bidang_ilmu', 'like', "%{$klaster}%");
            })
            ->whereNotNull('data_i4.negara_domisili')
            ->where('data_i4.negara_domisili', '!=', '')
            ->distinct()
            ->orderBy('data_i4.negara_domisili')
            ->pluck('negara_domisili')
            ->filter()
            ->values();

        $pendidikanOptions = Member::select('data_i4.pendidikan')
            ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
            ->where('datadiri.status', 'aktif')
            ->where('data_i4.aktivasi', 'yes')
            ->where(function($q) use ($klaster) {
                $q->where('data_i4.status_keilmuwan', $klaster)
                  ->orWhere('data_i4.status_keilmuwan', 'like', "%{$klaster}%")
                  ->orWhere('data_i4.bidang_ilmu', 'like', "%{$klaster}%");
            })
            ->whereNotNull('data_i4.pendidikan')
            ->where('data_i4.pendidikan', '!=', '')
            ->distinct()
            ->orderBy('data_i4.pendidikan')
            ->pluck('pendidikan')
            ->filter()
            ->values();

        return view('klaster-coordinator.dashboard', compact(
            'user',
            'member',
            'klaster',
            'members',
            'totalCount',
            'negaraOptions',
            'pendidikanOptions'
        ));
    }

    /**
     * Download email list for all members in the klaster
     */
    public function downloadEmails(Request $request)
    {
        $user = Auth::user();
        
        // Check if user is koordinator klaster
        if (!$user->isKoordinatorKlaster()) {
            abort(403, 'Akses ditolak. Hanya koordinator klaster yang dapat mengakses halaman ini.');
        }

        $klaster = $user->klaster;

        // Get all active members with emails in the klaster
        $members = Member::select([
                'datadiri.email',
                'data_i4.nama_depan',
                'data_i4.username'
            ])
            ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
            ->where('datadiri.status', 'aktif')
            ->where('data_i4.aktivasi', 'yes')
            ->whereNotNull('datadiri.email')
            ->where('datadiri.email', '!=', '')
            ->where(function($q) use ($klaster) {
                $q->where('data_i4.status_keilmuwan', $klaster)
                  ->orWhere('data_i4.status_keilmuwan', 'like', "%{$klaster}%")
                  ->orWhere('data_i4.bidang_ilmu', 'like', "%{$klaster}%");
            })
            ->orderBy('data_i4.nama_depan', 'asc')
            ->get();

        // Format emails for CC (comma-separated)
        $emailList = $members->pluck('email')
            ->filter()
            ->unique()
            ->implode(', ');

        // Create filename with klaster name and date
        $filename = 'email_klaster_' . str_replace(' ', '_', $klaster) . '_' . now()->format('Ymd_His') . '.txt';

        // Return file download
        return Response::make($emailList, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // ============ CHANGE PASSWORD ============
    public function showChangePassword()
    {
        $user = Auth::user();
        
        if (!$user->isKoordinatorKlaster()) {
            abort(403, 'Akses ditolak.');
        }

        return view('klaster-coordinator.change-password');
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isKoordinatorKlaster()) {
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

        return redirect()->route('klaster-coordinator.change-password')
            ->with('success', 'Password berhasil diubah.');
    }
}
