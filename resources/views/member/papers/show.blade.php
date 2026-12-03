@extends('layouts.member')

@section('page-title', 'Detail Paper Submission')

@section('content')
@php
    $statusLabel = match($paperSubmission->status) {
        \App\Enums\PaperSubmissionStatus::Submitted => 'Submitted',
        \App\Enums\PaperSubmissionStatus::UnderReview => 'Under Review',
        \App\Enums\PaperSubmissionStatus::RevisionRequested => 'Revision Requested',
        \App\Enums\PaperSubmissionStatus::Accepted => 'Accepted',
        \App\Enums\PaperSubmissionStatus::PublicationApproval => 'Publication Approval',
        \App\Enums\PaperSubmissionStatus::Published => 'Published',
        \App\Enums\PaperSubmissionStatus::Rejected => 'Rejected',
    };
    $statusClass = match($paperSubmission->status) {
        \App\Enums\PaperSubmissionStatus::Accepted,
        \App\Enums\PaperSubmissionStatus::Published => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200',
        \App\Enums\PaperSubmissionStatus::Rejected => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200',
        \App\Enums\PaperSubmissionStatus::RevisionRequested => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
        default => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-200',
    };
@endphp
<div class="mb-5">
    <a href="{{ route('member.papers.index') }}" class="text-sm font-semibold text-red-700 hover:text-red-900 dark:text-red-300">← Kembali ke submission saya</a>
</div>

@if(session('success'))
    <div class="mb-5 rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-800 dark:border-green-800 dark:bg-green-950/40 dark:text-green-200">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-5 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-200">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif

<section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $paperSubmission->submission_code }}</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $paperSubmission->title }}</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Diajukan {{ $paperSubmission->submitted_at?->format('d M Y H:i') ?? '-' }}</p>
        </div>
        <span class="w-fit rounded-full px-3 py-1 text-sm font-medium {{ $statusClass }}">{{ $statusLabel }}</span>
    </div>

    <dl class="mt-6 grid gap-4 border-t border-gray-200 pt-5 text-sm dark:border-gray-700 sm:grid-cols-2">
        <div><dt class="font-semibold text-gray-500 dark:text-gray-400">Kategori</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $paperSubmission->research_category }}</dd></div>
        <div><dt class="font-semibold text-gray-500 dark:text-gray-400">Bahasa</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ strtoupper($paperSubmission->language) }}</dd></div>
        <div class="sm:col-span-2"><dt class="font-semibold text-gray-500 dark:text-gray-400">Keywords</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $paperSubmission->keywords ? implode(', ', $paperSubmission->keywords) : '-' }}</dd></div>
        <div class="sm:col-span-2"><dt class="font-semibold text-gray-500 dark:text-gray-400">Abstract</dt><dd class="mt-1 whitespace-pre-line text-gray-900 dark:text-white">{{ $paperSubmission->abstract }}</dd></div>
    </dl>
</section>

@if($paperSubmission->status === \App\Enums\PaperSubmissionStatus::PublicationApproval)
    <section class="mt-5 rounded-xl border border-amber-300 bg-amber-50 p-5 shadow-sm dark:border-amber-800 dark:bg-amber-950/30 sm:p-7">
        <h2 class="text-lg font-bold text-amber-950 dark:text-amber-100">Persetujuan publikasi diperlukan</h2>
        <p class="mt-2 text-sm text-amber-900 dark:text-amber-200">Periksa informasi publikasi dan pilih setuju atau tolak. Paper tidak akan diterbitkan sebelum persetujuan Anda tercatat.</p>
        <a href="{{ route('member.papers.publication-consent.show', $paperSubmission) }}" class="mt-4 inline-flex rounded-lg bg-amber-700 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-800">Tinjau informasi publikasi</a>
    </section>
@endif

<section class="mt-5 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Penulis</h2>
    <ol class="mt-4 space-y-3">
        @foreach($paperSubmission->authors as $author)
            <li class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                <p class="font-semibold text-gray-900 dark:text-white">{{ $author->author_order }}. {{ $author->author_name }} @if($author->is_corresponding_author)<span class="ml-1 text-xs font-normal text-red-700 dark:text-red-300">Corresponding author</span>@endif</p>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $author->affiliation }}</p>
                @if($author->email)<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $author->email }}</p>@endif
            </li>
        @endforeach
    </ol>
</section>

