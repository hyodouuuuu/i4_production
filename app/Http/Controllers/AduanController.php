<?php

namespace App\Http\Controllers;

use App\Models\Aduan;
use Illuminate\Http\Request;

class AduanController extends Controller
{
    // Publik: Form aduan
    public function create()
    {
        return view('aduan.create');
    }

    // Publik: Simpan aduan
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        Aduan::create($request->all());

        return back()->with('success', 'Aduan Anda berhasil dikirim. Terima kasih.');
    }
}
