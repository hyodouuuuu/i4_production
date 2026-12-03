@extends('layouts.frontend')

@section('title', $submission->publication?->publication_title ?: $submission->title)

@section('content')
@php
    $publication = $submission->publication;
    $publicationDate = $publication?->publication_date?->format('d M Y') ?: $submission->published_at?->format('d M Y');
@endphp
<section class="bg-slate-50 py-12">
    <article class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('digital-library.index') }}" class="text-sm font-semibold text-red-800 hover:underline">← Kembali ke Digital Library</a>
        <div class="mt-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $submission->submission_code }}</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">{{ $publication?->publication_title ?: $submission->title }}</h1>
            @if($submission->abstract)
                <section class="mt-7">
                    <h2 class="text-lg font-semibold text-slate-900">Abstrak</h2>
                    <p class="mt-2 whitespace-pre-line leading-7 text-slate-700">{{ $submission->abstract }}</p>
                </section>
            @endif

            <section class="mt-7">
                <h2 class="text-lg font-semibold text-slate-900">Penulis</h2>
                <ol class="mt-3 space-y-3">
                    @foreach($submission->authors as $author)
                        <li>
                            <p class="font-medium text-slate-900">{{ $author->author_name }}</p>
                            @if($author->affiliation)
                                <p class="text-sm text-slate-600">{{ $author->affiliation }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </section>

            <dl class="mt-7 grid gap-4 border-t border-slate-200 pt-6 sm:grid-cols-2">
                @if($submission->research_category)
                    <div><dt class="text-sm font-semibold text-slate-500">Kategori</dt><dd class="mt-1 text-slate-900">{{ $submission->research_category }}</dd></div>
                @endif
                @if($submission->keywords)
                    <div><dt class="text-sm font-semibold text-slate-500">Keywords</dt><dd class="mt-1 text-slate-900">{{ implode(', ', $submission->keywords) }}</dd></div>
                @endif
                @if($publicationDate)
                    <div><dt class="text-sm font-semibold text-slate-500">Tanggal publikasi</dt><dd class="mt-1 text-slate-900">{{ $publicationDate }}</dd></div>
                @endif
                @if($publication?->doi)
                    <div><dt class="text-sm font-semibold text-slate-500">DOI</dt><dd class="mt-1 break-all text-slate-900">{{ $publication->doi }}</dd></div>
                @endif
                @if($publication?->citation)
                    <div class="sm:col-span-2"><dt class="text-sm font-semibold text-slate-500">Sitasi</dt><dd class="mt-1 text-slate-900">{{ $publication->citation }}</dd></div>
                @endif
                @if($publication?->license)
                    <div><dt class="text-sm font-semibold text-slate-500">Lisensi</dt><dd class="mt-1 text-slate-900">{{ $publication->license }}</dd></div>
                @endif
                @if($publication?->publisher)
                    <div><dt class="text-sm font-semibold text-slate-500">Penerbit</dt><dd class="mt-1 text-slate-900">{{ $publication->publisher }}</dd></div>
                @endif
                @if($publication?->volume)
                    <div><dt class="text-sm font-semibold text-slate-500">Volume</dt><dd class="mt-1 text-slate-900">{{ $publication->volume }}</dd></div>
                @endif
                @if($publication?->issue)
                    <div><dt class="text-sm font-semibold text-slate-500">Issue</dt><dd class="mt-1 text-slate-900">{{ $publication->issue }}</dd></div>
                @endif
                @if($publication?->page_range)
                    <div><dt class="text-sm font-semibold text-slate-500">Halaman</dt><dd class="mt-1 text-slate-900">{{ $publication->page_range }}</dd></div>
                @endif
                @if($publication?->publication_metadata['url'] ?? null)
                    <div class="sm:col-span-2"><dt class="text-sm font-semibold text-slate-500">URL publikasi</dt><dd class="mt-1 break-all"><a href="{{ $publication->publication_metadata['url'] }}" target="_blank" rel="noopener noreferrer" class="text-red-800 underline">{{ $publication->publication_metadata['url'] }}</a></dd></div>
                @endif
            </dl>

            @auth
                <a href="{{ route('digital-library.download', $submission->submission_code) }}" class="mt-8 inline-flex rounded-lg bg-red-800 px-5 py-3 font-semibold text-white hover:bg-red-900">Unduh PDF</a>
            @else
                <p class="mt-8 rounded-lg bg-slate-50 p-4 text-sm text-slate-600">Login sebagai anggota untuk mengunduh PDF.</p>
            @endauth
        </div>
    </article>
</section>
@endsection
