@extends('layouts.member')

@section('page-title', 'Paper Submission Saya')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Paper Submission Saya</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Pantau status paper dan versi dokumen yang telah diajukan.</p>
    </div>
    <a href="{{ route('member.papers.create') }}" class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-700">
        Buat Submission
    </a>
</div>

@if($submissions->isEmpty())
    <div class="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Belum ada paper</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Submission paper yang Anda buat akan muncul di halaman ini.</p>
        <a href="{{ route('member.papers.create') }}" class="mt-5 inline-flex rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-700">Mulai Submission</a>
    </div>
@else
    <div class="space-y-4">
        @foreach($submissions as $submission)
            @php
                $latestFile = $submission->files->first();
                $statusLabel = match($submission->status) {
                    \App\Enums\PaperSubmissionStatus::Submitted => 'Submitted',
                    \App\Enums\PaperSubmissionStatus::UnderReview => 'Under Review',
                    \App\Enums\PaperSubmissionStatus::RevisionRequested => 'Revision Requested',
                    \App\Enums\PaperSubmissionStatus::Accepted => 'Accepted',
                    \App\Enums\PaperSubmissionStatus::PublicationApproval => 'Publication Approval',
                    \App\Enums\PaperSubmissionStatus::Published => 'Published',
                    \App\Enums\PaperSubmissionStatus::Rejected => 'Rejected',
                };
                $statusClass = match($submission->status) {
                    \App\Enums\PaperSubmissionStatus::Accepted,
                    \App\Enums\PaperSubmissionStatus::Published => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200',
                    \App\Enums\PaperSubmissionStatus::Rejected => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200',
                    \App\Enums\PaperSubmissionStatus::RevisionRequested => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
                    default => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-200',
                };
            @endphp
            <article class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $submission->submission_code }}</p>
                        <h2 class="mt-1 break-words text-lg font-semibold text-gray-900 dark:text-white">{{ $submission->title }}</h2>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Diajukan {{ $submission->submitted_at?->format('d M Y H:i') ?? '-' }}
                            <span class="mx-1">·</span>
                            Versi terbaru {{ $latestFile?->version_number ? 'v'.$latestFile->version_number : '-' }}
                        </p>
                    </div>
                    <span class="w-fit rounded-full px-3 py-1 text-sm font-medium {{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
                <a href="{{ route('member.papers.show', $submission) }}" class="mt-4 inline-flex font-semibold text-red-700 hover:text-red-900 dark:text-red-300">
                    Lihat detail <span aria-hidden="true" class="ml-1">→</span>
                </a>
            </article>
        @endforeach
    </div>
    <div class="mt-6">{{ $submissions->links() }}</div>
@endif
@endsection
