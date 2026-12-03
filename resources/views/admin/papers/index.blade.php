@extends('layouts.admin')

@section('page-title', 'Paper Management')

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
@endphp
<div class="space-y-6">
    <section>
        <div class="mb-5">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Paper Management</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Kelola submission, penilaian, dan transisi status paper.</p>
        </div>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-7">
            @foreach($statuses as $status)
                <div class="rounded-xl bg-white p-4 shadow-sm dark:bg-gray-800">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $statusLabels[$status->value] }}</p>
                    <p class="mt-2 text-2xl font-bold text-indigo-900 dark:text-white">{{ $counts[$status->value] ?? 0 }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
        <div class="mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Submission terbaru</h2>
        </div>
        @if($latestSubmissions->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada paper submission.</p>
        @else
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($latestSubmissions as $latest)
                    <a href="{{ route('admin.papers.show', $latest) }}" class="flex flex-col gap-1 py-3 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                        <span class="font-medium text-gray-900 hover:text-indigo-700 dark:text-white dark:hover:text-indigo-300">{{ $latest->title }}</span>
                        <span class="text-xs text-gray-500">{{ $latest->submission_code }} · {{ $statusLabels[$latest->status->value] ?? $latest->status->value }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
        <h2 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">Cari dan filter submission</h2>
        <form method="GET" action="{{ route('admin.papers.index') }}" class="grid gap-3 md:grid-cols-4">
            <label class="md:col-span-2">
                <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Judul, kode, atau nama penulis</span>
                <input type="search" name="search" value="{{ request('search') }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white" placeholder="Cari submission..." />
            </label>
            <label>
                <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Status</span>
                <select name="status" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    <option value="">Semua status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $statusLabels[$status->value] }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-400">Kategori</span>
                <select name="category" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex gap-2 md:col-span-4">
                <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">Terapkan</button>
                <a href="{{ route('admin.papers.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">Reset</a>
            </div>
        </form>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full min-w-[760px] divide-y divide-gray-200 text-sm dark:divide-gray-700">
                <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500 dark:bg-gray-700 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">Submission</th>
                        <th class="px-4 py-3">Penulis</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Diajukan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($submissions as $submission)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="block text-xs text-gray-500">{{ $submission->submission_code }}</span>
                                <span class="mt-1 block font-semibold text-gray-900 dark:text-white">{{ $submission->title }}</span>
                            </td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $submission->authors->pluck('author_name')->join(', ') ?: '-' }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $submission->research_category ?: '-' }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $submission->submitted_at?->format('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-200">{{ $statusLabels[$submission->status->value] }}</span></td>
                            <td class="px-4 py-3"><a href="{{ route('admin.papers.show', $submission) }}" class="font-semibold text-indigo-700 hover:text-indigo-900 dark:text-indigo-300">Review</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada submission yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $submissions->links() }}</div>
    </section>
</div>
@endsection
