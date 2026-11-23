<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => null],
            ['loc' => route('articles.index'), 'lastmod' => null],
        ]);

        Article::query()
            ->published()
            ->select(['slug', 'updated_at'])
            ->latest('updated_at')
            ->get()
            ->each(function (Article $article) use ($urls) {
                $urls->push([
                    'loc' => route('articles.show', $article->slug),
                    'lastmod' => $article->updated_at?->toAtomString(),
                ]);
            });

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
