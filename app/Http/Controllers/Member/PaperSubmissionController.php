<?php

namespace App\Http\Controllers\Member;

use App\Enums\PaperSubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\PaperSubmission;
use App\Models\User;
use App\Services\PaperSubmissionEligibility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PaperSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $submissions = PaperSubmission::query()
            ->where('user_id', $request->user()->id_anggota)
            ->with(['files' => fn ($query) => $query->orderByDesc('version_number')])
            ->latest()
            ->paginate(10);

        return view('member.papers.index', compact('submissions'));
    }

    public function create(Request $request, PaperSubmissionEligibility $eligibility): View
    {
        return view('member.papers.create', [
            'eligibilityError' => $eligibility->denialReason($request->user()),
            'maxFileSizeKb' => config('paper_submission.max_file_size_kb'),
        ]);
    }

    public function store(Request $request, PaperSubmissionEligibility $eligibility): RedirectResponse
    {
        $user = $request->user();
        $denialReason = $eligibility->denialReason($user);

        if ($denialReason !== null) {
            return back()->withErrors(['repro' => $denialReason]);
        }

        $validated = $request->validate($this->submissionRules());
        $uploadedFile = $validated['paper_file'];
        $submissionCode = $this->generateSubmissionCode();
        $filePath = $this->storePrivateFile($uploadedFile, $submissionCode);

        try {
            $submission = DB::transaction(function () use ($validated, $user, $submissionCode, $filePath, $uploadedFile) {
                $submission = PaperSubmission::create([
                    'submission_code' => $submissionCode,
                    'user_id' => $user->id_anggota,
                    'title' => $validated['title'],
                    'abstract' => $validated['abstract'],
                    'keywords' => $this->parseKeywords($validated['keywords'] ?? ''),
                    'research_category' => $validated['research_category'],
                    'language' => $validated['language'],
                    'status' => PaperSubmissionStatus::Submitted,
                    'submitted_at' => now(),
                ]);

                foreach ($validated['authors'] as $index => $author) {
                    $submission->authors()->create([
                        'author_name' => $author['author_name'],
                        'affiliation' => $author['affiliation'],
                        'email' => $author['email'] ?? null,
                        'author_order' => $index + 1,
                        'is_corresponding_author' => (bool) ($author['is_corresponding_author'] ?? false),
                    ]);
                }

                $submission->files()->create([
                    'version_number' => 1,
                    'file_path' => $filePath,
                    'original_filename' => $uploadedFile->getClientOriginalName(),
                    'mime_type' => 'application/pdf',
                    'file_size' => $uploadedFile->getSize(),
                    'uploaded_by' => $user->id_anggota,
                    'is_final' => true,
                ]);

                $submission->statusHistories()->create([
                    'old_status' => null,
                    'new_status' => PaperSubmissionStatus::Submitted,
                    'changed_by' => $user->id_anggota,
                    'notes' => 'Submission dibuat oleh pemilik.',
                ]);

                return $submission;
            });
        } catch (Throwable $exception) {
            $this->removeStoredFile($filePath);

            throw $exception;
        }

        return redirect()
            ->route('member.papers.show', $submission)
            ->with('success', 'Paper berhasil diajukan.');
    }

    public function show(Request $request, string $submission): View
    {
        $paperSubmission = $this->ownedSubmission($request->user(), $submission)
            ->load([
                'authors' => fn ($query) => $query->orderBy('author_order'),
                'files' => fn ($query) => $query->orderByDesc('version_number'),
                'reviews' => fn ($query) => $query->orderByDesc('review_round')->orderByDesc('reviewed_at'),
                'statusHistories' => fn ($query) => $query->with('changedBy')->latest(),
            ]);

        return view('member.papers.show', compact('paperSubmission'));
    }

    public function revise(Request $request, string $submission): RedirectResponse
    {
        $paperSubmission = $this->ownedSubmission($request->user(), $submission);

        if ($paperSubmission->status !== PaperSubmissionStatus::RevisionRequested) {
            abort(403, 'Revisi hanya dapat diunggah saat status submission meminta revisi.');
        }

        $validated = $request->validate([
            'paper_file' => [
                'required',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'extensions:pdf',
                'max:'.config('paper_submission.max_file_size_kb'),
            ],
            'revision_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $uploadedFile = $validated['paper_file'];
        $filePath = $this->storePrivateFile($uploadedFile, $paperSubmission->submission_code);

        try {
            DB::transaction(function () use ($request, $paperSubmission, $uploadedFile, $validated, $filePath): void {
                $lockedSubmission = PaperSubmission::query()
                    ->whereKey($paperSubmission->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedSubmission->user_id !== $request->user()->id_anggota
                    || $lockedSubmission->status !== PaperSubmissionStatus::RevisionRequested) {
                    abort(403, 'Revisi hanya dapat diunggah oleh pemilik saat status meminta revisi.');
                }

                $nextVersion = ((int) $lockedSubmission->files()->max('version_number')) + 1;
                $lockedSubmission->files()->where('is_final', true)->update(['is_final' => false]);
                $lockedSubmission->files()->create([
                    'version_number' => $nextVersion,
                    'file_path' => $filePath,
                    'original_filename' => $uploadedFile->getClientOriginalName(),
                    'mime_type' => 'application/pdf',
                    'file_size' => $uploadedFile->getSize(),
                    'uploaded_by' => $request->user()->id_anggota,
                    'revision_notes' => $validated['revision_notes'] ?? null,
                    'is_final' => true,
                ]);
            });
        } catch (Throwable $exception) {
            $this->removeStoredFile($filePath);

            throw $exception;
        }

        return redirect()
            ->route('member.papers.show', $paperSubmission)
            ->with('success', 'Revisi paper berhasil diunggah sebagai versi baru.');
    }

    public function download(Request $request, string $submission, string $paperFile): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $paperSubmission = $this->ownedSubmission($request->user(), $submission);
        $file = $paperSubmission->files()->whereKey($paperFile)->firstOrFail();

        if (! Storage::disk('private')->exists($file->file_path)) {
            abort(404, 'File paper tidak ditemukan.');
        }

        return Storage::disk('private')->download(
            $file->file_path,
            basename(str_replace('\\', '/', $file->original_filename)),
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ],
        );
    }

    private function submissionRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:500'],
            'abstract' => ['required', 'string', 'max:20000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'research_category' => ['required', 'string', 'max:100'],
            'language' => ['required', 'string', 'max:16'],
            'authors' => ['required', 'array', 'min:1', 'max:20'],
            'authors.*.author_name' => ['required', 'string', 'max:255'],
            'authors.*.affiliation' => ['required', 'string', 'max:255'],
            'authors.*.email' => ['nullable', 'email', 'max:255'],
            'authors.*.is_corresponding_author' => ['nullable', 'boolean'],
            'paper_file' => [
                'required',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'extensions:pdf',
                'max:'.config('paper_submission.max_file_size_kb'),
            ],
        ];
    }

    private function ownedSubmission(User $user, string $submission): PaperSubmission
    {
        return PaperSubmission::query()
            ->where('user_id', $user->id_anggota)
            ->whereKey($submission)
            ->firstOrFail();
    }

    private function generateSubmissionCode(): string
    {
        do {
            $code = 'PAPER-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (PaperSubmission::query()->where('submission_code', $code)->exists());

        return $code;
    }

    private function storePrivateFile(UploadedFile $uploadedFile, string $submissionCode): string
    {
        $path = $uploadedFile->storeAs(
            'paper-submissions/'.$submissionCode,
            Str::uuid().'.pdf',
            'private',
        );

        if (! is_string($path)) {
            throw new RuntimeException('File paper gagal disimpan di private storage.');
        }

        return $path;
    }

    private function removeStoredFile(string $path): void
    {
        if (! Storage::disk('private')->delete($path)) {
            Log::error('Gagal membersihkan file paper setelah transaksi database gagal.', [
                'path' => $path,
            ]);
        }
    }

    private function parseKeywords(string $keywords): ?array
    {
        $values = array_values(array_filter(
            array_map('trim', explode(',', $keywords)),
            static fn (string $keyword): bool => $keyword !== '',
        ));

        return $values === [] ? null : $values;
    }
}
