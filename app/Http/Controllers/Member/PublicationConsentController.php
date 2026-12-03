<?php

namespace App\Http\Controllers\Member;

use App\Enums\PaperSubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\PaperSubmission;
use App\Models\PublicationConsent;
use App\Services\PublicationConsentSnapshot;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicationConsentController extends Controller
{
    public function show(Request $request, string $submission, PublicationConsentSnapshot $snapshotService): View
    {
        $paperSubmission = $this->ownedSubmission($request, $submission);

        if ($paperSubmission->status !== PaperSubmissionStatus::PublicationApproval) {
            abort(403, 'Persetujuan publikasi hanya tersedia saat status menunggu persetujuan.');
        }

        $paperSubmission->load([
            'authors' => fn ($query) => $query->orderBy('author_order'),
            'publication',
            'publicationConsents' => fn ($query) => $query->orderByDesc('id'),
        ]);

        if (! $paperSubmission->publication) {
            abort(409, 'Informasi publikasi belum disiapkan oleh admin.');
        }

        $publicationSnapshot = $snapshotService->make($paperSubmission);
        $metadataHash = $snapshotService->hash($publicationSnapshot);
        $latestConsent = $paperSubmission->publicationConsents->first();
        $currentConsent = $paperSubmission->publicationConsents
            ->firstWhere('metadata_hash', $metadataHash);

        return view('member.papers.publication-consent', [
            'paperSubmission' => $paperSubmission,
            'publicationSnapshot' => $publicationSnapshot,
            'latestConsent' => $latestConsent,
            'currentConsent' => $currentConsent,
        ]);
    }

    public function store(
        Request $request,
        string $submission,
        PublicationConsentSnapshot $snapshotService,
    ): RedirectResponse {
        $validated = $request->validate([
            'decision' => ['required', 'string', Rule::in(['approved', 'rejected'])],
        ]);
        $consentHash = null;
        $submissionId = null;

        try {
            DB::transaction(function () use ($request, $submission, $snapshotService, $validated, &$consentHash, &$submissionId): void {
                $paperSubmission = PaperSubmission::query()
                    ->whereKey($submission)
                    ->lockForUpdate()
                    ->firstOrFail();
                $submissionId = $paperSubmission->getKey();

                if ((int) $paperSubmission->user_id !== (int) $request->user()->id_anggota) {
                    abort(404);
                }

                if ($paperSubmission->status !== PaperSubmissionStatus::PublicationApproval) {
                    abort(409, 'Persetujuan publikasi tidak dapat diberikan pada status saat ini.');
                }

                $publication = $paperSubmission->publication()
                    ->lockForUpdate()
                    ->first();

                if (! $publication) {
                    abort(409, 'Informasi publikasi belum disiapkan oleh admin.');
                }

                $paperSubmission->setRelation('publication', $publication);
                $paperSubmission->load('authors');
                $publicationSnapshot = $snapshotService->make($paperSubmission);
                $consentHash = $snapshotService->hash($publicationSnapshot);

                if ($paperSubmission->publicationConsents()
                    ->where('metadata_hash', $consentHash)
                    ->exists()) {
                    abort(409, 'Keputusan untuk versi metadata ini sudah tercatat dan tidak dapat diubah.');
                }

                $paperSubmission->publicationConsents()->create([
                    'publication_id' => $publication->getKey(),
                    'owner_id' => $request->user()->id_anggota,
                    'decision' => $validated['decision'],
                    'metadata_hash' => $consentHash,
                    'metadata_snapshot' => $publicationSnapshot,
                    'responded_at' => now(),
                ]);

                $publication->update($validated['decision'] === 'approved'
                    ? [
                        'author_approval_at' => now(),
                        'author_approval_by' => $request->user()->id_anggota,
                    ]
                    : [
                        'author_approval_at' => null,
                        'author_approval_by' => null,
                    ]);
            });
        } catch (QueryException $exception) {
            if ($consentHash !== null && PublicationConsent::query()
                ->where('paper_submission_id', $submissionId)
                ->where('metadata_hash', $consentHash)
                ->exists()) {
                abort(409, 'Keputusan untuk versi metadata ini sudah tercatat dan tidak dapat diubah.');
            }

            throw $exception;
        }

        return redirect()
            ->route('member.papers.show', $submission)
            ->with('success', $validated['decision'] === 'approved'
                ? 'Persetujuan publikasi berhasil dicatat.'
                : 'Penolakan publikasi berhasil dicatat.');
    }

    private function ownedSubmission(Request $request, string $submission): PaperSubmission
    {
        return PaperSubmission::query()
            ->whereKey($submission)
            ->where('user_id', $request->user()->id_anggota)
            ->firstOrFail();
    }
}
