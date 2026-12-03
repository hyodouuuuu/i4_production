<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of announcements.
     */
    public function index()
    {
        $announcements = Announcement::orderBy('id_news', 'desc')->get();
        return view('admin.announcements.index', compact('announcements'));
    }

    /**
     * Show form for creating a new announcement.
     */
    public function create()
    {
        return view('admin.announcements.create');
    }

    /**
     * Store a newly created announcement in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'created_at' => 'nullable|date',
        ]);

        $data = [
            'judul_news' => $validated['title'],
            'isi_news' => $validated['content'],
            'image_news' => '',
            'date_news' => $request->filled('created_at')
                ? date('Y-m-d', strtotime($request->input('created_at')))
                : now()->format('Y-m-d'),
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('announcements', $filename, 'public');
            $data['image_news'] = 'announcements/' . $filename;
        }

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    /**
     * Display specified announcement.
     */
    public function show(Announcement $announcement)
    {
        return view('admin.announcements.show', compact('announcement'));
    }

    /**
     * Show form for editing specified announcement.
     */
    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    /**
     * Update specified announcement in storage.
     */
    public function update(Request $request, Announcement $announcement)
    {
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
            if ($announcement->image_news && Storage::disk('public')->exists($announcement->image_news)) {
                Storage::disk('public')->delete($announcement->image_news);
            }

            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('announcements', $filename, 'public');
            $data['image_news'] = 'announcements/' . $filename;
        }

        if ($request->filled('created_at')) {
            $data['date_news'] = date('Y-m-d', strtotime($request->input('created_at')));
        } elseif (!$announcement->date_news) {
            $data['date_news'] = now()->format('Y-m-d');
        }

        $announcement->update($data);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Remove specified announcement from storage.
     */
    public function destroy(Announcement $announcement)
    {
        if ($announcement->image_news && Storage::disk('public')->exists($announcement->image_news)) {
            Storage::disk('public')->delete($announcement->image_news);
        }

        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
