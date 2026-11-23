<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\Category;
use App\Models\Tag;
use App\Support\ArticleHtmlSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::query()
            ->with(['category', 'author'])
            ->when($request->filled('q'), function (Builder $query) use ($request) {
                $query->where('title', 'like', '%'.$request->string('q').'%');
            })
            ->when($request->filled('status'), function (Builder $query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->when($request->filled('category'), function (Builder $query) use ($request) {
                $query->where('category_id', $request->integer('category'));
            })
            ->when(! auth()->user()->isAdmin(), function (Builder $query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('dashboard.articles.index', compact('articles', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('dashboard.articles.create', compact('categories', 'tags'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArticle($request);

        $slugBase = $request->string('slug')->trim()->value() ?: Str::slug($request->input('title'));

        $article = Article::create([
            'category_id' => $validated['category_id'],
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($slugBase),
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => ArticleHtmlSanitizer::clean($validated['content']),
            'status' => $request->input('status', Article::STATUS_DRAFT),
        ]);

        if ($request->has('tags')) {
            $this->syncTags($article, $request->input('tags'));
        }

        $this->storeImages($request, $article);

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Artikel berhasil disimpan.');
    }

    public function edit(Request $request, Article $article): View
    {
        $this->authorizeArticle($article);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('dashboard.articles.edit', compact('article', 'categories', 'tags'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $this->authorizeArticle($article);

        $validated = $this->validateArticle($request, $article);

        $slugBase = $request->string('slug')->trim()->value() ?: Str::slug($request->input('title'));

        $article->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($slugBase, $article),
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => ArticleHtmlSanitizer::clean($validated['content']),
            'status' => $request->input('status', $article->status),
        ]);

        if ($request->has('tags')) {
            $this->syncTags($article, $request->input('tags'));
        }

        $this->storeImages($request, $article);

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->authorizeArticle($article);

        $this->deleteAllImages($article);

        $article->delete();

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    public function toggleStatus(Article $article): RedirectResponse
    {
        $this->authorizeArticle($article);

        $article->status = $article->status === Article::STATUS_PUBLISHED
            ? Article::STATUS_DRAFT
            : Article::STATUS_PUBLISHED;
        $article->save();

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Status artikel diperbarui.');
    }

    public function destroyImage(Request $request, Article $article, ArticleImage $image): RedirectResponse
    {
        $this->authorizeArticle($article);

        abort_unless($image->article_id === $article->id, 404);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return redirect()
            ->route('dashboard.articles.edit', $article)
            ->with('success', 'Gambar dihapus.');
    }

    private function validateArticle(Request $request, ?Article $article = null): array
    {
        $id = $article?->id;

        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', "unique:articles,slug,{$id}"],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'tags' => [
                'nullable', 'string', 'max:500',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $tags = $this->parseTags((string) $value);

                    if (count($tags) > 8) {
                        $fail('Maksimal 8 tag per artikel.');
                    }

                    foreach ($tags as $tag) {
                        if (mb_strlen($tag) > 30) {
                            $fail('Setiap tag maksimal 30 karakter.');
                            break;
                        }
                    }
                },
            ],
            'content' => ['required', 'string'],
            'status' => ['nullable', 'in:draft,published'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:255'],
        ], [
            'images.*.image' => 'File yang diupload harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'images.*.max' => 'Ukuran gambar maksimal 4MB.',
        ]);
    }

    private function parseTags(?string $value): array
    {
        if ($value === null) {
            return [];
        }

        return collect(preg_split('/[,]+/', $value) ?: [])
            ->map(fn (string $tag) => trim($tag))
            ->filter()
            ->unique(fn (string $tag) => Str::slug($tag))
            ->values()
            ->all();
    }

    private function syncTags(Article $article, ?string $value): void
    {
        $tagIds = collect($this->parseTags($value))
            ->map(function (string $name) {
                $slug = Str::slug($name);

                if ($slug === '') {
                    return null;
                }

                return Tag::firstOrCreate(['slug' => $slug], ['name' => $name])->id;
            })
            ->filter()
            ->unique()
            ->values();

        $article->tags()->sync($tagIds);
    }

    private function storeImages(Request $request, Article $article): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $position = $article->images()->max('position') ?? 0;

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('articles/'.$article->id, 'public');

            ArticleImage::create([
                'article_id' => $article->id,
                'path' => $path,
                'caption' => $request->input("captions.{$index}"),
                'position' => $position + 1,
            ]);

            $position++;
        }
    }

    private function deleteAllImages(Article $article): void
    {
        foreach ($article->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        ArticleImage::where('article_id', $article->id)->delete();

        Storage::disk('public')->deleteDirectory('articles/'.$article->id);
    }

    private function uniqueSlug(string $slug, ?Article $ignore = null): string
    {
        $candidate = $slug;
        $suffix = 2;

        while (
            Article::where('slug', $candidate)
                ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->getKey()))
                ->exists()
        ) {
            $candidate = $slug.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    private function authorizeArticle(Article $article): void
    {
        abort_unless(
            auth()->user()->isAdmin() || $article->user_id === auth()->id(),
            403,
            'Anda tidak dapat memodifikasi artikel milik staf lain.'
        );
    }
}
