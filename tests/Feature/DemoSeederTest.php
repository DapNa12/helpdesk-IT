<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleRating;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_is_idempotent_and_fully_tagged(): void
    {
        $this->seed();

        $articleCount = Article::count();
        $ratingCount = ArticleRating::count();

        $this->assertSame(53, $articleCount);
        $this->assertSame(53, Article::published()->count());
        $this->assertSame(3, User::count());
        $this->assertSame(5, Category::count());
        $this->assertSame(112, Tag::count());
        $this->assertSame(0, Article::doesntHave('tags')->count());
        $this->assertDatabaseHas('articles', [
            'slug' => 'proyektor-ruang-meeting-tidak-menampilkan-layar',
            'status' => Article::STATUS_PUBLISHED,
        ]);
        $this->assertDatabaseHas('articles', [
            'slug' => 'barcode-scanner-tidak-terbaca-di-meja-pendaftaran',
            'status' => Article::STATUS_PUBLISHED,
        ]);

        $this->seed();

        $this->assertSame($articleCount, Article::count());
        $this->assertSame($ratingCount, ArticleRating::count());
        $this->assertSame(112, Tag::count());
        $this->assertSame(0, Article::doesntHave('tags')->count());
    }
}
