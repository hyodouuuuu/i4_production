<?php

namespace App\Http\Controllers;

use App\Enums\PaperSubmissionStatus;
use App\Models\PaperSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DigitalLibraryController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');
        $category = $validated['category'] ?? '';

        $submissions = PaperSubmission::query()
            ->where('status', PaperSubmissionStatus::Published)
            ->with([
                'authors' => fn ($query) => $query->orderBy('author_order'),
                'publication',
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.$search.'%';
                $query->where(function ($nested) use ($pattern): void {
                    $nested->where('title', 'like', $pattern)
                        ->orWhereRaw('CAST(keywords AS CHAR) LIKE ?', [$pattern])
                        ->orWhereHas('authors', fn ($authors) => $authors->where('author_name', 'like', $pattern));
                });
            })
            ->when($category !== '', fn ($query) => $query->where('research_category', $category))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $categories = PaperSubmission::query()
            ->where('status', PaperSubmissionStatus::Published)
            ->whereNotNull('research_category')
            ->where('research_category', '!=', '')
            ->distinct()
            ->orderBy('research_category')
            ->pluck('research_category');

        return view('digital-library.index', compact('submissions', 'categories', 'search', 'category'));
    }

    public function show(string $submissionCode): View
    {
        $submission = $this->publishedSubmission($submissionCode)->load([
            'authors' => fn ($query) => $query->orderBy('author_order'),
            'publication',
        ]);

        return view('digital-library.show', compact('submission'));
    }

    public function download(string $submissionCode): StreamedResponse
    {
        $submission = $this->publishedSubmission($submissionCode);
        $paperFile = $submission->files()
            ->where('is_final', true)
            ->orderByDesc('version_number')
            ->firstOrFail();

        if (! Storage::disk('private')->exists($paperFile->file_path)) {
            abort(404, 'File paper tidak ditemukan.');
        }

        return Storage::disk('private')->download(
            $paperFile->file_path,
            basename(str_replace('\\', '/', $paperFile->original_filename)),
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ],
        );
    }

    private function publishedSubmission(string $submissionCode): PaperSubmission
    {
        return PaperSubmission::query()
            ->where('submission_code', $submissionCode)
            ->where('status', PaperSubmissionStatus::Published)
            ->firstOrFail();
    }
}
