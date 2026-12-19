<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleRating;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $recentArticles = Article::query()
            ->published()
            ->select(['id', 'category_id', 'user_id', 'title', 'slug', 'excerpt', 'views_count', 'created_at'])
            ->with(['category:id,name,slug,icon', 'tags:id,name,slug'])
            ->latest()
            ->limit(6)
            ->get();

        $popularArticles = Article::query()
            ->published()
            ->select(['id', 'title', 'slug', 'views_count'])
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        $categories = Category::query()
            ->withCount(['articles as articles_count' => fn ($query) => $query->published()])
            ->get();

        $totalArticles = Article::published()->count();
        $totalCategories = $categories->count();
        $helpfulCount = ArticleRating::where('helpful', true)->count();

        return view('home.index', compact(
            'recentArticles',
            'popularArticles',
            'categories',
            'totalArticles',
            'totalCategories',
            'helpfulCount'
        ));
    }
}
