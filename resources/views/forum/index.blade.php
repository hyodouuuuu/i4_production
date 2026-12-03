@extends('layouts.frontend')

@section('title', 'Forum I4Indonesia')
@section('meta_description', 'Ruang diskusi anggota dan komunitas I4Indonesia.')

@section('content')
@include('forum._styles')
<section class="forum-page">
    <div class="forum-shell">
        <header class="forum-heading">
            <div class="forum-kicker">Komunitas I4Indonesia</div>
            <h1>Forum I4Indonesia</h1>
            <p>Ruang diskusi anggota dan komunitas I4Indonesia</p>
        </header>

        @if(session('success'))
            <div class="forum-login-callout" role="status"><strong>{{ session('success') }}</strong></div>
        @endif

        @auth
            <div class="forum-composer">
                <div class="forum-avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                <button class="forum-composer-trigger" type="button" data-open-composer>Apa yang ingin Anda diskusikan?</button>
                <button class="forum-plus" type="button" aria-label="Buat diskusi" data-open-composer>+</button>
            </div>
        @else
            <div class="forum-login-callout">
                <div><strong>Ikut berdiskusi bersama komunitas</strong><p>Jelajahi percakapan, lalu masuk untuk membagikan pemikiran Anda.</p></div>
                <a class="forum-button" href="{{ route('login') }}">Masuk untuk berdiskusi</a>
            </div>
        @endauth

        @forelse($posts as $post)
            @include('forum._post-card', ['post' => $post])
        @empty
            <div class="forum-empty">Belum ada diskusi. Jadilah yang pertama memulai percakapan.</div>
        @endforelse

        <div class="forum-pagination">{{ $posts->links() }}</div>
    </div>
</section>

@auth
<div class="forum-modal" id="forum-composer-modal" data-reopen="{{ $errors->any() ? 'true' : 'false' }}" hidden>
    <div class="forum-modal-panel" role="dialog" aria-modal="true" aria-labelledby="forum-modal-title">
        <div class="forum-modal-head">
            <h2 id="forum-modal-title">Buat Diskusi</h2>
            <button type="button" class="forum-modal-close" aria-label="Tutup" data-close-composer>&times;</button>
        </div>
        <form class="forum-modal-body" method="POST" action="{{ route('forum.posts.store') }}" enctype="multipart/form-data">
            @csrf
            <textarea name="content" maxlength="10000" required placeholder="Tulis sesuatu untuk komunitas...">{{ old('content') }}</textarea>
            @error('content')<div class="forum-form-error">{{ $message }}</div>@enderror
            @error('image')<div class="forum-form-error">{{ $message }}</div>@enderror
            @error('video')<div class="forum-form-error">{{ $message }}</div>@enderror
            <div class="forum-upload-row">
                <label class="forum-upload-label">+ Foto<input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></label>
                <label class="forum-upload-label">+ Video<input type="file" name="video" accept=".mp4,.webm,.mov,video/mp4,video/webm,video/quicktime"></label>
            </div>
            <div class="forum-file-name" data-file-name></div>
            <button class="forum-button" type="submit">Posting</button>
        </form>
    </div>
</div>
@endauth
@endsection

@push('scripts')
@include('forum._menu-scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('forum-composer-modal');
    if (modal) {
        if (modal.dataset.reopen === 'true') modal.hidden = false;
        document.querySelectorAll('[data-open-composer]').forEach(button => button.addEventListener('click', () => {
            modal.hidden = false;
            modal.querySelector('textarea').focus();
        }));
        modal.querySelectorAll('[data-close-composer]').forEach(button => button.addEventListener('click', () => modal.hidden = true));
        modal.addEventListener('click', event => { if (event.target === modal) modal.hidden = true; });
        document.addEventListener('keydown', event => { if (event.key === 'Escape') modal.hidden = true; });
        modal.querySelectorAll('input[type="file"]').forEach(input => input.addEventListener('change', () => {
            const otherName = input.name === 'image' ? 'video' : 'image';
            const otherInput = modal.querySelector('input[name="' + otherName + '"]');
            if (input.files.length) otherInput.value = '';
            const selected = modal.querySelector('[data-file-name]');
            const activeFile = Array.from(modal.querySelectorAll('input[type="file"]')).find(fileInput => fileInput.files.length);
            selected.textContent = input.files.length ? input.files[0].name : (activeFile?.files[0]?.name || '');
        }));
    }

    document.querySelectorAll('.forum-share').forEach(button => button.addEventListener('click', async () => {
        const url = button.dataset.shareUrl;
        try {
            if (navigator.share) await navigator.share({ title: 'Forum I4Indonesia', url });
            else {
                await navigator.clipboard.writeText(url);
                button.textContent = 'Tautan disalin';
                setTimeout(() => button.textContent = '↗ Bagikan', 1800);
            }
        } catch (error) {
            if (error.name !== 'AbortError') window.prompt('Salin tautan diskusi:', url);
        }
    }));
});
</script>
@endpush