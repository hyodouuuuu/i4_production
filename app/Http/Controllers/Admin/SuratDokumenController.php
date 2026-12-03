<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SuratResmiEmail;
use App\Models\Member;
use App\Models\Pengurus;
use App\Models\SuratDokumen;
use App\Services\SuratQrPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SuratDokumenController extends Controller
{
    protected SuratQrPdfService $pdfService;

    public function __construct(SuratQrPdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index()
    {
        $documents = SuratDokumen::orderBy('id', 'desc')->get();
        return view('admin.surat.index', compact('documents'));
    }

    public function create()
    {
        // Ambil daftar pengurus aktif dari database
        $pengurusList = Pengurus::where('is_active', true)->orderBy('urutan')->get();
        return view('admin.surat.create', compact('pengurusList'));
    }

    public function searchMembers(Request $request)
    {
        $search = trim((string) $request->query('q'));
        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $members = Member::query()
            ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
            ->where('datadiri.status', 'aktif')
            ->whereNotNull('datadiri.email')
            ->where('datadiri.email', '!=', '')
            ->where(function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where('data_i4.nama_depan', 'like', $like)
                    ->orWhere('datadiri.email', 'like', $like)
                    ->orWhere('data_i4.nomeranggota', 'like', $like);
            })
            ->select('data_i4.nama_depan as nama', 'data_i4.nomeranggota', 'datadiri.email')
            ->orderBy('data_i4.nama_depan')
            ->limit(25)
            ->get()
            ->filter(fn ($member) => filter_var(trim((string) $member->email), FILTER_VALIDATE_EMAIL))
            ->values();

        return response()->json($members);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'tujuan' => 'nullable|string|max:255',
            'email_tujuan' => 'nullable|string',
            'tanggal_surat' => 'required|date',
            'penandatangan' => 'nullable|string|max:255',
            'jabatan_penandatangan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'posisi_qr' => 'required|in:bottom-right,bottom-left,top-right,top-left',
            'halaman_qr' => 'required|integer',
            'margin_x' => 'nullable|integer|min:0|max:100',
            'margin_y' => 'nullable|integer|min:0|max:100',
            'qr_size' => 'nullable|integer|min:15|max:60',
            'file_pdf' => 'required|file|mimes:pdf|max:10240', // Maks 10MB
        ]);

        $file = $request->file('file_pdf');
        $originalName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
        $sourcePath = $file->storeAs('surat_asli/' . date('Y/m'), $originalName, 'public');

        // Buat kode verifikasi unik (format ringkas acak aman)
        do {
            $kodeVerifikasi = 'I4-' . strtoupper(Str::random(10));
        } while (SuratDokumen::where('kode_verifikasi', $kodeVerifikasi)->exists());

        $verifyUrl = url('/verify-letter/' . $kodeVerifikasi);

        $marginX = $validated['margin_x'] ?? 15;
        $marginY = $validated['margin_y'] ?? 15;
        $qrSize = $validated['qr_size'] ?? 28;

        // Generate PDF dengan QR Code tertempel
        $signedPath = $this->pdfService->stampQrCode(
            $sourcePath,
            $verifyUrl,
            $validated['posisi_qr'],
            (int) $validated['halaman_qr'],
            (int) $marginX,
            (int) $marginY,
            (int) $qrSize
        );

        // Bersihkan dan format daftar email tujuan
        $rawEmails = $validated['email_tujuan'] ?? '';
        $cleanEmails = [];
        if (!empty($rawEmails)) {
            $tokens = preg_split('/[\r\n,;]+/', $rawEmails);
            foreach ($tokens as $token) {
                $trimmed = trim($token);
                if (!empty($trimmed) && filter_var($trimmed, FILTER_VALIDATE_EMAIL)) {
                    $cleanEmails[] = strtolower($trimmed);
                }
            }
        }
        $formattedEmailTujuan = implode(', ', array_unique($cleanEmails));

        $document = SuratDokumen::create([
            'kode_verifikasi' => $kodeVerifikasi,
            'nomor_surat' => $validated['nomor_surat'],
            'perihal' => $validated['perihal'],
            'tujuan' => $validated['tujuan'] ?? null,
            'email_tujuan' => $formattedEmailTujuan ?: null,
            'tanggal_surat' => $validated['tanggal_surat'],
            'penandatangan' => $validated['penandatangan'] ?? null,
            'jabatan_penandatangan' => $validated['jabatan_penandatangan'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
            'posisi_qr' => $validated['posisi_qr'],
            'halaman_qr' => (int) $validated['halaman_qr'],
            'margin_x' => (int) $marginX,
            'margin_y' => (int) $marginY,
            'qr_size' => (int) $qrSize,
            'file_asli' => $sourcePath,
            'file_signed' => $signedPath,
            'created_by' => auth()->user()->username ?? 'admin',
        ]);

        return redirect()->route('admin.surat.show', $document->id)
            ->with('success', 'Surat berhasil diunggah, QR Code berhasil ditempel. Email TIDAK dikirim otomatis (gunakan tombol "Kirim Email" di daftar/detail surat saat siap).');
    }

    public function updateEmail(Request $request, $id)
    {
        $validated = $request->validate([
            'email_tujuan' => 'required|string',
        ]);

        $emails = array_values(array_unique(array_filter(
            array_map('trim', preg_split('/[\r\n,;]+/', $validated['email_tujuan'])),
            fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL)
        )));

        if (empty($emails)) {
            return redirect()->back()->withErrors(['email_tujuan' => 'Masukkan minimal satu alamat email yang valid.']);
        }

        $document = SuratDokumen::findOrFail($id);
        $document->email_tujuan = implode(', ', array_map('strtolower', $emails));
        $document->save();

        return redirect()->back()->with('success', 'Email penerima berhasil diatur. Surat belum dikirim.');
    }

    /**
     * Kirim email dokumen resmi ke daftar email penerima.
     */
    public function sendEmail(Request $request, $id)
    {
        $document = SuratDokumen::findOrFail($id);

        $recipients = $document->recipient_emails;
        if (empty($recipients)) {
            return redirect()->back()->with('error', 'Tidak ada alamat email penerima yang valid pada surat ini. Silakan lengkapi email terlebih dahulu.');
        }

        if (!$document->file_signed || !Storage::disk('public')->exists($document->file_signed)) {
            return redirect()->back()->with('error', 'File PDF bertanda tangan tidak ditemukan untuk dilampirkan.');
        }

        $sentCount = 0;
        $failedEmails = [];

        foreach ($recipients as $email) {
            try {
                Mail::to($email)->send(new SuratResmiEmail($document));
                $sentCount++;
            } catch (\Throwable $e) {
                $failedEmails[] = "{$email} (" . $e->getMessage() . ")";
            }
        }

        $statusMsg = "Terkirim ke {$sentCount} dari " . count($recipients) . " email penerima.";
        if (!empty($failedEmails)) {
            $statusMsg .= " Gagal: " . implode(', ', $failedEmails);
        }

        $document->sent_at = now();
        $document->last_send_status = $statusMsg;
        $document->save();

        if ($sentCount > 0) {
            return redirect()->back()->with('success', "Email surat berhasil dikirim ke {$sentCount} alamat penerima.");
        }

        return redirect()->back()->with('error', "Gagal mengirim email surat: " . implode(', ', $failedEmails));
    }

    public function show($id)
    {
        $document = SuratDokumen::findOrFail($id);
        return view('admin.surat.show', compact('document'));
    }

    public function downloadSigned($id)
    {
        $document = SuratDokumen::findOrFail($id);
        if (!$document->file_signed || !Storage::disk('public')->exists($document->file_signed)) {
            return redirect()->back()->with('error', 'File PDF bertanda tangan tidak ditemukan.');
        }

        $cleanName = 'Surat_I4_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $document->nomor_surat) . '_verified.pdf';
        return Storage::disk('public')->download($document->file_signed, $cleanName);
    }

    public function downloadOriginal($id)
    {
        $document = SuratDokumen::findOrFail($id);
        if (!$document->file_asli || !Storage::disk('public')->exists($document->file_asli)) {
            return redirect()->back()->with('error', 'File asli tidak ditemukan.');
        }

        $cleanName = 'Surat_I4_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $document->nomor_surat) . '_asli.pdf';
        return Storage::disk('public')->download($document->file_asli, $cleanName);
    }

    public function destroy($id)
    {
        $document = SuratDokumen::findOrFail($id);

        if ($document->file_asli && Storage::disk('public')->exists($document->file_asli)) {
            Storage::disk('public')->delete($document->file_asli);
        }

        if ($document->file_signed && Storage::disk('public')->exists($document->file_signed)) {
            Storage::disk('public')->delete($document->file_signed);
        }

        $document->delete();

        return redirect()->route('admin.surat.index')
            ->with('success', 'Dokumen surat berhasil dihapus.');
    }
}
