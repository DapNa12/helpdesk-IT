<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Support\SearchQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function quickSearch(Request $request): JsonResponse
    {
        $keyword = SearchQuery::normalize($request->string('q')->toString());

        if (mb_strlen($keyword) < 2) {
            return response()->json([]);
        }

        $articles = Article::query()
            ->published()
            ->with(['category:id,name,slug,icon'])
            ->search($keyword)
            ->select(['id', 'category_id', 'title', 'slug', 'excerpt', 'views_count'])
            ->orderByDesc('views_count')
            ->limit(6)
            ->get();

        return response()->json($articles->map(fn (Article $article) => [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'url' => route('articles.show', $article->slug),
            'category' => $article->category?->name,
            'category_icon' => $article->category?->icon ?? 'circle-help',
            'excerpt' => \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->title), 75),
        ]));
    }

    public function index(Request $request): View
    {
        $keyword = SearchQuery::normalize($request->string('q')->toString());

        if (SearchQuery::terms($keyword) === []) {
            $keyword = '';
        }

        $categorySlug = $request->string('category')->trim()->toString();
        $tagSlug = $request->string('tag')->trim()->toString();

        $articles = Article::query()
            ->published()
            ->select(['id', 'category_id', 'user_id', 'title', 'slug', 'excerpt', 'views_count', 'created_at'])
            ->with(['category', 'author', 'tags'])
            ->when($categorySlug !== '', fn (Builder $query) => $query->whereHas(
                'category',
                fn (Builder $categoryQuery) => $categoryQuery->where('slug', $categorySlug)
            ))
            ->when($tagSlug !== '', fn (Builder $query) => $query->whereHas(
                'tags',
                fn (Builder $tagQuery) => $tagQuery->where('slug', $tagSlug)
            ))
            ->when($keyword !== '', function (Builder $query) use ($keyword) {
                $like = SearchQuery::pattern(str_replace([' ', '-'], '', $keyword));
                $title = SearchQuery::normalizedColumn('title');
                $excerpt = SearchQuery::normalizedColumn('excerpt');

                $query->search($keyword)
                    ->orderByRaw("CASE WHEN {$title} LIKE ? ESCAPE '!' THEN 0 WHEN {$excerpt} LIKE ? ESCAPE '!' THEN 1 ELSE 2 END", [$like, $like])
                    ->orderByDesc('views_count')
                    ->orderByDesc('created_at');
            }, fn (Builder $query) => $query->latest())
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()
            ->withCount(['articles as articles_count' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get();
        $activeCategory = $categorySlug !== '' ? $categories->firstWhere('slug', $categorySlug) : null;

        $tags = Tag::query()
            ->withCount(['articles as articles_count' => fn ($query) => $query->published()])
            ->whereHas('articles', fn ($query) => $query->published())
            ->orderByDesc('articles_count')
            ->orderBy('name')
            ->limit(15)
            ->get();
        $activeTag = $tagSlug !== '' ? ($tags->firstWhere('slug', $tagSlug) ?: Tag::where('slug', $tagSlug)->first()) : null;

        return view('articles.index', compact('articles', 'categories', 'activeCategory', 'tags', 'activeTag', 'keyword'));
    }

    public function show(Request $request, string $slug): View
    {
        $article = Article::query()
            ->published()
            ->with(['category', 'author', 'images', 'tags'])
            ->where('slug', $slug)
            ->firstOrFail();

        $article->increment('views_count');

        $tagIds = $article->tags->pluck('id');

        $related = Article::query()
            ->published()
            ->select(['id', 'category_id', 'title', 'slug', 'views_count'])
            ->whereKeyNot($article->getKey())
            ->when($tagIds->isNotEmpty(), function (Builder $query) use ($tagIds) {
                $query->whereHas('tags', fn (Builder $tagQuery) => $tagQuery->whereIn('tags.id', $tagIds))
                    ->withCount(['tags as shared_tags_count' => fn (Builder $tagQuery) => $tagQuery->whereIn('tags.id', $tagIds)])
                    ->orderByDesc('shared_tags_count');
            }, fn (Builder $query) => $query->where('category_id', $article->category_id))
            ->orderByDesc('views_count')
            ->limit(3)
            ->get();

        if ($related->count() < 3) {
            $excludeIds = $related->pluck('id')->push($article->id);

            $related = $related->concat(
                Article::query()
                    ->published()
                    ->select(['id', 'category_id', 'title', 'slug', 'views_count'])
                    ->where('category_id', $article->category_id)
                    ->whereNotIn('id', $excludeIds)
                    ->orderByDesc('views_count')
                    ->limit(3 - $related->count())
                    ->get()
            );
        }

        $hasRated = $article->hasRatingFrom($request->session()->getId(), $request->user()?->id);

        return view('articles.show', compact('article', 'related', 'hasRated'));
    }
}
