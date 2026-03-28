<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class LikeController extends Controller
{
    public function toggle(Post $post): RedirectResponse
    {
        $user = request()->user();
        abort_unless($user !== null, 403);

        $existing = $post->likes()->where('user_id', $user->id)->first();
        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Like removed.');
        }

        $post->likes()->create(['user_id' => $user->id]);
        return back()->with('success', 'Post liked.');
    }
}
