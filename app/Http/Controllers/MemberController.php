<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Education;
use App\Models\Employment;
use App\Models\Organization;
use App\Models\Research;
use App\Models\Message;
use App\Mail\ContactMemberMail;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\QRCode;

class MemberController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $member = $user->member;
        $announcements = Announcement::orderByDesc('date_news')
            ->orderByDesc('id_news')
            ->limit(5)
            ->get();

        return view('member.dashboard', compact('user', 'member', 'announcements'));
    }

    public function card()
    {
        $user = Auth::user();
        $member = $user->member;
        $photoFilename = $member?->foto_profil ? basename($member->foto_profil) : null;
        $photoPath = $photoFilename ? public_path('storage/foto_profil/'.$photoFilename) : null;
        $photoSource = $photoPath && is_file($photoPath)
            ? asset('storage/foto_profil/'.rawurlencode($photoFilename))
            : null;
        $qrCodeUrl = $member?->isReproActive() && $member->nomeranggota
            ? (new QRCode())->render(route('verify.member', ['nomorAnggota' => $member->nomeranggota]))
            : null;

        return view('member.card', compact('user', 'member', 'photoSource', 'qrCodeUrl'));
    }

    public function downloadCardPDF()
    {
        $member = Auth::user()->member;

        if (! $member?->isReproActive() || blank($member->nomeranggota)) {
            return redirect()->route('member.dashboard')
                ->with('error', 'Kartu anggota digital hanya tersedia untuk member REPRO aktif dengan nomor anggota.');
        }

        $verifyUrl = route('verify.member', ['nomorAnggota' => $member->nomeranggota]);
        $qrCodeUrl = (new QRCode())->render($verifyUrl);
        $photoFilename = $member->foto_profil ? basename($member->foto_profil) : null;
        $photoPath = $photoFilename ? public_path('storage/foto_profil/'.$photoFilename) : null;
        $photoSource = $photoPath && is_file($photoPath) ? $this->imageDataUri($photoPath) : null;
        $logoSource = $this->whiteLogoDataUri(public_path('images/logoi4.png'));
        $cardBackground = $this->imageDataUri(public_path('images/card/card_background.png'));

        if (! $logoSource || ! $cardBackground) {
            throw new \RuntimeException('Aset kartu anggota tidak ditemukan atau tidak dapat dibaca.');
        }

        $paperWidth = 240;
        $paperHeight = 151.4;
        $paper = [
            0,
            0,
            $paperWidth / 25.4 * 72,
            $paperHeight / 25.4 * 72,
        ];
        $pdf = Pdf::loadView('member.card-pdf', compact(
            'member',
            'photoSource',
            'logoSource',
            'cardBackground',
            'qrCodeUrl'
        ))->setPaper($paper);
        $filename = 'kartu-anggota-i4-'.preg_replace('/[^A-Za-z0-9._-]/', '-', $member->nomeranggota).'.pdf';

        return $pdf->download($filename);
    }

    private function imageDataUri(string $path): ?string
    {
        if (! is_file($path)) {
            return null;
        }

        $imageInfo = getimagesize($path);
        $imageContents = file_get_contents($path);

        if ($imageInfo === false || $imageContents === false) {
            return null;
        }

        return 'data:'.$imageInfo['mime'].';base64,'.base64_encode($imageContents);
    }

    private function whiteLogoDataUri(string $path): ?string
    {
        if (! is_file($path)) {
            return null;
        }

        $image = imagecreatefrompng($path);

        if ($image === false) {
            return null;
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        for ($y = 0, $height = imagesy($image); $y < $height; $y++) {
            for ($x = 0, $width = imagesx($image); $x < $width; $x++) {
                $pixel = imagecolorat($image, $x, $y);
                $alpha = ($pixel >> 24) & 0x7f;

                if ($alpha < 127) {
                    imagesetpixel($image, $x, $y, imagecolorallocatealpha($image, 255, 255, 255, $alpha));
                }
            }
        }

        ob_start();
        $written = imagepng($image);
        $imageContents = ob_get_clean();
        imagedestroy($image);

        if (! $written || $imageContents === false) {
            return null;
        }

        return 'data:image/png;base64,'.base64_encode($imageContents);
    }

    public function verifyMember($nomorAnggota)
    {
        $member = Member::where('nomeranggota', $nomorAnggota)->first();
        
        return view('verify', compact('member', 'nomorAnggota'));
    }

    public function profile()
    {
        $user = Auth::user();
        $member = $user->member;
        $educations = Education::where('id_user', $user->username)->get();
        $employments = Employment::where('id_user', $user->username)->get();
        $organizations = Organization::where('id_user', $user->username)->get();
        $researches = Research::where('id_user', $user->username)->get();
        
        // Get keahlian/bidang ilmu options from statistik table
        $keahlianOptions = \DB::table('statistik')
            ->where('label', 'keahlian')
            ->pluck('legend_stat')
            ->toArray();

        return view('member.profile', compact('user', 'member', 'educations', 'employments', 'organizations', 'researches', 'keahlianOptions'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $member = $user->member;

        $validated = $request->validate([
            'nama_depan' => 'required|string|max:255',
            'gelar_depan' => 'nullable|string|max:50',
            'gelar_belakang' => 'nullable|string|max:50',
            'ttl' => 'nullable|string',
            'jenis_kelamin' => 'nullable|string',
            'agama' => 'nullable|string',
            'kawasan' => 'nullable|string',
            'negara_domisili' => 'nullable|string',
            'alamat_indonesia' => 'nullable|string',
            'nomor_telepon' => 'nullable|string',
            'pendidikan' => 'nullable|string',
            'institusi' => 'nullable|string',
            'jurusan' => 'nullable|string',
            'bidang_ilmu' => 'nullable|string',
            'bidang_kerja' => 'nullable|string',
            'google_scholar' => 'nullable|url',
            'hindex_google' => 'nullable|url|max:500',
            'hindex_scopus' => 'nullable|url|max:500',
            'kerjasama_mitra' => 'nullable|string|max:2000',
        ]);

        // Auto-update status_keilmuwan based on pendidikan
        if ($request->has('pendidikan') && $request->pendidikan) {
            $pendidikan = $request->pendidikan;
            $statusKeilmuwan = match($pendidikan) {
                'S3' => 'Anggota Prima',
                'S2' => 'Anggota Madya',
                'S1', 'D4' => 'Anggota Muda',
                default => 'Mahasiswa',
            };
            $validated['status_keilmuwan'] = $statusKeilmuwan;
        }

        $member->update($validated);

        return redirect()->route('member.profile')->with('success', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('member.profile')
                ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                ->withInput();
        }

        // Update password
        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return redirect()->route('member.profile')->with('success', 'Password berhasil diubah.');
    }

    public function updateStatus(Request $request)
    {
        $user = Auth::user();
        $member = $user->member;

        $validated = $request->validate([
            'status_keilmuwan' => 'nullable|string|in:Anggota Prima,Anggota Madya,Anggota Muda,Mahasiswa',
        ]);

        $member->update(['status_keilmuwan' => $validated['status_keilmuwan']]);

        return redirect()->route('member.profile')->with('success', 'Status keanggotaan berhasil diperbarui.');
    }

    // Education CRUD
    public function educationStore(Request $request)
    {
        session()->flash('profile_modal', 'addEducationModal');

        $validated = $request->validate([
            'jenjang_pendidikan' => 'required|string',
            'nama_sekolah' => 'required|string',
            'jurusan' => 'nullable|string',
            'tahun_mulai' => 'nullable|string',
            'tahun_selesai' => 'nullable|string',
            'negara' => 'nullable|string',
            'kota' => 'nullable|string',
            'status_lulus' => 'nullable|string',
        ]);

        $validated['id_user'] = Auth::user()->username;
        Education::create($validated);

        return redirect()->route('member.profile')->with('success', 'Riwayat pendidikan ditambahkan');
    }

    public function educationDestroy($id)
    {
        Education::where('id_riwayat', $id)
            ->where('id_user', Auth::user()->username)
            ->delete();

        return redirect()->route('member.profile')->with('success', 'Riwayat pendidikan dihapus');
    }

    public function educationUpdate(Request $request, $id)
    {
        session()->flash('profile_modal', 'editEducationModal');
        session()->flash('profile_edit_id', $id);

        $validated = $request->validate([
            'jenjang_pendidikan' => 'required|string',
            'nama_sekolah' => 'required|string',
            'jurusan' => 'nullable|string',
            'tahun_mulai' => 'nullable|string',
            'tahun_selesai' => 'nullable|string',
            'negara' => 'nullable|string',
            'kota' => 'nullable|string',
            'status_lulus' => 'nullable|string',
        ]);

        Education::where('id_riwayat', $id)
            ->where('id_user', Auth::user()->username)
            ->update($validated);

        return redirect()->route('member.profile')->with('success', 'Riwayat pendidikan diperbarui');
    }

    // Employment CRUD
    public function employmentStore(Request $request)
    {
        session()->flash('profile_modal', 'addEmploymentModal');

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string',
            'jabatan' => 'nullable|string',
            'kota' => 'nullable|string',
            'negara' => 'nullable|string',
            'tahun_mulai' => 'nullable|string',
            'tahun_selesai' => 'nullable|string',
        ]);

        $validated['id_user'] = Auth::user()->username;
        Employment::create($validated);

        return redirect()->route('member.profile')->with('success', 'Riwayat pekerjaan ditambahkan');
    }
    public function employmentDestroy($id)
    {
        Employment::where('id_pekerjaan', $id)
            ->where('id_user', Auth::user()->username)
            ->delete();

        return redirect()->route('member.profile')->with('success', 'Riwayat pekerjaan dihapus');
    }

    public function employmentUpdate(Request $request, $id)
    {
        session()->flash('profile_modal', 'editEmploymentModal');
        session()->flash('profile_edit_id', $id);

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string',
            'jabatan' => 'nullable|string',
            'kota' => 'nullable|string',
            'negara' => 'nullable|string',
            'tahun_mulai' => 'nullable|string',
            'tahun_selesai' => 'nullable|string',
        ]);

        Employment::where('id_pekerjaan', $id)
            ->where('id_user', Auth::user()->username)
            ->update($validated);

        return redirect()->route('member.profile')->with('success', 'Riwayat pekerjaan diperbarui');
    }
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ]);

        $user = Auth::user();
        $member = $user->member;

        if (! $member) {
            return redirect()->route('member.profile')->with('error', 'Data member tidak ditemukan');
        }

        if (! $request->hasFile('foto_profil')) {
            return redirect()->route('member.profile')->with('error', 'Gagal mengupload foto');
        }

        if ($member->foto_profil) {
            if (Storage::disk('public')->exists('foto_profil/' . $member->foto_profil)) {
                Storage::disk('public')->delete('foto_profil/' . $member->foto_profil);
            }

            $oldPublicPhoto = public_path('storage/foto_profil/' . $member->foto_profil);
            if (file_exists($oldPublicPhoto)) {
                @unlink($oldPublicPhoto);
            }
        }

        $file = $request->file('foto_profil');
        $filename = $user->username . '_' . time() . '.' . strtolower($file->getClientOriginalExtension());

        Storage::disk('public')->makeDirectory('foto_profil');
        $file->storeAs('foto_profil', $filename, 'public');

        $publicStorageDir = public_path('storage/foto_profil');
        if (! is_dir($publicStorageDir)) {
            mkdir($publicStorageDir, 0755, true);
        }

        $storedFile = storage_path('app/public/foto_profil/' . $filename);
        if (file_exists($storedFile)) {
            copy($storedFile, $publicStorageDir . DIRECTORY_SEPARATOR . $filename);
        }

        $member->foto_profil = $filename;
        $member->save();

        return redirect()->route('member.profile')->with('success', 'Foto profil berhasil diperbarui');
    }

    public function deletePhoto()
    {
        $user = Auth::user();
        $member = $user->member;

        if (! $member) {
            return redirect()->route('member.profile')->with('error', 'Data member tidak ditemukan');
        }

        if (! $member->foto_profil) {
            return redirect()->route('member.profile')->with('error', 'Tidak ada foto untuk dihapus');
        }

        if (Storage::disk('public')->exists('foto_profil/' . $member->foto_profil)) {
            Storage::disk('public')->delete('foto_profil/' . $member->foto_profil);
        }

        $publicPhotoPath = public_path('storage/foto_profil/' . $member->foto_profil);
        if (file_exists($publicPhotoPath)) {
            @unlink($publicPhotoPath);
        }

        $member->foto_profil = null;
        $member->save();

        return redirect()->route('member.profile')->with('success', 'Foto profil berhasil dihapus');
    }

    public function searchMembers(Request $request)
    {
        $user = Auth::user();
        $member = $user->member;
        
        // Check if user is REPRO member with valid status
        $isReproValid = false;
        if ($member && $member->repro_confirmed === 'yes' && $member->repro_waktuperpanjang) {
            $isReproValid = \Carbon\Carbon::parse($member->repro_waktuperpanjang)->gte(\Carbon\Carbon::today());
        }
        
        $query = Member::where('aktivasi', 'yes'); // Only show activated members
        
        // Filter by Bidang Keilmuwan (status_keilmuwan) - AND logic
        if ($request->filled('status_keilmuwan')) {
            $query->where('status_keilmuwan', $request->status_keilmuwan);
        }
        
        // Filter by Negara - AND logic
        if ($request->filled('negara')) {
            $query->where('negara_domisili', 'like', '%' . $request->negara . '%');
        }
        
        // Filter by Kawasan - AND logic
        if ($request->filled('kawasan')) {
            $query->where('kawasan', $request->kawasan);
        }
        
        // Search by name - only nama_depan exists
        if ($request->filled('nama')) {
            $query->where('nama_depan', 'like', '%' . $request->nama . '%');
        }
        
        $members = $query->orderBy('nama_depan', 'asc')->paginate(20);
        
        // Get filter options
        $statusKeilmuwanOptions = ['Anggota Prima', 'Anggota Madya', 'Anggota Muda', 'Mahasiswa'];
        $kawasanOptions = ['Indonesia', 'AS dan Kanada', 'Asia Tenggara', 'Asia Timur', 'Eropa & Inggris Raya', 'Australia', 'Timur Tengah dan Afrika'];
        $negaraOptions = Member::where('aktivasi', 'yes')
            ->whereNotNull('negara_domisili')
            ->where('negara_domisili', '!=', '')
            ->distinct()
            ->pluck('negara_domisili')
            ->sort()
            ->values();
        
        return view('member.search', compact('members', 'statusKeilmuwanOptions', 'kawasanOptions', 'negaraOptions', 'isReproValid'));
    }

    public function sendMessage(Request $request, $username)
    {
        $targetMember = Member::where('username', $username)
            ->where('aktivasi', 'yes')
            ->firstOrFail();

        $validated = $request->validate([
            'from_name' => 'required|string|max:255',
            'from_email' => 'required|email|max:255',
            'subject' => 'required|string|max:500',
            'message' => 'required|string|max:5000',
        ]);

        Message::create([
            'to_username' => $username,
            'from_name' => $validated['from_name'],
            'from_email' => $validated['from_email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        $targetUser = $targetMember->user;
        $emailSent = false;
        $emailError = null;

        if ($targetUser && !empty($targetUser->email)) {
            try {
                Mail::to($targetUser->email)->send(
                    new ContactMemberMail(
                        $validated['from_name'],
                        $validated['from_email'],
                        $validated['message'],
                        $targetMember->nama_depan ?? $targetUser->name ?? $username
                    )
                );
                $emailSent = true;
            } catch (\Throwable $e) {
                $emailError = $e->getMessage();
                report($e);
            }
        }

        $user = Auth::user();
        $successMessage = 'Pesan Anda berhasil dikirim ke ' . ($targetMember->nama_depan ?? $username) . '.';

        if (! $emailSent) {
            $successMessage .= ' Pesan internal tersimpan, tetapi email belum terkirim';
            if ($emailError) {
                $successMessage .= ': ' . $emailError;
            }
            $successMessage .= '.';
        }

        if ($user->isKoordinatorKlaster()) {
            return redirect()->route('klaster-coordinator.dashboard')->with('success', $successMessage);
        }

        return redirect()->back()->with('success', $successMessage);
    }
    public function inbox()
    {
        $user = Auth::user();
        $messages = Message::where('to_username', $user->username)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $unreadCount = Message::where('to_username', $user->username)
            ->where('is_read', false)
            ->count();
        
        return view('member.inbox', compact('messages', 'unreadCount'));
    }

    /**
     * API endpoint to check unread messages count
     */
    public function checkUnreadMessages()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = Auth::user();
        $unreadCount = Message::where('to_username', $user->username)
            ->where('is_read', false)
            ->count();

        // Get latest unread message
        $latestUnread = Message::where('to_username', $user->username)
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->first();

        return response()->json([
            'unread_count' => $unreadCount,
            'latest_message' => $latestUnread ? [
                'id' => $latestUnread->id,
                'subject' => $latestUnread->subject,
                'from_name' => $latestUnread->from_name,
                'created_at' => $latestUnread->created_at->format('Y-m-d H:i:s'),
            ] : null,
        ]);
    }

    public function markAsRead($id)
    {
        $user = Auth::user();
        
        if ($id === 'all') {
            // Mark all as read
            Message::where('to_username', $user->username)
                ->where('is_read', false)
                ->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
            
            return redirect()->back()->with('success', 'Semua pesan ditandai sebagai sudah dibaca.');
        }
        
        $message = Message::where('id', $id)
            ->where('to_username', $user->username)
            ->firstOrFail();
        
        $message->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Pesan ditandai sebagai sudah dibaca.');
    }

    public function markAsUnread($id)
    {
        $user = Auth::user();
        $message = Message::where('id', $id)
            ->where('to_username', $user->username)
            ->firstOrFail();
        
        $message->update([
            'is_read' => false,
            'read_at' => null,
        ]);
        
        return redirect()->back()->with('success', 'Pesan ditandai sebagai belum dibaca.');
    }

    public function deleteMessage($id)
    {
        $user = Auth::user();
        $message = Message::where('id', $id)
            ->where('to_username', $user->username)
            ->firstOrFail();
        
        $message->delete();
        
        return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
    }
}
















