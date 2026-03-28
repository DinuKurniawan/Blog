<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $totalPosts = Post::query()->count();
        $publishedPosts = Post::query()->where('is_published', true)->count();
        $draftPosts = Post::query()->where('is_published', false)->count();
        $totalUsers = User::query()->count();
        $totalComments = Comment::query()->count();

        $recentPosts = Post::query()
            ->with('user:id,name')
            ->latest()
            ->take(6)
            ->get(['id', 'user_id', 'title', 'excerpt', 'is_published', 'published_at', 'created_at']);

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalPosts' => $totalPosts,
                'publishedPosts' => $publishedPosts,
                'draftPosts' => $draftPosts,
                'totalUsers' => $totalUsers,
                'totalComments' => $totalComments,
            ],
            'recentPosts' => $recentPosts,
        ]);
    }
}
