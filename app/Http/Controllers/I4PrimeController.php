<?php

namespace App\Http\Controllers;

use App\Models\I4PrimeSubmission;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class I4PrimeController extends Controller
{
    // Member: List my submissions
    public function mySubmissions()
    {
        $submissions = I4PrimeSubmission::where('username', Auth::user()->username)
            ->orderBy('id_submission', 'desc')
            ->get();

        return view('member.i4prime.index', compact('submissions'));
    }

    // Member: Show submission form
    public function create()
    {
        $user = Auth::user();
        $member = $user->member;
        
        // Check if user is REPRO member with valid status
        $isReproValid = false;
        if ($member && $member->repro_confirmed === 'yes' && $member->repro_waktuperpanjang) {
            $isReproValid = \Carbon\Carbon::parse($member->repro_waktuperpanjang)->gte(\Carbon\Carbon::today());
        }
        
        $klasters = [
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
            'Teknik dan Sains Atmosfer dan Kebumian',
        ];

        return view('member.i4prime.create', compact('klasters', 'isReproValid'));
    }

    // Member: Store submission
    public function store(Request $request)
    {
        // Check REPRO status first (server-side validation)
        $user = Auth::user();
        $member = $user->member;
        
        $isReproValid = false;
        if ($member && $member->repro_confirmed === 'yes' && $member->repro_waktuperpanjang) {
            $isReproValid = \Carbon\Carbon::parse($member->repro_waktuperpanjang)->gte(\Carbon\Carbon::today());
        }
        
        if (!$isReproValid) {
            return redirect()->route('member.i4prime.create')
                ->with('error', 'Anda tidak terdaftar sebagai anggota REPRO aktif. Silakan perpanjang REPRO Anda terlebih dahulu.');
        }
        
        $validated = $request->validate([
            'klaster_submit' => 'required|string',
            'title' => 'required|string|max:500',
            'objective' => 'required|string',
            'methodology' => 'required|string',
            'findings' => 'required|string',
            'file_artikel' => 'required|file|mimes:pdf|max:2048', // Max 2MB [[memory:960746]]
        ]);

        // Handle file upload to PRIVATE storage (not publicly accessible)
        $filePath = null;
        if ($request->hasFile('file_artikel')) {
            $file = $request->file('file_artikel');
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', substr($validated['title'], 0, 20)) . '.' . $file->getClientOriginalExtension();
            Storage::disk('private')->putFileAs('i4prime', $file, $fileName);
            $filePath = $fileName;
        }

        $submission = I4PrimeSubmission::create([
            'username' => Auth::user()->username,
            'klaster_submit' => $validated['klaster_submit'],
            'title' => $validated['title'],
            'objective' => $validated['objective'],
            'methodology' => $validated['methodology'],
            'findings' => $validated['findings'],
            'file_path' => $filePath,
            'date_submit' => now()->format('Y-m-d'),
            'date_reviewed_1' => now()->format('Y-m-d'),
        ]);

        try {
            \Illuminate\Support\Facades\Mail::to(Auth::user()->email)->send(new \App\Mail\I4PrimeSubmitted($submission));
        } catch (\Exception $e) {
             \Illuminate\Support\Facades\Log::error('Email I4Prime failed: ' . $e->getMessage());
        }

        return redirect()->route('member.i4prime.index')->with('success', 'Artikel berhasil disubmit!');
    }

    // Member: View submission detail
    public function show($id)
    {
        $submission = I4PrimeSubmission::where('id_submission', $id)
            ->where('username', Auth::user()->username)
            ->firstOrFail();

        return view('member.i4prime.show', compact('submission'));
    }
}
