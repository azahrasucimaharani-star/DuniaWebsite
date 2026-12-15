<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePortfolioRequest;
use App\Http\Requests\Admin\UpdatePortfolioRequest;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Portfolio::class);

        return view('admin.portfolios.index', ['portfolios' => Portfolio::orderBy('sort_order')->latest('updated_at')->paginate(12)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('create', Portfolio::class);

        return view('admin.portfolios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePortfolioRequest $request): RedirectResponse
    {
        Portfolio::create($this->portfolioData($request->validated(), $request->file('image')));

        return redirect()->route('admin.portfolios.index')->with('status', 'Portofolio berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Portfolio $portfolio): View
    {
        $this->authorize('update', $portfolio);

        return view('admin.portfolios.edit', ['portfolio' => $portfolio]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $validated = $request->validated();
        $oldImagePath = $portfolio->image_path;
        $newImage = $request->file('image');
        $shouldRemoveImage = $request->boolean('remove_image');

        $portfolio->update($this->portfolioData($validated, $newImage, $portfolio));

        if ($oldImagePath && ($newImage || $shouldRemoveImage)) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('admin.portfolios.index')->with('status', 'Portofolio berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $this->authorize('delete', $portfolio);
        if ($portfolio->image_path) {
            Storage::disk('public')->delete($portfolio->image_path);
        }
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')->with('status', 'Portofolio berhasil dihapus.');
    }

    /** @param array<string, mixed> $validated */
    private function portfolioData(array $validated, ?UploadedFile $image = null, ?Portfolio $portfolio = null): array
    {
        $removeImage = (bool) ($validated['remove_image'] ?? false);
        unset($validated['image'], $validated['remove_image']);

        return [
            ...$validated,
            'image_path' => $image?->storePublicly('portfolios', 'public') ?? ($removeImage ? null : $portfolio?->image_path),
            'image_alt' => $removeImage ? null : ($validated['image_alt'] ?? null),
            'is_published' => (bool) ($validated['is_published'] ?? false),
        ];
    }
}