<section class="mt-5 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Riwayat dokumen</h2>
    <div class="mt-4 space-y-3">
        @foreach($paperSubmission->files as $paperFile)
            <div class="flex flex-col gap-3 rounded-lg border border-gray-200 p-4 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Versi {{ $paperFile->version_number }} @if($paperFile->is_final)<span class="ml-1 text-xs font-normal text-green-700 dark:text-green-300">Terbaru</span>@endif</p>
                    <p class="mt-1 break-all text-sm text-gray-600 dark:text-gray-400">{{ $paperFile->original_filename }} · {{ number_format($paperFile->file_size / 1024, 0) }} KB · {{ $paperFile->created_at?->format('d M Y H:i') }}</p>
                    @if($paperFile->revision_notes)<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $paperFile->revision_notes }}</p>@endif
                </div>
                <a href="{{ route('member.papers.files.download', [$paperSubmission, $paperFile]) }}" class="inline-flex justify-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">Unduh PDF</a>
            </div>
        @endforeach
    </div>

    @if($paperSubmission->status === \App\Enums\PaperSubmissionStatus::RevisionRequested)
        <form action="{{ route('member.papers.revisions.store', $paperSubmission) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4 border-t border-gray-200 pt-5 dark:border-gray-700">
            @csrf
            <h3 class="font-semibold text-gray-900 dark:text-white">Unggah revisi</h3>
            <div>
                <label for="revision_file" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">File PDF baru *</label>
                <input id="revision_file" name="paper_file" type="file" accept=".pdf,application/pdf" required class="w-full rounded-lg border border-gray-300 p-2 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                @error('paper_file')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="revision_notes" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Catatan revisi (opsional)</label>
                <textarea id="revision_notes" name="revision_notes" rows="3" maxlength="5000" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ old('revision_notes') }}</textarea>
                @error('revision_notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-700">Kirim versi revisi</button>
        </form>
    @endif
</section>

<div class="mt-5 grid gap-5 lg:grid-cols-2">
    <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white">Riwayat status</h2>
        <ol class="mt-4 space-y-4">
            @forelse($paperSubmission->statusHistories as $history)
                <li class="border-l-2 border-red-300 pl-4 dark:border-red-700">
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $history->new_status->value }}</p>
                    <p class="mt-1 text-xs text-gray-500">{{ $history->created_at?->format('d M Y H:i') }} @if($history->changedBy) · {{ $history->changedBy->name }} @endif</p>
                    @if($history->notes)<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $history->notes }}</p>@endif
                </li>
            @empty
                <li class="text-sm text-gray-500">Belum ada riwayat status.</li>
            @endforelse
        </ol>
    </section>

    <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white">Review</h2>
        <div class="mt-4 space-y-4">
            @forelse($paperSubmission->reviews as $review)
                <article class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                    <h3 class="font-semibold text-gray-900 dark:text-white">Review putaran {{ $review->review_round }}</h3>
                    <p class="mt-1 text-xs text-gray-500">{{ $review->reviewed_at?->format('d M Y H:i') ?? 'Tanggal review belum tersedia' }}</p>
                    <dl class="mt-3 grid grid-cols-2 gap-2 text-sm sm:grid-cols-3">
                        <div><dt class="text-gray-500">Originality</dt><dd class="font-semibold text-gray-900 dark:text-white">{{ $review->originality_score }}/5</dd></div>
                        <div><dt class="text-gray-500">Relevance</dt><dd class="font-semibold text-gray-900 dark:text-white">{{ $review->relevance_score }}/5</dd></div>
                        <div><dt class="text-gray-500">Methodology</dt><dd class="font-semibold text-gray-900 dark:text-white">{{ $review->methodology_score }}/5</dd></div>
                        <div><dt class="text-gray-500">Writing quality</dt><dd class="font-semibold text-gray-900 dark:text-white">{{ $review->writing_quality_score }}/5</dd></div>
                        <div><dt class="text-gray-500">Results & conclusions</dt><dd class="font-semibold text-gray-900 dark:text-white">{{ $review->results_conclusions_score }}/5</dd></div>
                        @if($review->decision)<div><dt class="text-gray-500">Keputusan</dt><dd class="font-semibold text-gray-900 dark:text-white">{{ $review->decision }}</dd></div>@endif
                    </dl>
                    @if($review->general_comments)<div class="mt-3 border-t border-gray-200 pt-3 dark:border-gray-700"><p class="text-xs font-semibold uppercase text-gray-500">Komentar</p><p class="mt-1 whitespace-pre-line text-sm text-gray-800 dark:text-gray-200">{{ $review->general_comments }}</p></div>@endif
                </article>
            @empty
                <p class="text-sm text-gray-500">Belum ada review untuk submission ini.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
