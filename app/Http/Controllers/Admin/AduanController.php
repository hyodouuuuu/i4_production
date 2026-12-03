<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aduan;
use Illuminate\Http\Request;

class AduanController extends Controller
{
    public function index()
    {
        $aduans = Aduan::latest()->get();
        return view('admin.aduan.index', compact('aduans'));
    }

    public function show(Aduan $aduan)
    {
        return view('admin.aduan.show', compact('aduan'));
    }

    public function updateStatus(Request $request, Aduan $aduan)
    {
        $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        $aduan->update(['status' => $request->status]);

        return back()->with('success', 'Status aduan berhasil diperbarui.');
    }

    public function destroy(Aduan $aduan)
    {
        $aduan->delete();
        return redirect()->route('admin.aduan.index')->with('success', 'Aduan berhasil dihapus.');
    }
}
