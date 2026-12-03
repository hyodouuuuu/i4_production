<?php

namespace App\Http\Controllers;

use App\Models\SuratDokumen;
use Illuminate\Http\Request;

class VerifyLetterController extends Controller
{
    /**
     * Tampilkan halaman verifikasi keaslian surat i4indonesia.org
     */
    public function verify(string $kode)
    {
        $document = SuratDokumen::where('kode_verifikasi', $kode)->first();

        return view('frontend.verify-letter', compact('document', 'kode'));
    }
}
