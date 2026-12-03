<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Display a listing of resource.
     */
    public function index()
    {
        $news = News::orderBy('id_news', 'desc')->get();
        return view('admin.news.index', compact('news'));
    }

    /**
     * Show form for creating a new resource.
     */
    public function create()
    {
        return view('admin.news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        // Map to database column names
        $data = [
            'judul_news' => $validated['title'],
            'isi_news' => $validated['content'],
            'image_news' => null, // Default value to prevent SQL error
        ];

        // Handle file upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('news', $filename, 'public');
            $data['image_news'] = 'news/' . $filename;
        }

        // Set date_news if not provided
        $data['date_news'] = $request->input('created_at') ? date('Y-m-d', strtotime($request->input('created_at'))) : now()->format('Y-m-d');

        News::create($data);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Display specified resource.
     */
    public function show(News $news)
    {
        return view('admin.news.show', compact('news'));
    }

    /**
     * Show form for editing specified resource.
     */
    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    /**
     * Update specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'created_at' => 'nullable|date',
        ]);

        // Map to database column names
        $data = [
            'judul_news' => $validated['title'],
            'isi_news' => $validated['content'],
        ];

        // Handle file upload
        if ($request->hasFile('image')) {
            // Delete old file if exists
            if ($news->image_news && Storage::disk('public')->exists($news->image_news)) {
                Storage::disk('public')->delete($news->image_news);
            }

            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\\.-]/', '_', $file->getClientOriginalName());
            $file->storeAs('news', $filename, 'public');
            $data['image_news'] = 'news/' . $filename;
        }

        // Set date_news if provided, otherwise keep existing
        if ($request->has('created_at') && $request->input('created_at')) {
            $data['date_news'] = date('Y-m-d', strtotime($request->input('created_at')));
        } elseif (!$news->date_news) {
            $data['date_news'] = now()->format('Y-m-d');
        }

        $news->update($data);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Remove specified resource from storage.
     */
    public function destroy(News $news)
    {
        // Delete image if exists
        if ($news->image_news && Storage::disk('public')->exists($news->image_news)) {
            Storage::disk('public')->delete($news->image_news);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
