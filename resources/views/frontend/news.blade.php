@extends('layouts.frontend')

@section('title', 'Berita')

@push('styles')
<style>
    .news-page {
        max-width: 1180px;
        margin: 0 auto;
        padding: 40px 20px;
    }
    .news-page-heading {
        margin-bottom: 28px;
    }
    .news-page-heading h1 {
        margin: 0 0 10px;
        font-size: 32px;
        line-height: 1.2;
        font-weight: 800;
        color: #111827;
    }
    .news-page-heading p {
        margin: 0;
        color: #4b5563;
    }
    .news-list-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 24px;
    }
    .news-list-card {
        min-width: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }
    .news-list-image,
    .news-list-image-placeholder {
        display: block;
        width: 100%;
        aspect-ratio: 16 / 9;
        object-fit: cover;
    }
    .news-list-image-placeholder {
        background: linear-gradient(135deg, #b91c1c, #f87171, #fff);
    }
    .news-list-content {
        min-width: 0;
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 20px;
    }
    .news-list-title {
        margin: 0 0 10px;
        color: #111827;
        font-size: 18px;
        line-height: 1.35;
        font-weight: 700;
    }
    .news-list-excerpt {
        flex: 1;
        margin: 0 0 16px;
        color: #4b5563;
        font-size: 14px;
        line-height: 1.6;
    }
    .news-list-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: #6b7280;
        font-size: 12px;
    }
    .news-list-link {
        color: #b91c1c;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }
    .news-list-link:hover {
        color: #991b1b;
    }
    .news-empty {
        grid-column: 1 / -1;
        padding: 48px 16px;
        color: #6b7280;
        text-align: center;
    }
    @media (min-width: 768px) {
        .news-list-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .news-list-image,
        .news-list-image-placeholder {
            max-width: 360px;
            margin: 0 auto;
        }
        .news-list-content {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="news-page">
    <div class="news-page-heading">
        <h1>Berita & Informasi</h1>
        <p>Ikuti pembaruan terbaru, kegiatan, dan informasi dari I4 Indonesia.</p>
    </div>

    <div class="news-list-grid">
        @forelse($news as $item)
        <article class="news-list-card">
            @if($item->image_url)
                <img src="{{ $item->image_url }}" alt="{{ $item->judul_news ?? 'Gambar berita' }}" class="news-list-image" loading="lazy">
            @else
                <div class="news-list-image-placeholder"></div>
            @endif
            <div class="news-list-content">
                <h3 class="news-list-title">{{ $item->judul_news ?? 'Tanpa Judul' }}</h3>
                <p class="news-list-excerpt">
                    {{ $item->plain_text_content ? Str::limit($item->plain_text_content, 120) : 'Tidak ada konten' }}
                </p>
                <div class="news-list-meta">
                    <span>
                        @if($item->date_news)
                            {{ \Carbon\Carbon::parse($item->date_news)->format('d M Y') }}
                        @else
                            N/A
                        @endif
                    </span>
                    <a href="{{ route('news.detail', $item->id_news) }}" class="news-list-link">
                        Selengkapnya <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </article>
        @empty
        <div class="news-empty">
            <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
            <h3 class="text-xl font-semibold text-gray-600 mt-4">Belum ada berita</h3>
            <p class="text-gray-500 mt-2">Berita dan informasi akan segera hadir.</p>
        </div>
        @endforelse
    </div>

    @if($news->hasPages())
    <div class="mt-8 overflow-x-auto">
        {{ $news->links() }}
    </div>
    @endif
</div>
@endsection
