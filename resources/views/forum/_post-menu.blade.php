<div class="forum-menu" data-forum-menu>
    <button class="forum-menu-trigger" type="button" aria-label="Menu postingan" aria-expanded="false" data-menu-trigger>⋯</button>
    <div class="forum-menu-popover" data-menu-popover hidden>
        @auth
            @if((string) auth()->id() === (string) $post->user_id)
                <form method="POST" action="{{ route('forum.posts.destroy', $post) }}" data-confirm="Hapus postingan ini?">
                    @csrf
                    @method('DELETE')
                    <button class="forum-menu-item is-danger" type="submit">Hapus</button>
                </form>
            @endif
        @endauth
        <button class="forum-menu-item" type="button" data-copy-url="{{ route('forum.show', $post) }}">Salin tautan</button>
    </div>
</div>
