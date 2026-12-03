@extends('layouts.frontend')

@php
    $seoBaseUrl = rtrim(config('app.public_url', config('app.url')), '/');
    $seoCanonicalUrl = $seoBaseUrl . request()->getPathInfo();
    $socialImgUrl = $seoBaseUrl . '/images/logoi4.png';
    $ogImageType = 'image/png';
    $ogImageWidth = 1200;
    $ogImageHeight = 630;

    if (!empty($news->image_news)) {
        if (preg_match('#^https?://#i', $news->image_news)) {
            $socialImgUrl = $news->image_news;
        } else {
            $socialImgUrl = $seoBaseUrl . route('news.image', $news->id_news, false);
        }

        $imagePath = parse_url($news->image_news, PHP_URL_PATH) ?: $news->image_news;
        $ogImageType = match (strtolower(pathinfo($imagePath, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/png',
        };
    }

    $articleDescription = \Illuminate\Support\Str::limit(
        strip_tags($news->plain_text_content ?: '') ?: 'Baca berita terbaru dari I4 Indonesia: ' . ($news->judul_news ?? 'Berita'),
        155
    );
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $news->judul_news ?? 'Berita I4 Indonesia',
        'url' => $seoCanonicalUrl,
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $seoCanonicalUrl,
        ],
        'image' => [$socialImgUrl],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Ikatan Ilmuwan Indonesia Internasional',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $seoBaseUrl . '/images/logoi4.png',
            ],
        ],
    ];

    if ($news->date_news) {
        $articleSchema['datePublished'] = \Carbon\Carbon::parse($news->date_news)->toAtomString();
    }
@endphp

@section('title', $news->judul_news ?? 'Berita')
@section('meta_description', $articleDescription)
@section('meta_keywords', ($news->judul_news ?? 'Berita I4 Indonesia') . ', berita I4 Indonesia, berita terbaru')
@section('canonical_url', $seoCanonicalUrl)
@section('og_url', $seoCanonicalUrl)
@section('og_type', 'article')
@section('og_image', $socialImgUrl)
@section('og_image_type', $ogImageType)
@section('og_image_width', (string) $ogImageWidth)
@section('og_image_height', (string) $ogImageHeight)
@section('og_image_alt', $news->judul_news ?? 'Berita I4 Indonesia')
@if(str_starts_with($socialImgUrl, 'https://'))
    @section('og_image_secure_url', $socialImgUrl)
@endif

@section('content')
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
<article class="mobile-safe-container py-10 sm:py-14 lg:py-16 max-w-4xl">
    <a href="{{ route('news') }}" class="inline-flex items-center text-red-700 hover:text-red-800 mb-6 font-semibold text-sm sm:text-base">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Berita
    </a>

    @if($news->image_url)
        <img src="{{ $news->image_url }}" alt="{{ $news->judul_news ?? 'Gambar berita' }}" class="w-full aspect-video object-cover rounded-xl mb-8">
    @else
        <div class="w-full aspect-video bg-gradient-to-br from-red-700 via-red-400 to-white rounded-xl mb-8"></div>
    @endif

    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4 leading-tight">{{ $news->judul_news ?? 'Tanpa Judul' }}</h1>

    <div class="flex flex-wrap items-center gap-3 text-gray-500 text-sm mb-8">
        <span class="inline-flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            @if($news->date_news)
                {{ \Carbon\Carbon::parse($news->date_news)->format('d M Y') }}
            @else
                N/A
            @endif
        </span>
    </div>

    <div class="prose prose-sm sm:prose lg:prose-lg max-w-none text-gray-700 leading-relaxed">
        {!! nl2br(e($news->plain_text_content ?: 'Tidak ada konten')) !!}
    </div>

    <div class="border-t border-gray-200 mt-12 pt-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Bagikan artikel ini:</h3>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="https://twitter.com/intent/tweet?url={{ urlencode($seoCanonicalUrl) }}&text={{ urlencode($news->judul_news ?? '') }}" target="_blank" rel="noopener noreferrer" class="bg-blue-400 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition text-center">Twitter</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($seoCanonicalUrl) }}" target="_blank" rel="noopener noreferrer" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-center">Facebook</a>
            <a href="https://wa.me/?text={{ urlencode(($news->judul_news ?? '') . ' ' . $seoCanonicalUrl) }}" target="_blank" rel="noopener noreferrer" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition text-center">WhatsApp</a>
        </div>
    </div>
</article>
@endsection
