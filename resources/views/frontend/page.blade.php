@extends('layouts.frontend')

@section('title', $page->title)

@section('content')
<article class="mobile-safe-container py-10 sm:py-14 lg:py-16 max-w-4xl">
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-6 leading-tight">{{ $page->title }}</h1>

    <div class="prose prose-sm sm:prose lg:prose-lg max-w-none text-gray-700 leading-relaxed">
        {!! $page->content !!}
    </div>
</article>
@endsection
