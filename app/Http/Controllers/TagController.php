<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        abort_unless(request()->user()?->isAdmin(), 403);

        return Inertia::render('Tags/Index', [
            'tags' => Tag::query()->latest()->paginate(12),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('tags.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTagRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->makeUniqueSlug(Str::slug($data['slug'] ?? $data['name']));
        Tag::query()->create($data);

        return redirect()->route('tags.index')->with('success', 'Tag created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('tags.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return redirect()->route('tags.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->makeUniqueSlug(Str::slug($data['slug'] ?? $data['name']), $tag->id);
        $tag->update($data);

        return redirect()->route('tags.index')->with('success', 'Tag updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag): RedirectResponse
    {
        abort_unless(request()->user()?->isAdmin(), 403);
        $tag->delete();

        return redirect()->route('tags.index')->with('success', 'Tag deleted.');
    }

    private function makeUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        if ($baseSlug === '') {
            $baseSlug = 'tag-'.Str::lower(Str::random(8));
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Tag::query()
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
