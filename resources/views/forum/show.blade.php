@extends('layouts.frontend')

@section('title', $postTitle . ' - Forum I4Indonesia')
@section('meta_description', $postDescription)
@section('og_type', 'article')
@section('og_author', $post->user?->name ?? 'Anggota I4Indonesia')
@php
    $socialImgUrl = asset('images/logoi4.png');
    $ogImageType = 'image/png';
    $ogImageWidth = 1200;
    $ogImageHeight = 630;

    if ($post->media_type === 'image' && !empty($post->media_path)) {
        $socialImgUrl = route('forum.posts.media', $post);

        $ext = strtolower(pathinfo($post->media_path, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg'], true)) {
            $ogImageType = 'image/jpeg';
        } elseif ($ext === 'png') {
            $ogImageType = 'image/png';
        } elseif ($ext === 'webp') {
            $ogImageType = 'image/webp';
        }
    }
@endphp
@section('og_image', $socialImgUrl)
@section('og_image_type', $ogImageType)
@section('og_image_width', (string) $ogImageWidth)
@section('og_image_height', (string) $ogImageHeight)

@section('content')
@include('forum._styles')
<section class="forum-page">
    <div class="forum-shell">
        <header class="forum-heading">
            <div class="forum-kicker">Komunitas I4Indonesia</div>
            <h1>Diskusi</h1>
            <p><a href="{{ route('forum.index') }}" style="color:#ad2029">Kembali ke Forum</a></p>
        </header>

        @if(session('success'))
            <div class="forum-login-callout" role="status"><strong>{{ session('success') }}</strong></div>
        @endif

        @include('forum._post-card', ['post' => $post])

        <section id="comments" aria-label="Komentar">
            <h2 style="color:#172a28;font-size:20px;margin:28px 0 14px">Komentar ({{ $post->comments_count }})</h2>
            @auth
                <form class="forum-comment-form" style="padding:0 0 18px" method="POST" action="{{ route('forum.comments.store', $post) }}">
                    @csrf
                    <input name="content" type="text" maxlength="2000" placeholder="Tulis komentar..." required>
                    <button type="submit">Kirim</button>
                </form>
                @error('content')<div class="forum-form-error">{{ $message }}</div>@enderror
            @else
                <div class="forum-login-callout"><div><strong>Bergabung dalam percakapan</strong><p>Masuk untuk menambahkan komentar.</p></div><a class="forum-button" href="{{ route('login') }}">Masuk</a></div>
            @endauth

            @forelse($comments as $comment)
                @include('forum._comment', ['comment' => $comment, 'depth' => 0])
            @empty
                <div class="forum-empty">Belum ada komentar.</div>
            @endforelse
            <div class="forum-pagination">{{ $comments->fragment('comments')->links() }}</div>
        </section>
    </div>
</section>
@endsection

@push('scripts')
@include('forum._menu-scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.forum-share').forEach(button => button.addEventListener('click', async () => {
        const url = button.dataset.shareUrl;
        try {
            if (navigator.share) await navigator.share({ title: button.dataset.shareTitle, url });
            else {
                await navigator.clipboard.writeText(url);
                button.textContent = 'Tautan disalin';
                setTimeout(() => button.textContent = '↗ Bagikan', 1800);
            }
        } catch (error) {
            if (error.name !== 'AbortError') window.prompt('Salin tautan diskusi:', url);
        }
    }));

    document.querySelectorAll('[data-cancel-reply]').forEach(button => button.addEventListener('click', () => {
        button.closest('[data-reply-form]').hidden = true;
    }));

    document.querySelectorAll('[data-toggle-replies]').forEach(button => button.addEventListener('click', () => {
        const replies = document.getElementById(button.dataset.toggleReplies);
        if (!replies) return;
        replies.hidden = !replies.hidden;
        button.setAttribute('aria-expanded', String(!replies.hidden));
        button.textContent = replies.hidden
            ? '↳ Lihat ' + button.dataset.replyCount + ' balasan'
            : 'Sembunyikan balasan';
    }));

    const targetComment = window.location.hash ? document.getElementById(decodeURIComponent(window.location.hash.slice(1))) : null;
    if (targetComment?.matches('.forum-comment-item')) {
        let parentThread = targetComment.closest('.forum-replies');
        while (parentThread) {
            parentThread.hidden = false;
            const toggle = document.querySelector('[data-toggle-replies="' + parentThread.id + '"]');
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'true');
                toggle.textContent = 'Sembunyikan balasan';
            }
            parentThread = parentThread.parentElement.closest('.forum-replies');
        }
        const replyId = new URLSearchParams(window.location.search).get('reply');
        if (replyId && targetComment.id === 'comment-' + replyId) {
            const replyForm = targetComment.querySelector('[data-reply-form]');
            if (replyForm) {
                replyForm.hidden = false;
                replyForm.querySelector('input[name="content"]').focus();
            }
        }
        targetComment.scrollIntoView({ block: 'center' });
    }
});
</script>
@endpush