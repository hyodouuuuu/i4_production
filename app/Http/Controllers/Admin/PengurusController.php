<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengurusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penguruses = Pengurus::orderBy('urutan')->orderBy('jabatan')->get();
        return view('admin.pengurus.index', compact('penguruses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pengurus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'gelar_depan' => 'nullable|string|max:100',
            'gelar_belakang' => 'nullable|string|max:100',
            'ttd_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:6144',
            'is_active' => 'boolean',
            'urutan' => 'nullable|integer|min:0',
        ]);

        // Handle file upload
        if ($request->hasFile('ttd_image')) {
            $file = $request->file('ttd_image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('pengurus/ttd', $filename, 'public');
            $validated['ttd_image'] = 'storage/pengurus/ttd/' . $filename;
        }

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('pengurus/foto', $filename, 'public');
            $validated['foto_profil'] = 'storage/pengurus/foto/' . $filename;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['urutan'] = $validated['urutan'] ?? 0;

        Pengurus::create($validated);

        return redirect()->route('admin.pengurus.index')
            ->with('success', 'Pengurus berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengurus $penguru)
    {
        return view('admin.pengurus.show', ['pengurus' => $penguru]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengurus $penguru)
    {
        return view('admin.pengurus.edit', ['pengurus' => $penguru]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengurus $penguru)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'gelar_depan' => 'nullable|string|max:100',
            'gelar_belakang' => 'nullable|string|max:100',
            'ttd_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:6144',
            'is_active' => 'boolean',
            'urutan' => 'nullable|integer|min:0',
        ]);

        // Handle file upload
        if ($request->hasFile('ttd_image')) {
            // Delete old file if exists
            if ($penguru->ttd_image) {
                $oldPath = str_replace('storage/', '', $penguru->ttd_image);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $file = $request->file('ttd_image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('pengurus/ttd', $filename, 'public');
            $validated['ttd_image'] = 'storage/pengurus/ttd/' . $filename;
        } else {
            // Keep existing image if not uploading new one
            unset($validated['ttd_image']);
        }

        if ($request->hasFile('foto_profil')) {
            if ($penguru->foto_profil && str_starts_with($penguru->foto_profil, 'storage/')) {
                $oldPath = str_replace('storage/', '', $penguru->foto_profil);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $file = $request->file('foto_profil');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('pengurus/foto', $filename, 'public');
            $validated['foto_profil'] = 'storage/pengurus/foto/' . $filename;
        } else {
            unset($validated['foto_profil']);
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['urutan'] = $validated['urutan'] ?? 0;

        $penguru->update($validated);

        return redirect()->route('admin.pengurus.index')
            ->with('success', 'Pengurus berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengurus $penguru)
    {
        // Delete signature image if exists
        if ($penguru->ttd_image) {
            $oldPath = str_replace('storage/', '', $penguru->ttd_image);
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        if ($penguru->foto_profil && str_starts_with($penguru->foto_profil, 'storage/')) {
            $oldPath = str_replace('storage/', '', $penguru->foto_profil);
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $penguru->delete();

        return redirect()->route('admin.pengurus.index')
            ->with('success', 'Pengurus berhasil dihapus.');
    }
}
