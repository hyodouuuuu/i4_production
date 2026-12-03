<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaperSubmissionStatus;
use App\Http\Controllers\Controller;
use App\Mail\PaperSubmissionStatusMail;
use App\Models\PaperReview;
use App\Models\PaperSubmission;
use App\Models\Publication;
use App\Services\PublicationConsentSnapshot;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PaperSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $statusValues = array_map(
            static fn (PaperSubmissionStatus $status): string => $status->value,
            PaperSubmissionStatus::cases(),
        );

        $submissionsQuery = PaperSubmission::query()
            ->with(['authors' => fn ($query) => $query->orderBy('author_order'), 'files' => fn ($query) => $query->orderByDesc('version_number')])
            ->when($request->filled('status') && in_array($request->string('status')->toString(), $statusValues, true), function (Builder $query) use ($request): void {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('category'), function (Builder $query) use ($request): void {
                $query->where('research_category', $request->string('category')->toString());
            })
            ->when($request->filled('search'), function (Builder $query) use ($request): void {
                $search = '%'.$request->string('search')->toString().'%';
                $query->where(function (Builder $nested) use ($search): void {
                    $nested->where('title', 'like', $search)
                        ->orWhere('submission_code', 'like', $search)
                        ->orWhereHas('authors', fn (Builder $authors) => $authors->where('author_name', 'like', $search));
                });
            });

        $counts = PaperSubmission::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $categories = PaperSubmission::query()
            ->whereNotNull('research_category')
            ->where('research_category', '!=', '')
            ->distinct()
            ->orderBy('research_category')
            ->pluck('research_category');

        return view('admin.papers.index', [
            'submissions' => $submissionsQuery->latest()->paginate(15)->withQueryString(),
            'counts' => $counts,
            'statuses' => PaperSubmissionStatus::cases(),
            'categories' => $categories,
            'latestSubmissions' => PaperSubmission::query()
                ->with('authors')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function show(PaperSubmission $submission, PublicationConsentSnapshot $consentSnapshot): View
    {
        $submission->load([
            'user',
            'authors' => fn ($query) => $query->orderBy('author_order'),
            'files' => fn ($query) => $query->orderByDesc('version_number'),
            'reviews' => fn ($query) => $query->with('reviewer')->orderByDesc('review_round')->orderByDesc('reviewed_at'),
            'statusHistories' => fn ($query) => $query->with('changedBy')->latest(),
            'publication',
            'publicationConsents' => fn ($query) => $query->with('owner')->orderByDesc('id'),
        ]);

        $maxReviewRound = (int) $submission->reviews()->max('review_round');
        $defaultReviewRound = max(1, $maxReviewRound);
        $latestReviewAt = $submission->reviews()
            ->where('review_round', $maxReviewRound)
            ->max('reviewed_at');
        $lastUnderReviewAt = $submission->statusHistories()
            ->where('new_status', PaperSubmissionStatus::UnderReview)
            ->max('created_at');

        if ($maxReviewRound > 0
            && $submission->status === PaperSubmissionStatus::UnderReview
            && $lastUnderReviewAt
            && (! $latestReviewAt || $lastUnderReviewAt > $latestReviewAt)) {
            $defaultReviewRound = $maxReviewRound + 1;
        }

        $latestConsent = $submission->publicationConsents->first();
        $currentMetadataHash = $consentSnapshot->hash($consentSnapshot->make($submission));
        $consentIsCurrent = $latestConsent
            && hash_equals($latestConsent->metadata_hash, $currentMetadataHash)
            && (int) $latestConsent->owner_id === (int) $submission->user_id;

        return view('admin.papers.show', [
            'submission' => $submission,
            'statuses' => PaperSubmissionStatus::cases(),
            'maxReviewRound' => $maxReviewRound,
            'defaultReviewRound' => $defaultReviewRound,
            'allowedTransitions' => $this->allowedTransitions($submission->status),
            'latestConsent' => $latestConsent,
            'consentIsCurrent' => $consentIsCurrent,
            'canPublish' => $consentIsCurrent && $latestConsent->decision === 'approved',
            'currentMetadataHash' => $currentMetadataHash,
        ]);
    }

    public function storeReview(Request $request, PaperSubmission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'review_round' => ['required', 'integer', 'min:1'],
            'originality_score' => ['required', 'integer', 'between:1,5'],
            'relevance_score' => ['required', 'integer', 'between:1,5'],
            'methodology_score' => ['required', 'integer', 'between:1,5'],
            'writing_quality_score' => ['required', 'integer', 'between:1,5'],
            'results_conclusions_score' => ['required', 'integer', 'between:1,5'],
            'general_comments' => ['nullable', 'string', 'max:10000'],
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $review = DB::transaction(function () use ($request, $submission, $validated): PaperReview {
            $lockedSubmission = PaperSubmission::query()
                ->whereKey($submission->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $latestRound = (int) $lockedSubmission->reviews()->max('review_round');

            if ($validated['review_round'] > $latestRound + 1) {
                abort(422, 'Putaran review harus mengikuti putaran yang sedang berjalan.');
            }

            $review = PaperReview::query()
                ->where('paper_submission_id', $lockedSubmission->getKey())
                ->where('reviewer_id', $request->user()->id_anggota)
                ->where('review_round', $validated['review_round'])
                ->first();

            $attributes = [
                'originality_score' => $validated['originality_score'],
                'relevance_score' => $validated['relevance_score'],
                'methodology_score' => $validated['methodology_score'],
                'writing_quality_score' => $validated['writing_quality_score'],
                'results_conclusions_score' => $validated['results_conclusions_score'],
                'general_comments' => $validated['general_comments'] ?? null,
                'internal_notes' => $validated['internal_notes'] ?? null,
                'reviewed_at' => now(),
            ];

            if ($review) {
                $review->update($attributes);

                return $review;
            }

            return $lockedSubmission->reviews()->create($attributes + [
                'reviewer_id' => $request->user()->id_anggota,
                'review_round' => $validated['review_round'],
            ]);
        });

        return redirect()
            ->route('admin.papers.show', $submission)
            ->with('success', 'Review putaran '.$review->review_round.' berhasil disimpan.');
    }

    public function updatePublicationMetadata(Request $request, PaperSubmission $submission): RedirectResponse
    {
        $publicationId = $submission->publication()->value('id');

        $validated = $request->validate([
            'publication_title' => ['required', 'string', 'max:255'],
            'doi' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^10\.\d{4,9}\/\S+$/',
                Rule::unique('publications', 'doi')->ignore($publicationId),
            ],
            'citation' => ['nullable', 'string', 'max:16000'],
            'license' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_date' => ['nullable', 'date_format:Y-m-d'],
            'volume' => ['nullable', 'string', 'max:255'],
            'issue' => ['nullable', 'string', 'max:255'],
            'page_range' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'url', 'max:2048'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'research_category' => ['nullable', 'string', 'max:100'],
        ]);

        $keywords = array_values(array_unique(array_filter(
            array_map('trim', explode(',', $validated['keywords'] ?? '')),
            static fn (string $keyword): bool => $keyword !== '',
        )));

        if (count($keywords) > 50 || collect($keywords)->contains(static fn (string $keyword): bool => mb_strlen($keyword) > 100)) {
            throw ValidationException::withMessages([
                'keywords' => 'Keywords dibatasi maksimal 50 kata kunci, masing-masing paling panjang 100 karakter.',
            ]);
        }

        DB::transaction(function () use ($request, $submission, $validated, $keywords): void {
            $lockedSubmission = PaperSubmission::query()
                ->whereKey($submission->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSubmission->status !== PaperSubmissionStatus::PublicationApproval) {
                abort(409, 'Metadata publikasi hanya dapat dikelola saat menunggu persetujuan pemilik.');
            }

            $publication = $lockedSubmission->publication()
                ->lockForUpdate()
                ->firstOrFail();

            $publicationMetadata = $publication->publication_metadata ?? [];
            $url = $validated['url'] ?? null;
            if (($publicationMetadata['url'] ?? null) !== $url) {
                if ($url === null) {
                    unset($publicationMetadata['url']);
                } else {
                    $publicationMetadata['url'] = $url;
                }
            }

            $publication->fill([
                'publication_title' => $validated['publication_title'],
                'doi' => $validated['doi'] ?? null,
                'citation' => $validated['citation'] ?? null,
                'license' => $validated['license'] ?? null,
                'publisher' => $validated['publisher'] ?? null,
                'publication_date' => $validated['publication_date'] ?? null,
                'volume' => $validated['volume'] ?? null,
                'issue' => $validated['issue'] ?? null,
                'page_range' => $validated['page_range'] ?? null,
                'publication_metadata' => $publicationMetadata === [] ? null : $publicationMetadata,
            ]);
            $changedFields = array_keys($publication->getDirty());
            if ($changedFields !== []) {
                $publication->save();
            }

            $lockedSubmission->fill([
                'keywords' => $keywords === [] ? null : $keywords,
                'research_category' => $validated['research_category'] ?? null,
            ]);
            $changedSubmissionFields = array_keys($lockedSubmission->getDirty());
            if ($changedSubmissionFields !== []) {
                $lockedSubmission->save();
            }

            $changedFields = array_values(array_unique([
                ...$changedFields,
                ...$changedSubmissionFields,
            ]));

            if ($changedFields !== []) {
                $lockedSubmission->statusHistories()->create([
                    'old_status' => $lockedSubmission->status,
                    'new_status' => $lockedSubmission->status,
                    'changed_by' => $request->user()->id_anggota,
                    'notes' => 'Metadata publikasi diperbarui: '.implode(', ', $changedFields).'.',
                ]);
            }
        });

        return redirect()
            ->route('admin.papers.show', $submission)
            ->with('success', 'Metadata publikasi berhasil disimpan. Perubahan metadata memerlukan persetujuan pemilik yang baru.');
    }

    public function updateStatus(
        Request $request,
        PaperSubmission $submission,
        PublicationConsentSnapshot $consentSnapshot,
    ): RedirectResponse {
        $statusValues = array_map(
            static fn (PaperSubmissionStatus $status): string => $status->value,
            PaperSubmissionStatus::cases(),
        );

        $validated = $request->validate([
            'new_status' => ['required', 'string', Rule::in($statusValues)],
            'notes' => ['nullable', 'required_if:new_status,rejected', 'string', 'max:10000'],
        ]);

        $newStatus = PaperSubmissionStatus::from($validated['new_status']);

        DB::transaction(function () use ($request, $submission, $newStatus, $validated, $consentSnapshot): void {
            $lockedSubmission = PaperSubmission::query()
                ->whereKey($submission->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $oldStatus = $lockedSubmission->status;

            if (! in_array($newStatus, $this->allowedTransitions($oldStatus), true)) {
                abort(422, 'Transisi status tersebut tidak diizinkan dari status saat ini.');
            }

            if ($newStatus === PaperSubmissionStatus::Rejected && trim($validated['notes'] ?? '') === '') {
                abort(422, 'Alasan penolakan wajib diisi.');
            }

            if ($newStatus === PaperSubmissionStatus::PublicationApproval) {
                $lockedSubmission->publication()->firstOrCreate([], [
                    'publication_title' => $lockedSubmission->title,
                ]);
            }

            if ($newStatus === PaperSubmissionStatus::Published) {
                $lockedSubmission->load(['authors', 'publication']);
                $publication = $lockedSubmission->publication;
                $latestConsent = $lockedSubmission->publicationConsents()
                    ->orderByDesc('id')
                    ->first();
                $currentHash = $consentSnapshot->hash($consentSnapshot->make($lockedSubmission));

                if (! $publication
                    || ! $latestConsent
                    || $latestConsent->decision !== 'approved'
                    || (int) $latestConsent->owner_id !== (int) $lockedSubmission->user_id
                    || ! hash_equals($latestConsent->metadata_hash, $currentHash)) {
                    abort(422, 'Paper hanya dapat dipublikasikan setelah pemilik menyetujui metadata publikasi yang masih berlaku.');
                }

                $publication->update(['published_at' => now()]);
            }

            $timestamps = match ($newStatus) {
                PaperSubmissionStatus::Accepted => ['accepted_at' => now()],
                PaperSubmissionStatus::Rejected => ['rejected_at' => now()],
                PaperSubmissionStatus::Published => ['published_at' => now()],
                default => [],
            };

            $lockedSubmission->update(['status' => $newStatus, ...$timestamps]);

            $lockedSubmission->statusHistories()->create([
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'changed_by' => $request->user()->id_anggota,
                'notes' => $validated['notes'] ?? null,
            ]);

            if (in_array($newStatus, [
                PaperSubmissionStatus::RevisionRequested,
                PaperSubmissionStatus::Accepted,
                PaperSubmissionStatus::Rejected,
                PaperSubmissionStatus::Published,
            ], true)) {
                $submissionId = $lockedSubmission->getKey();
                $notificationNotes = $validated['notes'] ?? null;

                DB::afterCommit(function () use ($submissionId, $newStatus, $notificationNotes): void {
                    $this->sendStatusNotification($submissionId, $newStatus, $notificationNotes);
                });
            }
        });

        return redirect()
            ->route('admin.papers.show', $submission)
            ->with('success', 'Status paper berhasil diperbarui.');
    }

    private function sendStatusNotification(int|string $submissionId, PaperSubmissionStatus $status, ?string $notes): void
    {
        try {
            $submission = PaperSubmission::query()->with('user')->findOrFail($submissionId);
            $owner = $submission->user;

            if (! $owner || ! is_string($owner->email) || trim($owner->email) === '') {
                Log::warning('Notifikasi status paper tidak dikirim karena email pemilik tidak tersedia.', [
                    'submission_id' => $submissionId,
                    'status' => $status->value,
                ]);

                return;
            }

            [$statusLabel, $nextStep] = match ($status) {
                PaperSubmissionStatus::RevisionRequested => [
                    'Revision Requested',
                    'Unggah PDF revisi melalui detail submission Anda.',
                ],
                PaperSubmissionStatus::Accepted => [
                    'Accepted',
                    'Admin akan menyiapkan metadata publikasi untuk Anda tinjau.',
                ],
                PaperSubmissionStatus::Rejected => [
                    'Rejected',
                    'Hubungi admin jika Anda memerlukan penjelasan lebih lanjut.',
                ],
                PaperSubmissionStatus::Published => [
                    'Published',
                    'Paper Anda sudah tersedia di Digital Library.',
                ],
                default => throw new \LogicException('Status ini tidak memiliki notifikasi email.'),
            };

            Mail::to($owner->email)->send(new PaperSubmissionStatusMail(
                paperTitle: $submission->title,
                submissionCode: $submission->submission_code,
                status: $statusLabel,
                nextStep: $nextStep,
                comments: in_array($status, [
                    PaperSubmissionStatus::RevisionRequested,
                    PaperSubmissionStatus::Rejected,
                ], true) ? $notes : null,
                digitalLibraryUrl: $status === PaperSubmissionStatus::Published
                    ? route('digital-library.show', $submission->submission_code)
                    : null,
            ));
        } catch (Throwable $exception) {
            Log::error('Gagal mengirim notifikasi status paper.', [
                'submission_id' => $submissionId,
                'status' => $status->value,
                'exception' => $exception::class,
            ]);
        }
    }

    public function download(PaperSubmission $submission, string $paperFile): StreamedResponse
    {
        $file = $submission->files()->whereKey($paperFile)->firstOrFail();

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

    /**
     * @return list<PaperSubmissionStatus>
     */
    private function allowedTransitions(PaperSubmissionStatus $status): array
    {
        return match ($status) {
            PaperSubmissionStatus::Submitted => [
                PaperSubmissionStatus::UnderReview,
                PaperSubmissionStatus::RevisionRequested,
                PaperSubmissionStatus::Rejected,
            ],
            PaperSubmissionStatus::UnderReview => [
                PaperSubmissionStatus::RevisionRequested,
                PaperSubmissionStatus::Accepted,
                PaperSubmissionStatus::Rejected,
            ],
            PaperSubmissionStatus::RevisionRequested => [
                PaperSubmissionStatus::UnderReview,
                PaperSubmissionStatus::Rejected,
            ],
            PaperSubmissionStatus::Accepted => [
                PaperSubmissionStatus::PublicationApproval,
            ],
            PaperSubmissionStatus::PublicationApproval => [
                PaperSubmissionStatus::Published,
                PaperSubmissionStatus::Rejected,
            ],
            PaperSubmissionStatus::Published,
            PaperSubmissionStatus::Rejected => [],
        };
    }
}
