{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
@php
    $baseUrl = rtrim(config('app.public_url', config('app.url')), '/');
    $staticUrls = [
        ['path' => route('home', [], false), 'changefreq' => 'daily', 'priority' => '1.0'],
        ['path' => route('news', [], false), 'changefreq' => 'daily', 'priority' => '0.9'],
        ['path' => route('events.index', [], false), 'changefreq' => 'weekly', 'priority' => '0.8'],
        ['path' => route('forum.index', [], false), 'changefreq' => 'daily', 'priority' => '0.8'],
        ['path' => route('pengurus.inti', [], false), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['path' => route('pengurus.kawasan', [], false), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['path' => route('pengurus.klaster', [], false), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ];
@endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($staticUrls as $item)
        <url>
            <loc>{{ $baseUrl . $item['path'] }}</loc>
            <changefreq>{{ $item['changefreq'] }}</changefreq>
            <priority>{{ $item['priority'] }}</priority>
        </url>
    @endforeach

    @foreach($news as $item)
        <url>
            <loc>{{ $baseUrl . route('news.detail', $item->id_news, false) }}</loc>
            @if($item->date_news)
                <lastmod>{{ \Carbon\Carbon::parse($item->date_news)->toAtomString() }}</lastmod>
            @endif
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach

    @foreach($pages as $page)
        <url>
            <loc>{{ $baseUrl . route('page.show', $page->slug, false) }}</loc>
            @if($page->updated_at)
                <lastmod>{{ $page->updated_at->toAtomString() }}</lastmod>
            @endif
            <changefreq>monthly</changefreq>
            <priority>0.7</priority>
        </url>
    @endforeach

    @foreach($events as $event)
        <url>
            <loc>{{ $baseUrl . route('events.show', $event->slug, false) }}</loc>
            @if($event->updated_at)
                <lastmod>{{ $event->updated_at->toAtomString() }}</lastmod>
            @endif
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach

    @foreach($forumPosts as $post)
        <url>
            <loc>{{ $baseUrl . route('forum.show', $post, false) }}</loc>
            @if($post->updated_at)
                <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
            @endif
            <changefreq>weekly</changefreq>
            <priority>0.6</priority>
        </url>
    @endforeach
</urlset>
