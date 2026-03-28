<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $user = request()->user();
        $query = Post::query()
            ->with(['category:id,name', 'tags:id,name', 'user:id,name'])
            ->latest();

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        return Inertia::render('Posts/Index', [
            'posts' => $query->paginate(10)->withQueryString(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Post::class);

        return Inertia::render('Posts/Form', [
            'post' => null,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request): RedirectResponse
    {
        $this->authorize('create', Post::class);

        $data = $request->validated();
        $slug = Str::slug($data['slug'] ?? $data['title']);
        $data['slug'] = $this->makeUniqueSlug($slug);
        $data['user_id'] = $request->user()->id;

        $status = $data['status'];
        unset($data['status']);

        $this->applyStatus($data, $status);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $post = Post::query()->create($data);
        $post->tags()->sync($tagIds);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): Response
    {
        $this->authorize('view', $post);

        return Inertia::render('Posts/Show', [
            'post' => $post->load(['category:id,name', 'tags:id,name', 'user:id,name']),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): Response
    {
        $this->authorize('update', $post);

        $post->load('tags:id,name');

        return Inertia::render('Posts/Form', [
            'post' => [
                ...$post->toArray(),
                'tag_ids' => $post->tags->pluck('id'),
            ],
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $data = $request->validated();
        $slug = Str::slug($data['slug'] ?? $data['title']);
        $data['slug'] = $this->makeUniqueSlug($slug, $post->id);

        $status = $data['status'];
        unset($data['status']);

        $this->applyStatus($data, $status);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $post->update($data);
        $post->tags()->sync($tagIds);

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);
        if ($post->thumbnail_path) {
            Storage::disk('public')->delete($post->thumbnail_path);
        }
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted.');
    }

    public function preview(Post $post): Response
    {
        $this->authorize('view', $post);

        return Inertia::render('Posts/Preview', [
            'post' => $post->load(['category:id,name', 'tags:id,name', 'user:id,name']),
        ]);
    }

    private function applyStatus(array &$data, string $status): void
    {
        if ($status === 'published') {
            $data['is_published'] = true;
            $data['published_at'] = now();
            $data['scheduled_at'] = null;
            return;
        }

        if ($status === 'scheduled') {
            $data['is_published'] = false;
            $data['published_at'] = null;
            return;
        }

        $data['is_published'] = false;
        $data['published_at'] = null;
        $data['scheduled_at'] = null;
    }

    private function makeUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        if ($baseSlug === '') {
            $baseSlug = 'post-'.Str::lower(Str::random(8));
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Post::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
