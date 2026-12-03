<article class="forum-post" id="post-{{ $post->id }}">
    <div class="forum-post-head">
        <div class="forum-avatar">
            @if($post->user?->member?->foto_profil)
                <img src="{{ asset('storage/foto_profil/' . $post->user->member->foto_profil) }}" alt="">
            @else
                {{ strtoupper(mb_substr($post->user?->name ?? 'A', 0, 1)) }}
            @endif
        </div>
        <div class="forum-post-author-block">
            <div class="forum-author">{{ $post->user?->name ?? 'Anggota I4Indonesia' }}</div>
            <div class="forum-meta">Anggota I4Indonesia · <time datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->diffForHumans() }}</time></div>
        </div>
        @include('forum._post-menu', ['post' => $post])
    </div>
    <div class="forum-content">{{ $post->content }}</div>
    @if($post->media_path)
        @if($post->media_type === 'image')
            <img class="forum-media" src="{{ route('forum.posts.media', $post) }}" alt="Media diskusi">
        @elseif($post->media_type === 'video')
            <video class="forum-media" controls preload="metadata">
                <source src="{{ route('forum.posts.media', $post) }}">
                Browser Anda tidak mendukung pemutaran video.
            </video>
        @endif
    @endif
    <div class="forum-counts">
        <span>{{ $post->likes_count }} suka</span>
        <a href="{{ route('forum.show', $post) }}#comments" style="color:inherit;text-decoration:none">{{ $post->comments_count }} komentar</a>
    </div>
    <div class="forum-actions">
        @auth
            @if($post->liked_by_user ?? false)
                <form method="POST" action="{{ route('forum.posts.unlike', $post) }}">
                    @csrf
                    @method('DELETE')
                    <button class="forum-action is-liked" type="submit" aria-label="Batalkan suka">♥ Suka</button>
                </form>
            @else
                <form method="POST" action="{{ route('forum.posts.like', $post) }}">
                    @csrf
                    <button class="forum-action" type="submit">♡ Suka</button>
                </form>
            @endif
        @else
            <a class="forum-action" href="{{ route('login') }}">♡ Suka</a>
        @endauth
        <a class="forum-action" href="{{ route('forum.show', $post) }}#comments">▤ Komentar</a>
        <button class="forum-action forum-share" type="button" data-share-url="{{ url(route('forum.show', $post, false)) }}" data-share-title="{{ Str::limit(trim(strip_tags($post->content)), 80, '...') }}">↗ Bagikan</button>
    </div>
    @if($post->comments->isNotEmpty())
        <div class="forum-comments-preview">
            @foreach($post->comments as $comment)
                <div class="forum-comment">
                    <div class="forum-comment-preview-head">
                        <strong>{{ $comment->user?->name ?? 'Anggota' }}</strong>
                        @include('forum._comment-menu', ['comment' => $comment])
                    </div>
                    {{ $comment->content }}
                </div>
                @if($comment->replies_count > 0)
                    <a class="forum-meta" href="{{ route('forum.show', $post) }}#comment-{{ $comment->id }}">↳ Lihat {{ $comment->replies_count }} balasan</a>
                @endif
            @endforeach
            @if($post->comments_count > $post->comments->count())
                <a class="forum-meta" href="{{ route('forum.show', $post) }}#comments">Lihat semua komentar</a>
            @endif
        </div>
    @endif
    @auth
        <form class="forum-comment-form" method="POST" action="{{ route('forum.comments.store', $post) }}">
            @csrf
            <input name="content" type="text" maxlength="2000" placeholder="Tulis komentar..." required>
            <button type="submit">Kirim</button>
        </form>
    @else
        <div class="forum-comments-preview"><a class="forum-meta" href="{{ route('login') }}">Masuk untuk ikut berdiskusi</a></div>
    @endauth
</article>