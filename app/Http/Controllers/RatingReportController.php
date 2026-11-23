<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingReportController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::query()
            ->with('category')
            ->withCount(['ratings as helpful_count' => fn ($query) => $query->where('helpful', true)])
            ->withCount(['ratings as not_helpful_count' => fn ($query) => $query->where('helpful', false)])
            ->withCount('ratings')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request->string('q').'%');
            })
            ->when(! auth()->user()->isAdmin(), function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->has('ratings')
            ->orderByDesc('ratings_count')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.ratings.index', compact('articles'));
    }
}
