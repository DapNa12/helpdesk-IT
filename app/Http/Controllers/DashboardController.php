<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleRating;
use App\Models\Category;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalArticles = Article::count();
        $publishedCount = Article::published()->count();
        $draftCount = Article::where('status', Article::STATUS_DRAFT)->count();
        $totalViews = Article::sum('views_count');
        $totalRatings = ArticleRating::count();
        $helpfulRatings = ArticleRating::where('helpful', true)->count();

        $popularArticles = Article::query()
            ->select(['id', 'category_id', 'title', 'slug', 'views_count'])
            ->withCount([
                'ratings as helpful_count' => fn ($query) => $query->where('helpful', true),
                'ratings as not_helpful_count' => fn ($query) => $query->where('helpful', false),
            ])
            ->with(['category'])
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        $articlesPerCategory = Category::query()
            ->withCount(['articles as count', 'articles as published_count' => fn ($query) => $query->published()])
            ->get()
            ->map(fn (Category $category) => [
                'name' => $category->name,
                'total' => $category->count,
                'published' => $category->published_count,
            ]);

        $helpfulnessPerCategory = Category::query()
            ->withCount([
                'ratings as total_ratings_count',
                'ratings as helpful_ratings_count' => fn ($query) => $query->where('article_ratings.helpful', true),
            ])
            ->get()
            ->map(function (Category $category) {
                $total = (int) $category->total_ratings_count;
                $helpful = (int) $category->helpful_ratings_count;

                return [
                    'name' => $category->name,
                    'persentase' => $total > 0 ? round(($helpful / $total) * 100, 1) : 0,
                ];
            });

        $recentArticles = Article::query()
            ->select(['id', 'category_id', 'user_id', 'title', 'slug', 'status', 'created_at'])
            ->with(['category', 'author'])
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'totalArticles',
            'publishedCount',
            'draftCount',
            'totalViews',
            'totalRatings',
            'helpfulRatings',
            'popularArticles',
            'articlesPerCategory',
            'helpfulnessPerCategory',
            'recentArticles'
        ));
    }
}
