<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(Post $post): RedirectResponse
    {
        if (! $post->is_published) {
            abort(404);
        }

        $validated = request()->validate([
            'content' => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ]);

        if (! empty($validated['parent_id'])) {
            $parent = Comment::query()->findOrFail($validated['parent_id']);
            abort_if($parent->post_id !== $post->id, 422, 'Parent comment is invalid.');
        }

        $post->comments()->create([
            'user_id' => request()->user()?->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'content' => $validated['content'],
            'is_approved' => request()->user() !== null,
        ]);

        return back()->with('success', 'Comment submitted.');
    }

    public function approve(Comment $comment): RedirectResponse
    {
        abort_unless(request()->user()?->isAdmin(), 403);
        $comment->update(['is_approved' => true]);

        return back()->with('success', 'Comment approved.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        abort_unless(
            request()->user()?->isAdmin() || $comment->user_id === request()->user()?->id,
            403
        );

        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}
