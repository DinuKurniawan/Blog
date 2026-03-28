<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Post::query()
            ->with(['category:id,name,slug', 'tags:id,name,slug', 'user:id,name'])
            ->withCount(['likes', 'comments' => fn ($q) => $q->where('is_approved', true)])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at');

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->string('category')->toString()) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($tagSlug = $request->string('tag')->toString()) {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $tagSlug));
        }

        if ($request->string('sort')->toString() === 'popular') {
            $query->orderByDesc('view_count');
        }

        $posts = $query->paginate(9)->withQueryString();
        $popularPosts = Post::query()
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->orderByDesc('view_count')
            ->take(5)
            ->get(['id', 'title', 'slug', 'view_count']);

        return Inertia::render('Blog/Index', [
            'posts' => $posts,
            'filters' => [
                'q' => $request->input('q'),
                'category' => $request->input('category'),
                'tag' => $request->input('tag'),
                'sort' => $request->input('sort', 'latest'),
            ],
            'categories' => Category::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'popularPosts' => $popularPosts,
        ]);
    }

    public function show(Post $post): Response
    {
        abort_unless($post->is_published && $post->published_at !== null, 404);

        $post->increment('view_count');
        $post->load([
            'category:id,name,slug',
            'tags:id,name,slug',
            'user:id,name',
            'comments' => fn ($q) => $q
                ->where('is_approved', true)
                ->whereNull('parent_id')
                ->with(['user:id,name', 'replies.user:id,name']),
            'likes',
        ]);

        return Inertia::render('Blog/Show', [
            'post' => $post,
            'canComment' => auth()->check(),
            'canLike' => auth()->check(),
            'liked' => auth()->check() ? $post->likes->contains('user_id', auth()->id()) : false,
        ]);
    }
}
