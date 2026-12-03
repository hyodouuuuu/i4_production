<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReproController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $member = $user->member;

        return view('member.repro.index', compact('user', 'member'));
    }

    public function register()
    {
        $member = Auth::user()->member;

        if ($member && (
            \in_array($member->reward_program, ['yes', 'confirmed'], true)
            || $member->repro_confirmed === 'yes'
        )) {
            return redirect()->route('member.repro.index')->with('info', 'Anda sudah terdaftar REPRO');
        }

        return view('member.repro.register', compact('member'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pembayaran' => 'required|date',
            'metode_bayar' => 'required|string|in:Paypal,Transfer Bank',
            'nominal_pembayaran' => 'required|string|in:25 USD setara 375.000,10 USD setara 150.000',
            'keterangan_pembayaran' => 'required|string|in:2022,2023,2024,2025,2026',
            'bukti_bayar' => 'required|file|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $member = Auth::user()->member;

        if (!$member) {
            return redirect()->route('member.dashboard')->with('error', 'Data member belum tersedia. Silakan lengkapi profil terlebih dahulu.');
        }

        $buktiBayar = null;
        if ($request->hasFile('bukti_bayar')) {
            $file = $request->file('bukti_bayar');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            Storage::disk('private')->putFileAs('repro', $file, $filename);
            $buktiBayar = $filename;
        }

        $tahun = $validated['keterangan_pembayaran'];
        $nextbayar = $tahun . '-12-31';

        $member->update([
            'reward_program' => 'yes',
            'metodebayar' => $validated['metode_bayar'],
            'nominalbayar' => $validated['nominal_pembayaran'],
            'buktibayar' => $buktiBayar,
            'tanggalbayar' => $validated['tanggal_pembayaran'],
            'repro_waktubayar' => now()->format('Y-m-d'),
            'repro_waktuperpanjang' => $nextbayar,
            'reward_program_keterangan' => $tahun,
            'repro_confirmed' => null,
        ]);

        // Refresh member untuk memastikan data terbaru
        $member->refresh();

        // Kirim email notifikasi
        try {
            $email = Auth::user()->email;
            \Illuminate\Support\Facades\Log::info('Attempting to send REPRO email to: ' . $email);
            \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\ReproSubmitted($member));
            \Illuminate\Support\Facades\Log::info('REPRO email sent successfully to: ' . $email);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Email REPRO failed: ' . $e->getMessage() . ' - Trace: ' . $e->getTraceAsString());
        }

        return redirect()->route('member.repro.register', ['success' => 'true']);
    }

    public function extend()
    {
        $member = Auth::user()->member;

        if (!$member) {
            return redirect()->route('member.dashboard')->with('error', 'Data member belum tersedia.');
        }

        if (
            ! \in_array($member->reward_program, ['yes', 'confirmed'], true)
            && $member->repro_confirmed !== 'yes'
        ) {
            return redirect()->route('member.repro.register');
        }

        return view('member.repro.extend', compact('member'));
    }

    public function processExtend(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pembayaran' => 'required|date',
            'metode_bayar' => 'required|string|in:Paypal,Transfer Bank',
            'nominal_pembayaran' => 'required|string|in:25 USD setara 375.000,10 USD setara 150.000',
            'keterangan_pembayaran' => 'required|string|in:2022,2023,2024,2025,2026',
            'bukti_bayar' => 'required|file|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $member = Auth::user()->member;

        if (!$member) {
            return redirect()->route('member.dashboard')->with('error', 'Data member belum tersedia.');
        }

        $buktiBayar = null;
        if ($request->hasFile('bukti_bayar')) {
            $file = $request->file('bukti_bayar');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            Storage::disk('private')->putFileAs('repro', $file, $filename);
            $buktiBayar = $filename;
        }

        $tahun = $validated['keterangan_pembayaran'];
        $nextbayar = $tahun . '-12-31';

        $member->update([
            'reward_program' => 'yes',
            'metodebayar' => $validated['metode_bayar'],
            'nominalbayar' => $validated['nominal_pembayaran'],
            'buktibayar' => $buktiBayar,
            'tanggalbayar' => $validated['tanggal_pembayaran'],
            'repro_waktubayar' => now()->format('Y-m-d'),
            'repro_waktuperpanjang' => $nextbayar,
            'reward_program_keterangan' => $tahun,
            'repro_confirmed' => null,
        ]);

        // Refresh member untuk memastikan data terbaru
        $member->refresh();

        // Kirim email notifikasi
        try {
            $email = Auth::user()->email;
            \Illuminate\Support\Facades\Log::info('Attempting to send REPRO extend email to: ' . $email);
            \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\ReproSubmitted($member));
            \Illuminate\Support\Facades\Log::info('REPRO extend email sent successfully to: ' . $email);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Email REPRO extend failed: ' . $e->getMessage() . ' - Trace: ' . $e->getTraceAsString());
        }

        return redirect()->route('member.repro.register', ['success' => 'true']);
    }
}
