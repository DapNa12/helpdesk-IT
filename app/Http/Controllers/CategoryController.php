<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\IconMap;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount(['articles'])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('dashboard.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCategory($request);

        $slug = $request->string('slug')->trim()->value() ?: Str::slug($validated['name']);

        Category::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($slug),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'],
        ]);

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('dashboard.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $this->validateCategory($request, $category);

        $slug = $request->string('slug')->trim()->value()
            ?: $this->uniqueSlug(Str::slug($validated['name']), $category);

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'],
        ]);

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        abort_if($category->articles()->exists(), 400, 'Kategori yang masih memiliki artikel tidak dapat dihapus.');

        $category->delete();

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function validateCategory(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:255', 'alpha_dash',
                Rule::unique('categories', 'slug')->ignore($category?->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['required', 'string', Rule::in(IconMap::keys())],
        ]);
    }

    private function uniqueSlug(string $slug, ?Category $ignore = null): string
    {
        $candidate = $slug;
        $suffix = 2;

        while (
            Category::where('slug', $candidate)
                ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->getKey()))
                ->exists()
        ) {
            $candidate = $slug.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }
}
