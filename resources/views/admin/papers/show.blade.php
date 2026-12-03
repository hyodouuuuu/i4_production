@extends('layouts.admin')

@section('page-title', 'Review Paper Submission')

@section('content')
@php
    $statusLabels = [
        'submitted' => 'Submitted',
        'under_review' => 'Under Review',
        'revision_requested' => 'Revision Requested',
        'accepted' => 'Accepted',
        'publication_approval' => 'Publication Approval',
        'published' => 'Published',
        'rejected' => 'Rejected',
    ];
    $latestReviewRound = $maxReviewRound;
@endphp
<div class="mb-5">
    <a href="{{ route('admin.papers.index') }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900 dark:text-indigo-300">← Kembali ke Paper Management</a>
</div>

@if(session('success'))
    <div class="mb-5 rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-800 dark:border-green-800 dark:bg-green-950/40 dark:text-green-200">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-5 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-200">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif

<div class="grid gap-5 xl:grid-cols-3">
    <div class="space-y-5 xl:col-span-2">
        <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $submission->submission_code }}</p>
                    <h1 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $submission->title }}</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Pemilik: {{ $submission->user?->name ?? $submission->user?->username }} · Diajukan {{ $submission->submitted_at?->format('d M Y H:i') ?? '-' }}</p>
                </div>
                <span class="w-fit rounded-full bg-indigo-100 px-3 py-1 text-sm font-semibold text-indigo-900 dark:bg-indigo-900/50 dark:text-indigo-100">{{ $statusLabels[$submission->status->value] }}</span>
            </div>
            <dl class="mt-6 grid gap-4 border-t border-gray-200 pt-5 text-sm dark:border-gray-700 sm:grid-cols-2">
                <div><dt class="font-semibold text-gray-500">Kategori</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $submission->research_category ?: '-' }}</dd></div>
                <div><dt class="font-semibold text-gray-500">Bahasa</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ strtoupper($submission->language ?? '-') }}</dd></div>
                <div class="sm:col-span-2"><dt class="font-semibold text-gray-500">Keywords</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $submission->keywords ? implode(', ', $submission->keywords) : '-' }}</dd></div>
                <div class="sm:col-span-2"><dt class="font-semibold text-gray-500">Abstract</dt><dd class="mt-1 whitespace-pre-line text-gray-900 dark:text-white">{{ $submission->abstract }}</dd></div>
            </dl>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Penulis</h2>
            <ol class="mt-4 space-y-3">
                @foreach($submission->authors as $author)
                    <li class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $author->author_order }}. {{ $author->author_name }} @if($author->is_corresponding_author)<span class="ml-1 text-xs font-normal text-indigo-700 dark:text-indigo-300">Corresponding author</span>@endif</p>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $author->affiliation }}</p>
                        @if($author->email)<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $author->email }}</p>@endif
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Riwayat file</h2>
            <div class="mt-4 space-y-3">
                @forelse($submission->files as $paperFile)
                    <div class="flex flex-col gap-3 rounded-lg border border-gray-200 p-4 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">Versi {{ $paperFile->version_number }} @if($paperFile->is_final)<span class="ml-1 text-xs font-normal text-green-700 dark:text-green-300">Terbaru</span>@endif</p>
                            <p class="mt-1 break-all text-sm text-gray-600 dark:text-gray-400">{{ $paperFile->original_filename }} · {{ number_format($paperFile->file_size / 1024, 0) }} KB · {{ $paperFile->created_at?->format('d M Y H:i') }}</p>
                            @if($paperFile->uploader)<p class="mt-1 text-xs text-gray-500">Diunggah oleh {{ $paperFile->uploader->name ?? $paperFile->uploader->username }}</p>@endif
                            @if($paperFile->revision_notes)<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $paperFile->revision_notes }}</p>@endif
                        </div>
                        <a href="{{ route('admin.papers.files.download', [$submission, $paperFile]) }}" class="inline-flex justify-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">Unduh PDF privat</a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada file.</p>
                @endforelse
            </div>
        </section>

        @if($submission->status === \App\Enums\PaperSubmissionStatus::PublicationApproval && $submission->publication)
            <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Metadata publikasi</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Simpan metadata yang akan ditampilkan kepada pemilik untuk persetujuan. Perubahan setelah persetujuan akan meminta persetujuan ulang.</p>
                <form action="{{ route('admin.papers.publication-metadata.update', $submission) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Judul publikasi *</span>
                        <input name="publication_title" required maxlength="255" value="{{ old('publication_title', $submission->publication->publication_title ?? $submission->title) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">DOI (opsional)</span>
                        <input name="doi" maxlength="255" value="{{ old('doi', $submission->publication->doi) }}" placeholder="10.xxxx/..." class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Sitasi (opsional)</span>
                        <textarea name="citation" rows="3" maxlength="16000" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ old('citation', $submission->publication->citation) }}</textarea>
                    </label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Lisensi (opsional)</span>
                            <input name="license" maxlength="255" value="{{ old('license', $submission->publication->license) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Penerbit (opsional)</span>
                            <input name="publisher" maxlength="255" value="{{ old('publisher', $submission->publication->publisher) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Tanggal publikasi (opsional)</span>
                            <input type="date" name="publication_date" value="{{ old('publication_date', $submission->publication->publication_date?->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">URL publikasi (opsional)</span>
                            <input type="url" name="url" maxlength="2048" value="{{ old('url', $submission->publication->publication_metadata['url'] ?? '') }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Volume (opsional)</span>
                            <input name="volume" maxlength="255" value="{{ old('volume', $submission->publication->volume) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Edisi / issue (opsional)</span>
                            <input name="issue" maxlength="255" value="{{ old('issue', $submission->publication->issue) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Rentang halaman (opsional)</span>
                            <input name="page_range" maxlength="255" value="{{ old('page_range', $submission->publication->page_range) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Keywords, pisahkan dengan koma (opsional)</span>
                            <textarea name="keywords" rows="2" maxlength="1000" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ old('keywords', implode(', ', $submission->keywords ?? [])) }}</textarea>
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Kategori (opsional)</span>
                            <input name="research_category" maxlength="100" value="{{ old('research_category', $submission->research_category) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </label>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">Simpan metadata publikasi</button>
                </form>
            </section>
        @endif
    </div>

    <div class="space-y-5">
        <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Ubah status</h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Status hanya dapat berpindah mengikuti alur yang tersedia.</p>
            @if($allowedTransitions === [])
                <p class="mt-4 rounded-lg bg-gray-50 p-3 text-sm text-gray-600 dark:bg-gray-900 dark:text-gray-400">Status ini terminal; tidak ada transisi lanjutan.</p>
            @else
                <form action="{{ route('admin.papers.status.update', $submission) }}" method="POST" data-confirm="Yakin ingin mengubah status paper ini? Perubahan akan dicatat di riwayat submission." class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Status berikutnya</span>
                        <select name="new_status" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                            <option value="">Pilih status</option>
                            @foreach($allowedTransitions as $status)
                                @if($status !== \App\Enums\PaperSubmissionStatus::Published || $canPublish)
                                    <option value="{{ $status->value }}">{{ $statusLabels[$status->value] }}</option>
                                @endif
                            @endforeach
                        </select>
                    </label>
                    @if(\App\Enums\PaperSubmissionStatus::PublicationApproval === $submission->status && !$canPublish)
                        <p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-900 dark:bg-amber-950/40 dark:text-amber-200">Publikasi menunggu persetujuan pemilik. Status Published belum dapat dipilih.</p>
                    @endif
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Catatan keputusan / alasan penolakan</span>
                        <textarea name="notes" rows="3" maxlength="10000" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></textarea>
                    </label>
                    <button type="submit" class="w-full rounded-lg bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">Simpan status</button>
                </form>
            @endif
        </section>

        @if($latestConsent || $submission->status === \App\Enums\PaperSubmissionStatus::PublicationApproval)
            <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Persetujuan penulis</h2>
                @if($latestConsent)
                    <p class="mt-3 text-sm text-gray-700 dark:text-gray-300">
                        Keputusan:
                        <span class="font-semibold">{{ $latestConsent->decision === 'approved' ? 'Disetujui' : 'Ditolak' }}</span>
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ $latestConsent->owner?->name ?? $latestConsent->owner?->username ?? 'Pemilik submission' }}
                        · {{ $latestConsent->responded_at?->format('d M Y H:i') }}
                    </p>
                    <p class="mt-2 rounded-lg p-3 text-xs {{ $consentIsCurrent ? 'bg-green-50 text-green-900 dark:bg-green-950/40 dark:text-green-200' : 'bg-amber-50 text-amber-900 dark:bg-amber-950/40 dark:text-amber-200' }}">
                        {{ $consentIsCurrent ? 'Keputusan ini sesuai dengan metadata saat ini.' : 'Metadata berubah setelah keputusan ini; persetujuan tidak berlaku untuk versi saat ini.' }}
                    </p>
                @else
                    <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">Belum ada keputusan dari pemilik.</p>
                @endif
                @if($latestConsent?->metadata_snapshot)
                    <details class="mt-3">
                        <summary class="cursor-pointer text-sm font-semibold text-indigo-700 dark:text-indigo-300">Lihat versi informasi yang ditanggapi</summary>
                        <p class="mt-2 break-all text-xs text-gray-500">Hash: {{ $latestConsent->metadata_hash }}</p>
                        <pre class="mt-2 overflow-auto rounded bg-gray-50 p-3 text-xs text-gray-800 dark:bg-gray-900 dark:text-gray-200">{{ json_encode($latestConsent->metadata_snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                    </details>
                @endif
                @if($submission->publicationConsents->count() > 1)
                    <div class="mt-4 border-t border-gray-200 pt-3 dark:border-gray-700">
                        <h3 class="text-sm font-semibold text-gray-800 dark:text-gray-200">Riwayat keputusan</h3>
                        <ul class="mt-2 space-y-2 text-xs text-gray-600 dark:text-gray-400">
                            @foreach($submission->publicationConsents->slice(1) as $consent)
                                <li>{{ $consent->decision === 'approved' ? 'Disetujui' : 'Ditolak' }} · {{ $consent->responded_at?->format('d M Y H:i') }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        @endif

        <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Review paper</h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Nilai adalah evaluasi per aspek dan tidak menentukan status secara otomatis.</p>
            <form action="{{ route('admin.papers.reviews.store', $submission) }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Putaran review</span>
                    <select name="review_round" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        @for($round = 1; $round <= $latestReviewRound + 1; $round++)
                            <option value="{{ $round }}" @selected($round === $defaultReviewRound)>{{ $round }}</option>
                        @endfor
                    </select>
                </label>
                @foreach([
                    'originality_score' => 'Originality',
                    'relevance_score' => 'Relevance',
                    'methodology_score' => 'Methodology',
                    'writing_quality_score' => 'Writing Quality',
                    'results_conclusions_score' => 'Results and Conclusions',
                ] as $field => $label)
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">{{ $label }} (1–5)</span>
                        <select name="{{ $field }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                            <option value="">Pilih nilai</option>
                            @for($score = 1; $score <= 5; $score++)
                                <option value="{{ $score }}">{{ $score }}</option>
                            @endfor
                        </select>
                    </label>
                @endforeach
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Komentar untuk pengirim</span>
                    <textarea name="general_comments" rows="4" maxlength="10000" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></textarea>
                </label>
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Catatan internal admin (tidak ditampilkan ke pengirim)</span>
                    <textarea name="internal_notes" rows="3" maxlength="10000" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></textarea>
                </label>
                <button type="submit" class="w-full rounded-lg bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">Simpan review</button>
            </form>
        </section>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-2">
    <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white">Riwayat status</h2>
        <ol class="mt-4 space-y-4">
            @forelse($submission->statusHistories as $history)
                <li class="border-l-2 border-indigo-300 pl-4 dark:border-indigo-700">
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $history->old_status?->value ?? '—' }} → {{ $history->new_status->value }}</p>
                    <p class="mt-1 text-xs text-gray-500">{{ $history->created_at?->format('d M Y H:i') }} @if($history->changedBy) · {{ $history->changedBy->name ?? $history->changedBy->username }} @endif</p>
                    @if($history->notes)<p class="mt-1 whitespace-pre-line text-sm text-gray-600 dark:text-gray-400">{{ $history->notes }}</p>@endif
                </li>
            @empty
                <li class="text-sm text-gray-500">Belum ada riwayat status.</li>
            @endforelse
        </ol>
    </section>

    <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white">Review tersimpan</h2>
        <div class="mt-4 space-y-4">
            @forelse($submission->reviews as $review)
                <article class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="font-semibold text-gray-900 dark:text-white">Putaran {{ $review->review_round }}</h3>
                        <p class="text-xs text-gray-500">{{ $review->reviewer?->name ?? $review->reviewer?->username }} · {{ $review->reviewed_at?->format('d M Y H:i') }}</p>
                    </div>
                    <dl class="mt-3 grid grid-cols-2 gap-2 text-sm sm:grid-cols-3">
                        <div><dt class="text-gray-500">Originality</dt><dd class="font-semibold">{{ $review->originality_score }}/5</dd></div>
                        <div><dt class="text-gray-500">Relevance</dt><dd class="font-semibold">{{ $review->relevance_score }}/5</dd></div>
                        <div><dt class="text-gray-500">Methodology</dt><dd class="font-semibold">{{ $review->methodology_score }}/5</dd></div>
                        <div><dt class="text-gray-500">Writing quality</dt><dd class="font-semibold">{{ $review->writing_quality_score }}/5</dd></div>
                        <div><dt class="text-gray-500">Results & conclusions</dt><dd class="font-semibold">{{ $review->results_conclusions_score }}/5</dd></div>
                    </dl>
                    @if($review->general_comments)<p class="mt-3 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">{{ $review->general_comments }}</p>@endif
                    @if($review->internal_notes)<p class="mt-2 rounded bg-amber-50 p-2 text-xs text-amber-900 dark:bg-amber-950/40 dark:text-amber-200">Internal: {{ $review->internal_notes }}</p>@endif
                </article>
            @empty
                <p class="text-sm text-gray-500">Belum ada review.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
