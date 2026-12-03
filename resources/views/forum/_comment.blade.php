@php
    $depth = min($depth ?? 0, 2);
@endphp
<article class="forum-comment-item forum-comment-depth-{{ $depth }}" id="comment-{{ $comment->id }}">
    <div class="forum-comment-head">
        <div class="forum-avatar" style="width:36px;height:36px;flex-basis:36px;font-size:13px">{{ strtoupper(mb_substr($comment->user?->name ?? 'A', 0, 1)) }}</div>
        <div class="forum-comment-body">
            <div class="forum-author">{{ $comment->user?->name ?? 'Anggota I4Indonesia' }}</div>
            <div class="forum-meta"><time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time></div>
        </div>
        @include('forum._comment-menu', ['comment' => $comment])
    </div>
    <div class="forum-comment-text">{{ $comment->content }}</div>
    <div class="forum-comment-tools">
        <a class="forum-comment-tool" href="{{ route('forum.comments.reply', ['post' => $comment->post_id, 'comment' => $comment->id, 'page' => request()->query('page', 1)]) }}">Balas</a>
    </div>
    @auth
        <form class="forum-reply-form" id="reply-form-{{ $comment->id }}" data-reply-form method="POST" action="{{ route('forum.comments.store', $comment->post_id) }}" @if(old('parent_id') != $comment->id && request()->query('reply') != $comment->id) hidden @endif>
            @csrf
            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
            <div class="forum-reply-context">{{ 'Balas @' . ($comment->user?->name ?? 'Anggota') }}</div>
            <input type="text" name="content" maxlength="2000" value="{{ old('parent_id') == $comment->id ? old('content') : '' }}" placeholder="Tulis balasan..." required>
            @if(old('parent_id') == $comment->id)
                @error('content')<div class="forum-form-error">{{ $message }}</div>@enderror
            @endif
            <div class="forum-reply-form-actions">
                <button class="forum-comment-tool" type="button" data-cancel-reply>Batal</button>
                <button class="forum-comment-tool" type="submit">Kirim</button>
            </div>
        </form>
    @endauth

    @if($depth < 2 && ($comment->replies_count ?? 0) > 0)
        <button class="forum-comment-tool forum-reply-toggle" type="button" data-toggle-replies="replies-{{ $comment->id }}" data-reply-count="{{ $comment->replies_count }}" aria-expanded="false" aria-controls="replies-{{ $comment->id }}">↳ Lihat {{ $comment->replies_count }} balasan</button>
        <div class="forum-replies" id="replies-{{ $comment->id }}" hidden>
            @foreach($comment->replies as $reply)
                @include('forum._comment', ['comment' => $reply, 'depth' => $depth + 1])
            @endforeach
        </div>
    @endif
</article>