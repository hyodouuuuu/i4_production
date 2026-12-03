<?php

namespace App\Http\Controllers;

use App\Models\ForumComment;
use App\Models\ForumPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();
        $postsQuery = ForumPost::with([
            'user.member',
            'comments' => fn ($query) => $query->whereNull('parent_id')->with('user')->withCount('replies')->latest()->limit(2),
        ])->withCount(['likes', 'comments'])->latest();

        if ($userId) {
            $postsQuery->withExists([
                'likes as liked_by_user' => fn ($query) => $query->where('user_id', $userId),
            ]);
        }

        $posts = $postsQuery->paginate(10);

        return view('forum.index', compact('posts'));
    }

    public function show(ForumPost $post): View
    {
        $post->load('user.member')->loadCount(['likes', 'comments']);
        $postText = trim(strip_tags($post->content));
        $postTitle = Str::limit($postText ?: 'Diskusi Forum I4Indonesia', 80, '...');
        $postDescription = Str::limit($postText ?: 'Diskusi komunitas I4Indonesia.', 160, '...');
        $post->liked_by_user = Auth::check()
            && $post->likes()->where('user_id', Auth::id())->exists();
        $comments = $post->comments()
            ->whereNull('parent_id')
            ->with([
                'user',
                'replies' => fn ($query) => $query->with('user')->withCount('replies')->with('replies.user'),
            ])
            ->withCount('replies')
            ->oldest()
            ->paginate(20);

        return view('forum.show', compact('post', 'comments', 'postTitle', 'postDescription'));
    }

    public function media(ForumPost $post)
    {
        $mediaPath = (string) $post->media_path;
        $expectedPrefix = $post->media_type === 'image' ? 'forum/images/' : 'forum/videos/';

        abort_unless(
            in_array($post->media_type, ['image', 'video'], true)
                && Str::startsWith($mediaPath, $expectedPrefix)
                && ! str_contains($mediaPath, '..'),
            404
        );

        $publicDisk = Storage::disk('public');
        if ($publicDisk->exists($mediaPath)) {
            return $publicDisk->response($mediaPath);
        }

        $storageRoot = realpath(public_path('storage'));
        $storagePath = realpath(public_path('storage/'.$mediaPath));
        abort_unless(
            $storageRoot
                && $storagePath
                && is_file($storagePath)
                && str_starts_with($storagePath, $storageRoot.DIRECTORY_SEPARATOR),
            404
        );

        return response()->file($storagePath);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:51200'],
        ]);

        if ($request->hasFile('image') && $request->hasFile('video')) {
            return back()->withErrors(['image' => 'Unggah foto atau video, tidak keduanya.'])->withInput();
        }

        $mediaPath = null;
        $mediaType = null;

        if ($request->hasFile('image')) {
            $mediaPath = $request->file('image')->store('forum/images', 'public');
            $mediaType = 'image';
        } elseif ($request->hasFile('video')) {
            $mediaPath = $request->file('video')->store('forum/videos', 'public');
            $mediaType = 'video';
        }

        ForumPost::create([
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'media_type' => $mediaType,
            'media_path' => $mediaPath,
        ]);

        return redirect()->route('forum.index')->with('success', 'Diskusi berhasil diposting.');
    }

    public function like(ForumPost $post): RedirectResponse
    {
        $post->likes()->firstOrCreate(['user_id' => Auth::id()]);

        return back();
    }

    public function unlike(ForumPost $post): RedirectResponse
    {
        $post->likes()->where('user_id', Auth::id())->delete();

        return back();
    }

    public function destroy(ForumPost $post): RedirectResponse
    {
        abort_unless((string) $post->user_id === (string) Auth::id(), 403);

        $mediaPath = $post->media_path;
        $post->delete();

        if ($mediaPath && Str::startsWith($mediaPath, ['forum/images/', 'forum/videos/']) && ! str_contains($mediaPath, '..')) {
            if (! Storage::disk('public')->delete($mediaPath)) {
                Log::warning('Failed to delete media for removed forum post.', [
                    'post_id' => $post->id,
                    'media_path' => $mediaPath,
                ]);
            }
        }

        return redirect()->route('forum.index')->with('success', 'Postingan berhasil dihapus.');
    }

    public function comment(Request $request, ForumPost $post): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('forum_comments', 'id')->where('post_id', $post->id),
            ],
        ]);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId) {
            $parent = ForumComment::query()->where('post_id', $post->id)->findOrFail($parentId);
            if ($parent->parent_id) {
                $rootParentId = ForumComment::query()
                    ->where('post_id', $post->id)
                    ->whereKey($parent->parent_id)
                    ->value('parent_id');
                $parentId = $rootParentId ?: $parentId;
            }
        }

        $comment = $post->comments()->create([
            'parent_id' => $parentId,
            'user_id' => Auth::id(),
            'content' => $validated['content'],
        ]);

        $rootComment = $comment;
        while ($rootComment->parent_id) {
            $rootComment = ForumComment::query()
                ->where('post_id', $post->id)
                ->findOrFail($rootComment->parent_id);
        }

        $rootPosition = $post->comments()
            ->whereNull('parent_id')
            ->where(function ($query) use ($rootComment) {
                $query->where('created_at', '<', $rootComment->created_at)
                    ->orWhere(fn ($query) => $query->where('created_at', $rootComment->created_at)
                        ->where('id', '<=', $rootComment->id));
            })
            ->count();
        $page = max(1, (int) ceil($rootPosition / 20));

        return redirect()->to(route('forum.show', ['post' => $post, 'page' => $page]).'#comment-'.$comment->id)
            ->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function reply(Request $request, ForumPost $post, ForumComment $comment): RedirectResponse
    {
        abort_unless((int) $comment->post_id === (int) $post->getKey(), 404);

        $page = max(1, (int) $request->query('page', 1));
        $url = route('forum.show', [
            'post' => $post,
            'page' => $page,
            'reply' => $comment->getKey(),
        ]);

        return redirect()->to($url.'#comment-'.$comment->getKey());
    }

    public function destroyComment(ForumComment $comment): RedirectResponse
    {
        abort_unless((string) $comment->user_id === (string) Auth::id(), 403);

        DB::transaction(function () use ($comment): void {
            $commentIds = [$comment->getKey()];
            $parentIds = $commentIds;

            while ($parentIds !== []) {
                $childIds = ForumComment::query()
                    ->whereIn('parent_id', $parentIds)
                    ->pluck('id')
                    ->all();
                $parentIds = array_values(array_diff($childIds, $commentIds));
                $commentIds = array_merge($commentIds, $parentIds);
            }

            ForumComment::query()->whereIn('id', array_slice($commentIds, 1))->delete();
            $comment->delete();
        });

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
