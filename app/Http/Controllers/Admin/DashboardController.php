<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeEmail;
use App\Models\Member;
use App\Models\User;
use App\Models\Announcement;
use App\Models\Education;
use App\Models\Employment;
use App\Models\Organization;
use App\Models\Research;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    private function applyPendingActivationFilter($query)
    {
        return $query->where(function ($query) {
            $query->whereNull('aktivasi')
                ->orWhereRaw("TRIM(COALESCE(LOWER(aktivasi), '')) NOT IN ('yes', 'y')");
        })
            ->whereNotNull('negara_domisili')
            ->where('negara_domisili', '!=', '')
            ->whereNotNull('nama_depan')
            ->where('nama_depan', '!=', '')
            ->whereNotNull('jenis_kelamin')
            ->where('jenis_kelamin', '!=', '')
            ->whereNotNull('kawasan')
            ->where('kawasan', '!=', '')
            ->whereNotNull('institusi')
            ->where('institusi', '!=', '')
            ->whereNotNull('bidang_ilmu')
            ->where('bidang_ilmu', '!=', '');
    }

    public function index()
    {
        // 1. Stats Cards
        $stats = [
            'total_members' => Member::where('aktivasi', 'yes')
                ->whereNotNull('nomeranggota')
                ->where('nomeranggota', '!=', '')
                ->where('nomeranggota', '!=', '-')
                ->count(),
            'pending_activation' => $this->applyPendingActivationFilter(Member::query())->count(),
            'repro_active' => Member::where('repro_confirmed', 'yes')
                ->where('reward_program_keterangan', (string) date('Y'))
                ->whereNotNull('nomeranggota')
                ->where('nomeranggota', '!=', '')
                ->where('nomeranggota', '!=', '-')
                ->count(),
            'total_announcements' => Announcement::count(),
        ];

        // 2. Recent Members (with nomeranggota)
        $recentMembers = Member::where('aktivasi', 'yes')
            ->whereNotNull('nomeranggota')
            ->where('nomeranggota', '!=', '')
            ->where('nomeranggota', '!=', '-')
            ->orderBy('id_data', 'desc')
            ->take(10)
            ->get();

        // 3. Charts Data - All queries filter by nomeranggota

        // Helper scope untuk query dengan nomeranggota
        $hasNomeranggota = function($query) {
            $query->whereNotNull('nomeranggota')
                  ->where('nomeranggota', '!=', '')
                  ->where('nomeranggota', '!=', '-');
        };

        // A. Region (Kawasan) - Clean GroupBy
        $regionStats = Member::where('aktivasi', 'yes')
            ->where($hasNomeranggota)
            ->select('kawasan', \DB::raw('count(*) as total'))
            ->groupBy('kawasan')
            ->pluck('total', 'kawasan')
            ->toArray();

        // B. Education (Pendidikan) - Clean GroupBy
        $educationStats = Member::where('aktivasi', 'yes')
            ->where($hasNomeranggota)
            ->select('pendidikan', \DB::raw('count(*) as total'))
            ->groupBy('pendidikan')
            ->pluck('total', 'pendidikan')
            ->toArray();

        // C. Classification (Status Keilmuwan) - Clean GroupBy
        $classificationStats = Member::where('aktivasi', 'yes')
            ->where($hasNomeranggota)
            ->whereNotNull('status_keilmuwan')
            ->where('status_keilmuwan', '!=', '')
            ->select('status_keilmuwan', \DB::raw('count(*) as total'))
            ->groupBy('status_keilmuwan')
            ->pluck('total', 'status_keilmuwan')
            ->toArray();

        // D. Field (Bidang Ilmu) - Keyword Matching (Legacy Logic Replica)
        $fieldCategories = [
            'Biologi, Kimia dan Farmasi',
            'Ilmu Material',
            'Kemaritiman',
            'Fisika dan Matematika',
            'Pangan dan Pertanian',
            'Kedokteran, Kesehatan dan Teknologi Biomedis',
            'Energi, Lingkungan dan Pembangunan Berkelanjutan',
            'Geografi, Transportasi, dan Infrastruktur',
            'Telekomunikasi, Robotics, IT, AI, dan Big Data',
            'Nanoteknologi, Sensor dan Elektronika',
            'Kebencanaan',
            'Hukum, Kebijakan Publik dan Politik',
            'Sosial dan Humaniora',
            'Ekonomi, Bisnis, dan Manajemen',
            'Teknik dan Sains Atmosfer dan Kebumian'
        ];

        $fieldCounts = array_fill_keys($fieldCategories, 0);

        // Fetch huge chunk only specific column to save memory
        Member::where('aktivasi', 'yes')
            ->where($hasNomeranggota)
            ->chunk(1000, function ($members) use (&$fieldCounts, $fieldCategories) {
                foreach ($members as $m) {
                    if (!$m->bidang_ilmu) continue;
                    foreach ($fieldCategories as $cat) {
                        // Case-insensitive check
                        if (stripos($m->bidang_ilmu, $cat) !== false) {
                            $fieldCounts[$cat]++;
                        }
                    }
                }
            });

        // E. REPRO Stats - All filter by nomeranggota
        $currentYear = date('Y');
        $reproAktifCount = Member::where('repro_confirmed', 'yes')
            ->where('reward_program_keterangan', (string) $currentYear)
            ->where($hasNomeranggota)
            ->count();
        $reproPendingCount = Member::where('reward_program', 'yes')
            ->where(function($q) {
                $q->whereNull('repro_confirmed')
                  ->orWhere('repro_confirmed', '');
            })
            ->where($hasNomeranggota)
            ->count();
        $belumReproCount = Member::where('aktivasi', 'yes')
            ->where($hasNomeranggota)
            ->where(function($q) {
                $q->whereNull('reward_program')
                  ->orWhere('reward_program', '!=', 'yes');
            })
            ->count();

        $reproStats = [
            'REPRO Aktif ' . $currentYear => $reproAktifCount,
            'Menunggu Konfirmasi' => $reproPendingCount,
            'Belum REPRO' => $belumReproCount
        ];

        // F. Klaster Keilmuwan Stats
        // Get all unique klaster from Users table
        $klasterList = User::whereNotNull('klaster')
            ->where('klaster', '!=', '')
            ->distinct()
            ->pluck('klaster')
            ->toArray();

        $klasterStats = [];
        foreach ($klasterList as $klaster) {
            // Count members that belong to this klaster
            // Match logic: status_keilmuwan exact match or LIKE, OR bidang_ilmu LIKE
            // Also ensure member is active (aktivasi = 'yes') and user status = 'aktif'
            // And must have nomeranggota
            $count = DB::table('data_i4')
                ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
                ->where('datadiri.status', 'aktif')
                ->where('data_i4.aktivasi', 'yes')
                ->whereNotNull('data_i4.nomeranggota')
                ->where('data_i4.nomeranggota', '!=', '')
                ->where('data_i4.nomeranggota', '!=', '-')
                ->where(function($q) use ($klaster) {
                    // Match exact status_keilmuwan first
                    $q->where('data_i4.status_keilmuwan', $klaster)
                      // Or match if status_keilmuwan contains klaster
                      ->orWhere('data_i4.status_keilmuwan', 'like', "%{$klaster}%")
                      // Or match if bidang_ilmu contains klaster
                      ->orWhere('data_i4.bidang_ilmu', 'like', "%{$klaster}%");
                })
                ->distinct('data_i4.id_data')
                ->count('data_i4.id_data');

            if ($count > 0) {
                $klasterStats[$klaster] = $count;
            }
        }
        
        // Sort by count descending
        arsort($klasterStats);

        // Recent announcements
        $recentAnnouncements = Announcement::orderBy('id_news', 'desc')->take(5)->get();

        // Get backup list
        $backups = $this->listBackups();

        return view('admin.dashboard', compact(
            'stats',
            'recentMembers',
            'regionStats',
            'educationStats',
            'classificationStats',
            'fieldCounts',
            'reproStats',
            'klasterStats',
            'recentAnnouncements',
            'backups'
        ));
    }

    public function members(Request $request)
    {
        // Select only needed columns to reduce memory usage
        $query = Member::select([
                'data_i4.id_data',
                'data_i4.username',
                'data_i4.nomeranggota as nomeranggota',
                'data_i4.nama_depan',
                'data_i4.negara_domisili',
                'data_i4.kawasan',
                'data_i4.institusi',
                'data_i4.bidang_ilmu',
                'data_i4.pendidikan',
                'data_i4.status_keilmuwan',
                'data_i4.reward_program'
            ])
            ->where('data_i4.aktivasi', 'yes')
            ->whereNotNull('data_i4.nama_depan')
            ->where('data_i4.nama_depan', '!=', '')
            ->where('data_i4.nama_depan', '!=', '-')
            ->whereNotNull('data_i4.pendidikan')
            ->where('data_i4.pendidikan', '!=', '')
            ->where('data_i4.pendidikan', '!=', '-')
            ->whereNotNull('data_i4.status_keilmuwan')
            ->where('data_i4.status_keilmuwan', '!=', '')
            ->where('data_i4.status_keilmuwan', '!=', '-');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('data_i4.nama_depan', 'like', "%{$search}%")
                  ->orWhere('data_i4.username', 'like', "%{$search}%")
                  ->orWhere('data_i4.nomeranggota', 'like', "%{$search}%");
            });
        }

        if ($request->get('nomor') === 'missing') {
            $query->where(function($q) {
                $q->whereNull('data_i4.nomeranggota')
                  ->orWhere('data_i4.nomeranggota', '')
                  ->orWhere('data_i4.nomeranggota', '-');
            });
        } elseif ($request->get('nomor') === 'filled') {
            $query->whereNotNull('data_i4.nomeranggota')
                ->where('data_i4.nomeranggota', '!=', '')
                ->where('data_i4.nomeranggota', '!=', '-');
        }

        // Use pagination instead of DataTables
        $members = $query->orderBy('data_i4.id_data', 'desc')->paginate(25)->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    public function exportMembersCsv(Request $request)
    {
        $query = Member::with('user')
            ->select([
                'data_i4.id_data',
                'data_i4.username',
                'data_i4.nama_depan',
                'data_i4.nomeranggota as nomeranggota',
                'data_i4.aktivasi'
            ])
            ->where('data_i4.aktivasi', 'yes')
            ->whereNotNull('data_i4.nama_depan')
            ->where('data_i4.nama_depan', '!=', '')
            ->where('data_i4.nama_depan', '!=', '-')
            ->whereNotNull('data_i4.pendidikan')
            ->where('data_i4.pendidikan', '!=', '')
            ->where('data_i4.pendidikan', '!=', '-')
            ->whereNotNull('data_i4.status_keilmuwan')
            ->where('data_i4.status_keilmuwan', '!=', '')
            ->where('data_i4.status_keilmuwan', '!=', '-');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('data_i4.nama_depan', 'like', "%{$search}%")
                  ->orWhere('data_i4.username', 'like', "%{$search}%")
                  ->orWhere('data_i4.nomeranggota', 'like', "%{$search}%");
            });
        }

        if ($request->get('nomor') === 'missing') {
            $query->where(function($q) {
                $q->whereNull('data_i4.nomeranggota')
                  ->orWhere('data_i4.nomeranggota', '')
                  ->orWhere('data_i4.nomeranggota', '-');
            });
        } elseif ($request->get('nomor') === 'filled') {
            $query->whereNotNull('data_i4.nomeranggota')
                ->where('data_i4.nomeranggota', '!=', '')
                ->where('data_i4.nomeranggota', '!=', '-');
        }

        $members = $query->orderBy('data_i4.id_data', 'desc')->get();
        $filename = 'members_template_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ];

        $callback = function () use ($members) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['fullname', 'email']);

            foreach ($members as $member) {
                $fullName = trim($member->nama_depan ?? '');
                fputcsv($handle, [
                    $fullName !== '' ? $fullName : ($member->username ?? '-'),
                    optional($member->user)->email ?? '',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
    public function memberDetail($username)
    {
        $member = Member::where('username', $username)->firstOrFail();
        $user = User::where('username', $username)->first();

        $education = Education::where('id_user', $username)->orderBy('tahun_mulai', 'desc')->get();
        $employment = Employment::where('id_user', $username)->orderBy('tahun_mulai', 'desc')->get();
        $organization = Organization::where('id_user', $username)->orderBy('tahun_mulai', 'desc')->get();
        $research = Research::where('id_user', $username)->orderBy('tahun_terbit', 'desc')->get();

        return view('admin.members.detail', compact('member', 'user', 'education', 'employment', 'organization', 'research'));
    }

    public function pendingActivation()
    {
        $members = $this->applyPendingActivationFilter(Member::query())
            ->orderBy('id_data', 'desc')
            ->get();

        return view('admin.members.pending', compact('members'));
    }

    public function activate($username)
    {
        $member = Member::where('username', $username)->firstOrFail();
        $activationDate = now()->format('Y-m-d');

        $member->update([
            'aktivasi' => 'yes',
            'tgl_aktivasi' => $activationDate,
        ]);

        if (empty($member->nomeranggota) || $member->nomeranggota === '-') {
            $this->assignUniqueMemberNumber($member, $activationDate);
        }

        $userData = User::where('username', $username)->first();
        if ($userData) {
            $userData->update([
                'status' => 'aktif',
                'email_verified_at' => $userData->email_verified_at ?: now(),
            ]);
            $this->sendActivationNotificationEmail($userData);
        }

        return redirect()->back()->with('success', 'Anggota berhasil diaktivasi');
    }

    public function bulkActivate(Request $request)
    {
        $usernames = $request->input('usernames', []);
        $statusKeilmuwan = $request->input('status_keilmuwan', []);

        if (empty($usernames)) {
            return redirect()->back()->with('error', 'Tidak ada anggota yang dipilih');
        }

        $activated = 0;
        $activationDate = now()->format('Y-m-d');

        foreach ($usernames as $username) {
            $updateData = [
                'aktivasi' => 'yes',
                'tgl_aktivasi' => $activationDate,
            ];

            if (!empty($statusKeilmuwan[$username])) {
                $updateData['status_keilmuwan'] = $statusKeilmuwan[$username];
            }

            Member::where('username', $username)->update($updateData);
            $member = Member::where('username', $username)->first();

            if ($member && (empty($member->nomeranggota) || $member->nomeranggota === '-')) {
                $this->assignUniqueMemberNumber($member, $activationDate);
            }

            $userData = User::where('username', $username)->first();
            if ($userData) {
                $userData->update([
                    'status' => 'aktif',
                    'email_verified_at' => $userData->email_verified_at ?: now(),
                ]);
                $this->sendActivationNotificationEmail($userData);
            }
            $activated++;
        }

        return redirect()->back()->with('success', "{$activated} anggota berhasil diaktivasi");
    }

    protected function sendActivationNotificationEmail(User $userData): void
    {
        if (empty($userData->email)) {
            return;
        }

        try {
            Mail::to($userData->email)->send(new WelcomeEmail($userData));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email aktivasi admin ke ' . $userData->username . ': ' . $e->getMessage());
        }
    }

    protected function assignUniqueMemberNumber(Member $member, ?string $activationDate = null): ?string
    {
        $effectiveDate = $activationDate ?: ($member->tgl_aktivasi ?: now()->format('Y-m-d'));
        $datePrefix = \Carbon\Carbon::parse($effectiveDate)->format('ymd');

        $lastForDate = Member::where('nomeranggota', 'like', $datePrefix . '%')
            ->whereNotNull('nomeranggota')
            ->where('nomeranggota', '!=', '')
            ->where('nomeranggota', '!=', '-')
            ->orderBy('nomeranggota', 'desc')
            ->value('nomeranggota');

        $nextSequence = $lastForDate ? ((int) substr($lastForDate, -4)) + 1 : 1;
        $newNumber = $datePrefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);

        $maxAttempts = 1000;
        $attempts = 0;
        while (Member::where('nomeranggota', $newNumber)->exists() && $attempts < $maxAttempts) {
            $nextSequence++;
            $newNumber = $datePrefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
            $attempts++;
        }

        if ($attempts >= $maxAttempts) {
            return null;
        }

        $member->update([
            'nomeranggota' => $newNumber,
            'tgl_aktivasi' => $member->tgl_aktivasi ?: $effectiveDate,
        ]);

        return $newNumber;
    }

    public function generateMemberNumbers(Request $request)
    {
        $usernames = $request->input('usernames', []);

        if (empty($usernames)) {
            return redirect()->back()->with('error', 'Tidak ada anggota yang dipilih.');
        }

        $members = Member::whereIn('username', $usernames)
            ->where(function ($q) {
                $q->whereNull('nomeranggota')
                  ->orWhere('nomeranggota', '')
                  ->orWhere('nomeranggota', '-');
            })
            ->orderBy('id_data')
            ->get();

        if ($members->isEmpty()) {
            return redirect()->back()->with('error', 'Anggota terpilih sudah memiliki nomor anggota atau tidak valid.');
        }

        $generated = 0;

        foreach ($members as $member) {
            $generatedNumber = $this->assignUniqueMemberNumber($member);
            if ($generatedNumber) {
                $generated++;
            }
        }

        return redirect()->back()->with('success', $generated . ' nomor anggota berhasil dibuat.');
    }

    public function updateStatus(Request $request)
    {
        $username = $request->input('username');
        $status = $request->input('status_keilmuwan');
        $pendidikan = $request->input('pendidikan');

        if (!$username || !$status) {
            return redirect()->back()->with('error', 'Data tidak lengkap');
        }

        $updateData = [
            'status_keilmuwan' => $status,
        ];

        // Update pendidikan if provided
        if ($pendidikan) {
            $updateData['pendidikan'] = $pendidikan;
            
            // Auto-update status based on pendidikan if status is empty or doesn't match
            $expectedStatus = match($pendidikan) {
                'S3' => 'Anggota Prima',
                'S2' => 'Anggota Madya',
                'S1', 'D4' => 'Anggota Muda',
                default => 'Mahasiswa',
            };
            
            // Only auto-update if status is empty or explicitly matches expected
            if (empty($status) || $status === $expectedStatus) {
                $updateData['status_keilmuwan'] = $expectedStatus;
            }
        }

        Member::where('username', $username)->update($updateData);

        $message = 'Status keanggotaan';
        if ($pendidikan) {
            $message .= ' dan pendidikan';
        }
        $message .= ' berhasil diperbarui';

        return redirect()->back()->with('success', $message);
    }

    public function reproConfirmation()
    {
        // Legacy "getAllReward" showed all with 'yes'. 
        // We want to show only Pending for confirmation action.
        // Pending = reward_program 'yes' AND not confirmed yet.
        $members = Member::where('reward_program', 'yes')
            ->where(function($q) {
                $q->whereNull('repro_confirmed')
                  ->orWhere('repro_confirmed', '');
            })
            ->orderBy('id_data', 'desc')
            ->get();

        return view('admin.repro.confirmation', compact('members'));
    }

    public function confirmRepro($username)
    {
        $member = Member::where('username', $username)->firstOrFail();

        // 1. Update Member Status (Legacy Logic)
        $member->update([
            'repro_confirmed' => 'yes',
            'reward_program' => 'confirmed' // Legacy changes 'yes' to 'confirmed'
        ]);

        // 2. Insert into Keuangan History (Legacy Logic)
        \App\Models\Keuangan::create([
            'user_id' => $username,
            'date_pembayaran' => now()->format('d-m-Y'), // Legacy used d-m-Y format text
            'metode_bayar' => $member->metodebayar,
            'nominal_bayar' => $member->nominalbayar,
            'bukti_bayar' => $member->buktibayar,
            'keterangan' => null,
            'status_approve' => null
        ]);

        // 3. Send email notification to user
        $targetUser = User::where('username', $username)->first();
        if ($targetUser && !empty($targetUser->email)) {
            try {
                \Illuminate\Support\Facades\Mail::to($targetUser->email)->send(new \App\Mail\RewardProgramApprovedEmail($targetUser, $member));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mengirim email konfirmasi REPRO dari admin ke ' . $username . ': ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'REPRO berhasil dikonfirmasi, dicatat di keuangan, dan notifikasi email dikirim ke user.');
    }

    public function reproConfirmedList()
    {
        // Get members and sort by latest keuangan record (confirmation date)
        // Use subquery to get max keuangan.id for each member
        $members = Member::where('reward_program', 'confirmed')
            ->where('repro_confirmed', 'yes')
            ->with('user')
            ->select('data_i4.*')
            ->selectRaw('(SELECT MAX(k.id) FROM keuangan k WHERE k.user_id = data_i4.username) as latest_keuangan_id')
            ->orderByRaw('(SELECT MAX(k.id) FROM keuangan k WHERE k.user_id = data_i4.username) DESC')
            ->orderBy('data_i4.id_data', 'desc') // Fallback to id_data if no keuangan record
            ->get();

        return view('admin.repro.confirmed', compact('members'));
    }

    public function exportReproConfirmedCsv()
    {
        $members = Member::where('reward_program', 'confirmed')
            ->where('repro_confirmed', 'yes')
            ->with('user')
            ->orderBy('id_data', 'desc')
            ->get();

        $filename = 'repro_confirmed_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ];

        $callback = function () use ($members) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['fullname', 'email']);

            foreach ($members as $member) {
                $fullName = trim($member->nama_depan ?? '');
                fputcsv($handle, [
                    $fullName !== '' ? $fullName : ($member->username ?? '-'),
                    optional($member->user)->email ?? '',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
    public function resetPassword($username)
    {
        $user = User::where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan');
        }

        $newPassword = '12345678';

        $user->update([
            'password' => bcrypt($newPassword)
        ]);

        $this->sendPasswordResetNotificationEmail($user, $newPassword);

        return redirect()->back()->with('success', 'Password untuk "' . $username . '" berhasil direset menjadi: 12345678');
    }

    protected function sendPasswordResetNotificationEmail(User $userData, string $newPassword): void
    {
        if (empty($userData->email)) {
            return;
        }

        try {
            $mail = new \App\Mail\PasswordResetEmail($userData, $newPassword);
            \Illuminate\Support\Facades\Mail::to($userData->email)->send($mail);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal mengirim email reset password ke ' . $userData->username . ': ' . $e->getMessage());
        }
    }


    public function backupDatabase()
    {
        try {
            $config = config('database.connections.mysql');
            $database = $config['database'];
            $username = $config['username'];
            $password = $config['password'];
            $host = $config['host'];
            $port = $config['port'] ?? 3306;

            // Create backups directory if not exists
            $backupDir = storage_path('app/backups');
            if (!File::exists($backupDir)) {
                File::makeDirectory($backupDir, 0755, true);
            }

            // Generate filename with timestamp
            $filename = 'backup_' . $database . '_' . date('Y-m-d_H-i-s') . '.sql';
            $filepath = $backupDir . '/' . $filename;

            // Build mysqldump command
            $command = sprintf(
                'mysqldump --host=%s --port=%s --user=%s --password=%s --single-transaction --routines --triggers %s > %s 2>&1',
                escapeshellarg($host),
                escapeshellarg($port),
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($database),
                escapeshellarg($filepath)
            );

            // Execute backup
            exec($command, $output, $returnVar);

            if ($returnVar !== 0 || !File::exists($filepath) || File::size($filepath) == 0) {
                // Try alternative method using PHP
                $filepath = $this->backupDatabasePHP($database, $filepath);
                $filename = basename($filepath);
            } else {
                // Compress the backup file
                if (function_exists('gzencode')) {
                    $content = File::get($filepath);
                    $compressed = gzencode($content, 9);
                    $compressedFile = $filepath . '.gz';
                    File::put($compressedFile, $compressed);
                    File::delete($filepath); // Delete uncompressed file
                    $filename = $filename . '.gz';
                }
            }

            return redirect()->back()->with('success', 'Backup database berhasil dibuat: ' . $filename);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat backup: ' . $e->getMessage());
        }
    }

    private function backupDatabasePHP($database, $filepath)
    {
        try {
            $tables = DB::select('SHOW TABLES');
            $tableKey = 'Tables_in_' . $database;
            
            $output = "-- Database Backup\n";
            $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
            $output .= "-- Database: {$database}\n\n";
            $output .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
            $output .= "SET AUTOCOMMIT = 0;\n";
            $output .= "START TRANSACTION;\n";
            $output .= "SET time_zone = \"+00:00\";\n\n";

            foreach ($tables as $table) {
                $tableName = $table->$tableKey;
                
                // Get table structure
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $output .= "\n-- Table structure for table `{$tableName}`\n";
                $output .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $output .= $createTable[0]->{'Create Table'} . ";\n\n";

                // Get table data
                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    $output .= "-- Dumping data for table `{$tableName}`\n";
                    
                    // Process in chunks to avoid memory issues
                    $chunkSize = 500;
                    $chunks = $rows->chunk($chunkSize);
                    
                    foreach ($chunks as $chunk) {
                        $output .= "INSERT INTO `{$tableName}` VALUES\n";
                        $values = [];
                        foreach ($chunk as $row) {
                            $rowArray = (array) $row;
                            $rowValues = [];
                            foreach ($rowArray as $value) {
                                if ($value === null) {
                                    $rowValues[] = 'NULL';
                                } else {
                                    $rowValues[] = "'" . addslashes($value) . "'";
                                }
                            }
                            $values[] = '(' . implode(',', $rowValues) . ')';
                        }
                        $output .= implode(",\n", $values) . ";\n\n";
                    }
                }
            }

            $output .= "COMMIT;\n";

            File::put($filepath, $output);

            // Compress if possible
            if (function_exists('gzencode')) {
                $content = File::get($filepath);
                $compressed = gzencode($content, 9);
                $compressedFile = $filepath . '.gz';
                File::put($compressedFile, $compressed);
                File::delete($filepath);
                return $compressedFile;
            }

            return $filepath;
        } catch (\Exception $e) {
            throw new \Exception('PHP backup method failed: ' . $e->getMessage());
        }
    }

    public function downloadBackup($filename)
    {
        $filepath = storage_path('app/backups/' . $filename);
        
        if (!File::exists($filepath)) {
            return redirect()->back()->with('error', 'File backup tidak ditemukan');
        }

        return response()->download($filepath);
    }

    public function listBackups()
    {
        $backupDir = storage_path('app/backups');
        $backups = [];

        if (File::exists($backupDir)) {
            $files = File::files($backupDir);
            foreach ($files as $file) {
                $backups[] = [
                    'filename' => $file->getFilename(),
                    'size' => $file->getSize(),
                    'created_at' => date('Y-m-d H:i:s', $file->getMTime()),
                ];
            }
            
            // Sort by created_at descending
            usort($backups, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
        }

        return $backups;
    }

    public function deleteBackup($filename)
    {
        $filepath = storage_path('app/backups/' . $filename);
        
        if (!File::exists($filepath)) {
            return redirect()->back()->with('error', 'File backup tidak ditemukan');
        }

        File::delete($filepath);

        return redirect()->back()->with('success', 'Backup berhasil dihapus');
    }

    /**
     * Display special accounts (koordinator klaster, pengurus inti)
     */
    public function specialAccounts()
    {
        // Get koordinator klaster
        $koordinatorKlaster = User::whereNotNull('klaster')
            ->where('klaster', '!=', '')
            ->orderBy('klaster')
            ->get();

        // Get pengurus inti (users with pejabat field)
        $pengurusInti = User::whereNotNull('pejabat')
            ->where('pejabat', '!=', '')
            ->orderBy('pejabat')
            ->get();

        // Get koordinator keilmuwan (might be same as klaster, or users with specific level)
        // For now, we'll include them in koordinator klaster

        return view('admin.special-accounts.index', compact('koordinatorKlaster', 'pengurusInti'));
    }

    /**
     * Reset password for a specific user
     */
    public function resetSpecialAccountPassword(Request $request, $username)
    {
        $user = User::where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan');
        }

        $user->password = Hash::make('12345678');
        $user->save();

        return redirect()->back()->with('success', "Password untuk {$user->username} berhasil direset menjadi '12345678'");
    }

    /**
     * Reset password for all users in a category
     */
    public function resetAllPasswordsByCategory(Request $request)
    {
        $category = $request->input('category');
        $count = 0;

        if ($category === 'koordinator_klaster') {
            $users = User::whereNotNull('klaster')
                ->where('klaster', '!=', '')
                ->get();
            
            foreach ($users as $user) {
                $user->password = Hash::make('12345678');
                $user->save();
                $count++;
            }
        } elseif ($category === 'pengurus_inti') {
            $users = User::whereNotNull('pejabat')
                ->where('pejabat', '!=', '')
                ->get();
            
            foreach ($users as $user) {
                $user->password = Hash::make('12345678');
                $user->save();
                $count++;
            }
        } else {
            return redirect()->back()->with('error', 'Kategori tidak valid');
        }

        return redirect()->back()->with('success', "Password untuk {$count} user berhasil direset menjadi '12345678'");
    }

    /**
     * Show the form for creating a new special account
     */
    public function createSpecialAccount()
    {
        return view('admin.special-accounts.create');
    }

    /**
     * Store a newly created special account
     */
    public function storeSpecialAccount(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:datadiri,username',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:datadiri,email',
            'password' => 'required|string|min:8',
            'account_type' => 'required|in:koordinator_klaster,pengurus_inti',
            'klaster' => 'required_if:account_type,koordinator_klaster|string|max:255|nullable',
            'pejabat' => 'required_if:account_type,pengurus_inti|string|max:255|nullable',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $userData = [
            'username' => $validated['username'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'],
            'level' => '',
            'tanggaldaftar' => now()->format('Y-m-d'),
            'email_verified_at' => $validated['status'] === 'aktif' ? now() : null,
        ];

        if ($validated['account_type'] === 'koordinator_klaster') {
            $userData['klaster'] = $validated['klaster'];
        } elseif ($validated['account_type'] === 'pengurus_inti') {
            $userData['pejabat'] = $validated['pejabat'];
        }

        User::create($userData);

        return redirect()->route('admin.special-accounts.index')
            ->with('success', 'Akun khusus berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a special account
     */
    public function editSpecialAccount($id)
    {
        $user = User::findOrFail($id);
        
        // Check if user is a special account
        if (empty($user->klaster) && empty($user->pejabat)) {
            return redirect()->route('admin.special-accounts.index')
                ->with('error', 'User ini bukan akun khusus.');
        }

        return view('admin.special-accounts.edit', compact('user'));
    }

    /**
     * Update a special account
     */
    public function updateSpecialAccount(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Check if user is a special account
        if (empty($user->klaster) && empty($user->pejabat)) {
            return redirect()->route('admin.special-accounts.index')
                ->with('error', 'User ini bukan akun khusus.');
        }

        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:datadiri,username,' . $user->id_anggota . ',id_anggota',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:datadiri,email,' . $user->id_anggota . ',id_anggota',
            'password' => 'nullable|string|min:8',
            'klaster' => 'nullable|string|max:255',
            'pejabat' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $updateData = [
            'username' => $validated['username'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        // Update klaster or pejabat based on what the user has
        if (!empty($user->klaster)) {
            $updateData['klaster'] = $validated['klaster'] ?? $user->klaster;
        }
        if (!empty($user->pejabat)) {
            $updateData['pejabat'] = $validated['pejabat'] ?? $user->pejabat;
        }

        // Update email_verified_at based on status
        if ($validated['status'] === 'aktif' && empty($user->email_verified_at)) {
            $updateData['email_verified_at'] = now();
        } elseif ($validated['status'] === 'nonaktif') {
            $updateData['email_verified_at'] = null;
        }

        $user->update($updateData);

        return redirect()->route('admin.special-accounts.index')
            ->with('success', 'Akun khusus berhasil diperbarui.');
    }

    /**
     * Delete a special account
     */
    public function destroySpecialAccount($id)
    {
        $user = User::findOrFail($id);
        
        // Check if user is a special account
        if (empty($user->klaster) && empty($user->pejabat)) {
            return redirect()->route('admin.special-accounts.index')
                ->with('error', 'User ini bukan akun khusus.');
        }

        $username = $user->username;
        $user->delete();

        return redirect()->route('admin.special-accounts.index')
            ->with('success', "Akun '{$username}' berhasil dihapus.");
    }
}



