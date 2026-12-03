@extends('layouts.frontend')

@section('title', 'Digital Library')

@section('content')
<section class="bg-slate-50 py-12">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <header class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-wide text-red-800">I4Indonesia</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Digital Library</h1>
            <p class="mt-2 max-w-2xl text-slate-600">Jelajahi paper yang telah dipublikasikan.</p>
        </header>

        <form method="GET" action="{{ route('digital-library.index') }}" class="mb-8 grid gap-3 rounded-xl bg-white p-4 shadow-sm sm:grid-cols-[1fr_16rem_auto]">
            <label>
                <span class="sr-only">Cari judul, penulis, atau keywords</span>
                <input type="search" name="search" value="{{ $search }}" maxlength="200" placeholder="Cari judul, penulis, atau keywords" class="w-full rounded-lg border-slate-300">
            </label>
            <label>
                <span class="sr-only">Filter kategori</span>
                <select name="category" class="w-full rounded-lg border-slate-300">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $availableCategory)
                        <option value="{{ $availableCategory }}" @selected($category === $availableCategory)>{{ $availableCategory }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="rounded-lg bg-red-800 px-5 py-2 font-semibold text-white hover:bg-red-900">Cari</button>
        </form>

        <p class="mb-4 text-sm text-slate-600">{{ $submissions->total() }} paper ditemukan</p>
        <div class="grid gap-5 md:grid-cols-2">
            @forelse($submissions as $submission)
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $submission->research_category ?: 'Paper' }}</p>
                    <h2 class="mt-2 text-xl font-bold text-slate-900">
                        <a href="{{ route('digital-library.show', $submission->submission_code) }}" class="hover:text-red-800">{{ $submission->publication?->publication_title ?: $submission->title }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-slate-600">{{ $submission->authors->pluck('author_name')->join(', ') }}</p>
                    <p class="mt-3 line-clamp-4 whitespace-pre-line text-sm text-slate-700">{{ $submission->abstract }}</p>
                    @if($submission->keywords)
                        <p class="mt-3 text-xs text-slate-500">Keywords: {{ implode(', ', $submission->keywords) }}</p>
                    @endif
                    <a href="{{ route('digital-library.show', $submission->submission_code) }}" class="mt-4 inline-flex text-sm font-semibold text-red-800 hover:underline">Detail publikasi →</a>
                </article>
            @empty
                <p class="rounded-xl bg-white p-6 text-slate-600 md:col-span-2">Belum ada paper yang sesuai.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $submissions->links() }}</div>
    </div>
</section>
@endsection
