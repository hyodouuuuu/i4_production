@auth
    @if((string) auth()->id() === (string) $comment->user_id)
        <div class="forum-menu" data-forum-menu>
            <button class="forum-menu-trigger" type="button" aria-label="Menu komentar" aria-expanded="false" data-menu-trigger>⋯</button>
            <div class="forum-menu-popover" data-menu-popover hidden>
                <form method="POST" action="{{ route('forum.comments.destroy', $comment) }}" data-confirm="Hapus komentar ini?">
                    @csrf
                    @method('DELETE')
                    <button class="forum-menu-item is-danger" type="submit">Hapus</button>
                </form>
            </div>
        </div>
    @endif
@endauth
