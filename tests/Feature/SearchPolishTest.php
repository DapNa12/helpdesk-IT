<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SearchPolishTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    private Category $printer;

    private Category $laptop;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::create([
            'name' => 'Staff Pencarian', 'username' => 'IT001', 'email' => 'staff@test.id', 'password' => 'rahasia123', 'role' => 'staff',
        ]);
        $this->printer = Category::create([
            'name' => 'Printer', 'slug' => 'printer', 'description' => 'Test', 'icon' => 'bi-printer',
        ]);
        $this->laptop = Category::create([
            'name' => 'Laptop', 'slug' => 'laptop', 'description' => 'Test', 'icon' => 'bi-laptop',
        ]);
    }

    private function makeArticle(array $attributes = []): Article
    {
        return Article::create(array_merge([
            'category_id' => $this->printer->id,
            'user_id' => $this->staff->id,
            'title' => 'Artikel Uji',
            'slug' => 'artikel-uji',
            'excerpt' => 'Ringkasan artikel uji.',
            'content' => '<p>Isi artikel.</p>',
            'status' => Article::STATUS_PUBLISHED,
        ], $attributes));
    }

    private function makeTag(string $name): Tag
    {
        return Tag::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        );
    }

    public function test_search_requires_all_terms_across_fields(): void
    {
        $this->makeArticle([
            'title' => 'Masalah Jaringan',
            'slug' => 'masalah-jaringan',
            'excerpt' => 'Koneksi kantor.',
            'content' => '<p>Internet putus total.</p>',
        ]);

        $this->makeArticle([
            'title' => 'Jaringan Normal',
            'slug' => 'jaringan-normal',
            'excerpt' => 'Koneksi kantor.',
            'content' => '<p>Tidak ada kendala.</p>',
        ]);

        $tagged = $this->makeArticle([
            'title' => 'Jaringan Bermasalah',
            'slug' => 'jaringan-bermasalah',
            'excerpt' => 'Laporan dari staf.',
            'content' => '<p>Hubungi IT.</p>',
        ]);
        $tagged->tags()->attach($this->makeTag('putus'));

        $this->get('/artikel?q=jaringan+putus')
            ->assertOk()
            ->assertSee('Masalah Jaringan')
            ->assertSee('Jaringan Bermasalah')
            ->assertDontSee('Jaringan Normal')
            ->assertViewHas('articles', fn ($articles) => $articles->total() === 2);
    }

    public function test_search_filters_combine_with_category(): void
    {
        $this->makeArticle([
            'title' => 'Printer Macet',
            'slug' => 'printer-macet',
        ]);

        $this->makeArticle([
            'title' => 'Printer Laptop',
            'slug' => 'printer-laptop',
            'category_id' => $this->laptop->id,
        ]);

        $this->get('/artikel?category=printer&q=printer')
            ->assertOk()
            ->assertSee('Printer Macet')
            ->assertDontSee('Printer Laptop')
            ->assertSee('name="category" value="printer"', false)
            ->assertViewHas('articles', fn ($articles) => $articles->total() === 1);
    }

    public function test_search_form_preserves_active_tag_filter(): void
    {
        $article = $this->makeArticle([
            'title' => 'Artikel Driver',
            'slug' => 'artikel-driver',
        ]);
        $article->tags()->attach($this->makeTag('driver'));

        $this->get('/artikel?tag=driver')
            ->assertOk()
            ->assertSee('name="tag" value="driver"', false);
    }

    public function test_whitespace_query_is_ignored(): void
    {
        $this->makeArticle([
            'title' => 'Artikel Biasa',
            'slug' => 'artikel-biasa',
        ]);

        $this->get('/artikel?q=%20%20%20')
            ->assertOk()
            ->assertViewHas('keyword', '')
            ->assertViewHas('articles', fn ($articles) => $articles->total() === 1)
            ->assertDontSee('hasil untuk')
            ->assertDontSee('Hapus kata kunci');
    }

    public function test_search_treats_wildcard_characters_literally(): void
    {
        $this->makeArticle([
            'title' => 'Batas 100% CPU',
            'slug' => 'batas-100-cpu',
        ]);

        $this->makeArticle([
            'title' => 'Printer Biasa',
            'slug' => 'printer-biasa',
        ]);

        $this->get('/artikel?q='.urlencode('%'))
            ->assertOk()
            ->assertSee('Batas 100% CPU')
            ->assertDontSee('Printer Biasa')
            ->assertViewHas('articles', fn ($articles) => $articles->total() === 1);
    }

    public function test_search_normalizes_hyphenated_words(): void
    {
        $this->makeArticle([
            'title' => 'Wi-Fi Tidak Muncul',
            'slug' => 'wi-fi-tidak-muncul',
            'excerpt' => 'Ikon Wi-Fi hilang dari laptop.',
            'content' => '<p>Periksa adapter jaringan.</p>',
        ]);

        $this->get('/artikel?q=wifi')
            ->assertOk()
            ->assertSee('Wi-Fi Tidak Muncul')
            ->assertSee('<mark>Wi-Fi</mark>', false)
            ->assertViewHas('articles', fn ($articles) => $articles->total() === 1);

        $this->get('/artikel?q=wi-fi')
            ->assertOk()
            ->assertSee('Wi-Fi Tidak Muncul')
            ->assertViewHas('articles', fn ($articles) => $articles->total() === 1);
    }

    public function test_search_highlights_each_term_in_excerpt_only(): void
    {
        $this->makeArticle([
            'title' => 'Wifi Bermasalah',
            'slug' => 'wifi-bermasalah',
            'excerpt' => 'Atasi wifi dan printer sekarang.',
        ]);

        $this->get('/artikel?q=wifi+printer')
            ->assertOk()
            ->assertSee('<mark>wifi</mark>', false)
            ->assertSee('<mark>printer</mark>', false)
            ->assertDontSee('<mark>Wifi</mark>', false);
    }

    public function test_search_ranks_title_matches_above_content_matches(): void
    {
        $titleMatch = $this->makeArticle([
            'title' => 'Panduan Printer',
            'slug' => 'panduan-printer',
            'views_count' => 1,
        ]);

        $this->makeArticle([
            'title' => 'Panduan Umum',
            'slug' => 'panduan-umum',
            'content' => '<p>Panduan printer lengkap.</p>',
            'views_count' => 999,
        ]);

        $this->get('/artikel?q=printer')
            ->assertOk()
            ->assertViewHas('articles', fn ($articles) => $articles->first()?->id === $titleMatch->id);
    }
}
