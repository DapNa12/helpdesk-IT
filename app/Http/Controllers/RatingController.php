<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Article $article): RedirectResponse
    {
        abort_unless($article->isPublished(), 404);

        $validated = $request->validate([
            'helpful' => ['required', 'boolean'],
        ]);

        $sessionId = $request->session()->getId();
        $rated = $request->session()->get('rated_articles', []);

        if (in_array($article->id, $rated, true) || $article->hasRatingFrom($sessionId, $request->user()?->id)) {
            return back()->with('info', 'Anda sudah menilai artikel ini sebelumnya.');
        }

        $article->ratings()->create([
            'user_id' => $request->user()?->id,
            'session_id' => $sessionId,
            'helpful' => $validated['helpful'],
        ]);

        $request->session()->put('rated_articles', array_merge($rated, [$article->id]));

        return back()->with('success', 'Terima kasih atas penilaian Anda.');
    }
}
