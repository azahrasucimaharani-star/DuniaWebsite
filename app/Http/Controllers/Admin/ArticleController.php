<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreArticleRequest;
use App\Http\Requests\Admin\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Article::class);

        return view('admin.articles.index', ['articles' => Article::latest('updated_at')->paginate(12)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('create', Article::class);

        return view('admin.articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $data = $this->articleData($request->validated(), $request->file('image'));
        Article::create($data);

        return redirect()->route('admin.articles.index')->with('status', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article): View
    {
        $this->authorize('update', $article);

        return view('admin.articles.edit', ['article' => $article]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $validated = $request->validated();
        $oldImagePath = $article->image_path;
        $newImage = $request->file('image');
        $shouldRemoveImage = $request->boolean('remove_image');

        $article->update($this->articleData($validated, $newImage, $article));

        if ($oldImagePath && ($newImage || $shouldRemoveImage)) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('admin.articles.index')->with('status', 'Artikel berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article): RedirectResponse
    {
        $this->authorize('delete', $article);
        if ($article->image_path) {
            Storage::disk('public')->delete($article->image_path);
        }
        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Artikel berhasil dihapus.');
    }

    /** @param array<string, mixed> $validated */
    private function articleData(array $validated, ?UploadedFile $image = null, ?Article $article = null): array
    {
        $removeImage = (bool) ($validated['remove_image'] ?? false);
        unset($validated['image'], $validated['remove_image']);

        return [
            ...$validated,
            'image_path' => $image?->storePublicly('articles', 'public') ?? ($removeImage ? null : $article?->image_path),
            'image_alt' => $removeImage ? null : ($validated['image_alt'] ?? null),
            'content' => collect(preg_split('/\R{2,}/', trim($validated['content'])))->map(fn (string $paragraph): string => Str::squish($paragraph))->filter()->values()->all(),
            'is_published' => (bool) ($validated['is_published'] ?? false),
            'published_at' => ($validated['is_published'] ?? false) ? ($validated['published_at'] ?? now()) : null,
        ];
    }
}
