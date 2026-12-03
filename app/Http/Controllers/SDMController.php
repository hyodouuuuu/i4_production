<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use App\Models\BroadcastMessage;
use App\Models\News;
use App\Models\Education;
use App\Models\Employment;
use App\Models\Organization;
use App\Models\Research;
use App\Mail\WelcomeEmail;
use App\Mail\PasswordResetEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SDMController extends Controller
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

    public function dashboard()
    {
        $user = Auth::user();
        
        // Check if user is SDM
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak. Hanya SDM yang dapat mengakses halaman ini.');
        }
        $activeMembersQuery = Member::query()
            ->where('aktivasi', 'yes')
            ->whereNotNull('nomeranggota')
            ->where('nomeranggota', '!=', '')
            ->where('nomeranggota', '!=', '-');

        $pendingMembersQuery = Member::query()
            ->where(function ($query) {
                $query->where('aktivasi', 'no')
                    ->orWhereNull('aktivasi')
                    ->orWhere('aktivasi', '');
            });

        // 1. Stats Cards
        $stats = [
            'total_members' => (clone $activeMembersQuery)->count(),
            'pending_activation' => (clone $pendingMembersQuery)->count(),
            'repro_active' => (clone $activeMembersQuery)->where('reward_program', 'yes')->count(),
        ];

        // 2. Recent Members
        $recentMembers = (clone $activeMembersQuery)
            ->orderBy('id_data', 'desc')
            ->take(10)
            ->get();

        // 3. Charts Data
        
        // A. Region (Kawasan) - Clean GroupBy
        $regionStats = (clone $activeMembersQuery)
            ->whereNotNull('kawasan')
            ->where('kawasan', '!=', '')
            ->select('kawasan', \DB::raw('count(*) as total'))
            ->groupBy('kawasan')
            ->pluck('total', 'kawasan')
            ->toArray();

        // B. Education (Pendidikan) - Clean GroupBy
        $educationStats = (clone $activeMembersQuery)
            ->whereNotNull('pendidikan')
            ->where('pendidikan', '!=', '')
            ->select('pendidikan', \DB::raw('count(*) as total'))
            ->groupBy('pendidikan')
            ->pluck('total', 'pendidikan')
            ->toArray();

        // C. Classification (Status Keilmuwan) - Clean GroupBy
        $classificationStats = (clone $activeMembersQuery)
            ->whereNotNull('status_keilmuwan')
            ->where('status_keilmuwan', '!=', '')
            ->select('status_keilmuwan', \DB::raw('count(*) as total'))
            ->groupBy('status_keilmuwan')
            ->pluck('total', 'status_keilmuwan')
            ->toArray();

        // D. Field (Bidang Ilmu) - Keyword Matching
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
        (clone $activeMembersQuery)->select('bidang_ilmu')->chunk(1000, function ($members) use (&$fieldCounts, $fieldCategories) {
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
        
        // E. REPRO Stats
        $reproStats = [
            'Confirmed' => (clone $activeMembersQuery)->where('repro_confirmed', 'yes')->count(),
            'Pending Payment' => (clone $activeMembersQuery)->where('reward_program', 'yes')->where(function($query){ $query->whereNull('repro_confirmed')->orWhere('repro_confirmed', ''); })->count(),
            'Not Joined' => (clone $activeMembersQuery)->where(function($q){
                $q->whereNull('reward_program')->orWhere('reward_program', '!=', 'yes');
            })->count()
        ];

        // F. Klaster Keilmuwan Stats
        $klasterList = User::whereNotNull('klaster')
            ->where('klaster', '!=', '')
            ->distinct()
            ->pluck('klaster')
            ->toArray();
        
        $klasterStats = [];
        foreach ($klasterList as $klaster) {
            $count = DB::table('data_i4')
                ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
                ->where('datadiri.status', 'aktif')
                ->where('data_i4.aktivasi', 'yes')
                ->whereNotNull('data_i4.nomeranggota')
                ->where('data_i4.nomeranggota', '!=', '')
                ->where('data_i4.nomeranggota', '!=', '-')
                ->whereNotNull('data_i4.nomeranggota')
                ->where('data_i4.nomeranggota', '!=', '')
                ->where('data_i4.nomeranggota', '!=', '-')
                ->where(function($q) use ($klaster) {
                    $q->where('data_i4.status_keilmuwan', $klaster)
                      ->orWhere('data_i4.status_keilmuwan', 'like', "%{$klaster}%")
                      ->orWhere('data_i4.bidang_ilmu', 'like', "%{$klaster}%");
                })
                ->distinct('data_i4.id_data')
                ->count('data_i4.id_data');
            
            if ($count > 0) {
                $klasterStats[$klaster] = $count;
            }
        }
        
        arsort($klasterStats);

        // Recent activities for SDM
        $recentBroadcasts = BroadcastMessage::with('creator')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentNews = News::orderBy('id_news', 'desc')
            ->limit(5)
            ->get();

        return view('sdm.dashboard', compact(
            'user',
            'stats',
            'recentMembers',
            'regionStats',
            'educationStats',
            'classificationStats',
            'fieldCounts',
            'reproStats',
            'klasterStats',
            'recentBroadcasts',
            'recentNews'
        ));
    }

    // ============ MEMBERS ============
    public function members(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $query = Member::where('aktivasi', 'yes')
            ->whereNotNull('nomeranggota')
            ->where('nomeranggota', '!=', '')
            ->where('nomeranggota', '!=', '-');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_depan', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('nomeranggota', 'like', "%{$search}%")
                  ->orWhere('negara_domisili', 'like', "%{$search}%");
            });
        }

        $totalCount = $query->count();
        $members = $query->orderBy('id_data', 'desc')->get();

        return view('sdm.members.index', compact('members', 'totalCount'));
    }

    public function memberDetail($username)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $member = Member::where('username', $username)->firstOrFail();
        $userData = User::where('username', $username)->first();

        $education = Education::where('id_user', $username)->orderBy('tahun_mulai', 'desc')->get();
        $employment = Employment::where('id_user', $username)->orderBy('tahun_mulai', 'desc')->get();
        $organization = Organization::where('id_user', $username)->orderBy('tahun_mulai', 'desc')->get();
        $research = Research::where('id_user', $username)->orderBy('tahun_terbit', 'desc')->get();

        return view('sdm.members.detail', compact('member', 'userData', 'education', 'employment', 'organization', 'research'));
    }

    public function pendingActivation()
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $members = $this->applyPendingActivationFilter(Member::query())
            ->orderBy('id_data', 'desc')
            ->get();

        return view('sdm.members.pending', compact('members'));
    }

    public function activate($username)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $member = Member::where('username', $username)->firstOrFail();
        $member->update(['aktivasi' => 'yes']);

        $userData = User::where('username', $username)->first();
        if ($userData) {
            $userData->update(['status' => 'aktif', 'email_verified_at' => now()]);
            $this->sendActivationNotificationEmail($userData);
        }

        return redirect()->back()->with('success', 'Anggota berhasil diaktifkan.');
    }

    public function bulkActivate(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $usernames = $request->input('usernames', []);
        
        if (empty($usernames)) {
            return redirect()->back()->with('error', 'Tidak ada anggota yang dipilih.');
        }

        Member::whereIn('username', $usernames)->update(['aktivasi' => 'yes']);
        User::whereIn('username', $usernames)->update(['status' => 'aktif', 'email_verified_at' => now()]);

        $users = User::whereIn('username', $usernames)->get();
        foreach ($users as $userData) {
            $this->sendActivationNotificationEmail($userData);
        }

        return redirect()->back()->with('success', count($usernames) . ' anggota berhasil diaktifkan.');
    }

    protected function sendActivationNotificationEmail(User $userData): void
    {
        if (empty($userData->email)) {
            return;
        }

        try {
            Mail::to($userData->email)->send(new WelcomeEmail($userData));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email aktivasi ke ' . $userData->username . ': ' . $e->getMessage());
        }
    }
    public function resetPassword($username)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $targetUser = User::where('username', $username)->first();

        if (!$targetUser) {
            return redirect()->back()->with('error', 'User tidak ditemukan');
        }

        $newPassword = '12345678';

        $targetUser->update([
            'password' => Hash::make($newPassword)
        ]);

        $this->sendPasswordResetNotificationEmail($targetUser, $newPassword);

        return redirect()->back()->with('success', 'Password untuk "' . $username . '" berhasil direset menjadi: 12345678');
    }

    protected function sendPasswordResetNotificationEmail(User $userData, string $newPassword): void
    {
        if (empty($userData->email)) {
            return;
        }

        try {
            Mail::to($userData->email)->send(new PasswordResetEmail($userData, $newPassword));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email reset password ke ' . $userData->username . ': ' . $e->getMessage());
        }
    }
    public function updateStatus(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $username = $request->input('username');
        $status = $request->input('status');
        $pendidikan = $request->input('pendidikan');

        $member = Member::where('username', $username)->firstOrFail();

        $updateData = [];
        if ($status) {
            $updateData['status_keilmuwan'] = $status;
        }
        if ($pendidikan) {
            $updateData['pendidikan'] = $pendidikan;
            
            // Auto-update status based on pendidikan
            $expectedStatus = match($pendidikan) {
                'S3' => 'Anggota Prima',
                'S2' => 'Anggota Madya',
                'S1', 'D4' => 'Anggota Muda',
                default => 'Mahasiswa',
            };
            
            if (empty($status) || $status === $expectedStatus) {
                $updateData['status_keilmuwan'] = $expectedStatus;
            }
        }

        $member->update($updateData);

        $message = 'Status keanggotaan';
        if ($pendidikan) {
            $message .= ' dan pendidikan';
        }
        $message .= ' berhasil diperbarui';

        return redirect()->back()->with('success', $message);
    }

    // ============ BROADCAST ============
    public function broadcastIndex(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $query = BroadcastMessage::with('creator')->orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $broadcasts = $query->paginate(20);

        return view('sdm.broadcast.index', compact('broadcasts'));
    }

    public function broadcastCreate()
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $kawasanOptions = Member::where('aktivasi', 'yes')
            ->whereNotNull('kawasan')
            ->where('kawasan', '!=', '')
            ->distinct()
            ->pluck('kawasan')
            ->sort()
            ->values();

        $negaraOptions = Member::where('aktivasi', 'yes')
            ->whereNotNull('negara_domisili')
            ->where('negara_domisili', '!=', '')
            ->distinct()
            ->pluck('negara_domisili')
            ->sort()
            ->values();

        $statusKeilmuwanOptions = Member::where('aktivasi', 'yes')
            ->whereNotNull('status_keilmuwan')
            ->where('status_keilmuwan', '!=', '')
            ->distinct()
            ->pluck('status_keilmuwan')
            ->sort()
            ->values();

        $members = Member::where('aktivasi', 'yes')
            ->whereNotNull('username')
            ->orderBy('nama_depan')
            ->get(['username', 'nama_depan', 'kawasan', 'negara_domisili', 'status_keilmuwan']);

        return view('sdm.broadcast.create', compact('kawasanOptions', 'negaraOptions', 'statusKeilmuwanOptions', 'members'));
    }

    public function broadcastStore(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:500',
            'message' => 'required|string|max:10000',
            'from_name' => 'required|string|max:255',
            'from_email' => 'required|email|max:255',
            'send_type' => 'required|in:all,single,selected,kawasan,negara,klaster',
            'single_username' => 'required_if:send_type,single|string',
            'selected_usernames' => 'required_if:send_type,selected|array',
            'selected_usernames.*' => 'string',
            'filter_kawasan' => 'required_if:send_type,kawasan|string',
            'filter_negara' => 'required_if:send_type,negara|string',
            'filter_klaster' => 'required_if:send_type,klaster|string',
        ]);

        $recipients = $this->getBroadcastRecipients($validated);

        if (empty($recipients)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tidak ada penerima yang ditemukan berdasarkan filter yang dipilih.');
        }

        $recipientUsernames = $recipients->pluck('username')->toArray();
        $recipientFilters = null;
        
        if ($validated['send_type'] === 'kawasan') {
            $recipientFilters = ['kawasan' => $validated['filter_kawasan']];
        } elseif ($validated['send_type'] === 'negara') {
            $recipientFilters = ['negara' => $validated['filter_negara']];
        } elseif ($validated['send_type'] === 'klaster') {
            $recipientFilters = ['klaster' => $validated['filter_klaster']];
        }

        $broadcast = BroadcastMessage::create([
            'title' => $validated['title'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'from_name' => $validated['from_name'],
            'from_email' => $validated['from_email'],
            'send_type' => $validated['send_type'],
            'recipient_filters' => $recipientFilters,
            'recipient_usernames' => $recipientUsernames,
            'total_recipients' => count($recipients),
            'status' => 'sending',
            'created_by' => Auth::id(),
        ]);

        $sentCount = 0;
        $failedCount = 0;

        DB::beginTransaction();
        try {
            foreach ($recipients as $recipient) {
                try {
                    \App\Models\Message::create([
                        'to_username' => $recipient->username,
                        'from_name' => $validated['from_name'],
                        'from_email' => $validated['from_email'],
                        'subject' => $validated['subject'],
                        'message' => $validated['message'],
                        'is_read' => false,
                    ]);
                    $sentCount++;
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Failed to send broadcast message to ' . $recipient->username . ': ' . $e->getMessage());
                    $failedCount++;
                }
            }

            $broadcast->update([
                'total_sent' => $sentCount,
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('sdm.broadcast.index')
                ->with('success', "Broadcast berhasil dikirim ke {$sentCount} penerima." . ($failedCount > 0 ? " ({$failedCount} gagal)" : ''));

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Broadcast failed: ' . $e->getMessage());
            
            $broadcast->update(['status' => 'failed']);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengirim broadcast: ' . $e->getMessage());
        }
    }

    private function getBroadcastRecipients(array $validated)
    {
        $query = Member::where('aktivasi', 'yes')
            ->whereNotNull('username');

        switch ($validated['send_type']) {
            case 'all':
                break;
            case 'single':
                $query->where('username', $validated['single_username']);
                break;
            case 'selected':
                $query->whereIn('username', $validated['selected_usernames']);
                break;
            case 'kawasan':
                $query->where('kawasan', $validated['filter_kawasan']);
                break;
            case 'negara':
                $query->where('negara_domisili', $validated['filter_negara']);
                break;
            case 'klaster':
                $query->where('status_keilmuwan', $validated['filter_klaster']);
                break;
        }

        return $query->get();
    }

    // ============ NEWS ============
    public function newsIndex()
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $news = News::orderBy('id_news', 'desc')->get();
        return view('sdm.news.index', compact('news'));
    }

    public function newsCreate()
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        return view('sdm.news.create');
    }

    public function newsStore(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $data = [
            'judul_news' => $validated['title'],
            'isi_news' => $validated['content'],
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('news', $filename, 'public');
            $data['image_news'] = 'news/' . $filename;
        }

        $data['date_news'] = $request->input('created_at') ? date('Y-m-d', strtotime($request->input('created_at'))) : now()->format('Y-m-d');

        News::create($data);

        return redirect()->route('sdm.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function newsEdit(News $news)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        return view('sdm.news.edit', compact('news'));
    }

    public function newsUpdate(Request $request, News $news)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'created_at' => 'nullable|date',
        ]);

        $data = [
            'judul_news' => $validated['title'],
            'isi_news' => $validated['content'],
        ];

        if ($request->hasFile('image')) {
            if ($news->image_news && Storage::disk('public')->exists($news->image_news)) {
                Storage::disk('public')->delete($news->image_news);
            }

            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('news', $filename, 'public');
            $data['image_news'] = 'news/' . $filename;
        }

        if ($request->has('created_at') && $request->input('created_at')) {
            $data['date_news'] = date('Y-m-d', strtotime($request->input('created_at')));
        } elseif (!$news->date_news) {
            $data['date_news'] = now()->format('Y-m-d');
        }

        $news->update($data);

        return redirect()->route('sdm.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function newsDestroy(News $news)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        if ($news->image_news && Storage::disk('public')->exists($news->image_news)) {
            Storage::disk('public')->delete($news->image_news);
        }

        $news->delete();

        return redirect()->route('sdm.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    // ============ CHANGE PASSWORD ============
    public function showChangePassword()
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
            abort(403, 'Akses ditolak.');
        }

        return view('sdm.change-password');
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isSDM()) {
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

        return redirect()->route('sdm.change-password')
            ->with('success', 'Password berhasil diubah.');
    }
}
