<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class KnowledgeTagTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    private Category $printer;

    private Category $laptop;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Tag', 'username' => 'ADM001', 'email' => 'admin@test.id', 'password' => 'rahasia123', 'role' => 'admin',
        ]);
        $this->staff = User::create([
            'name' => 'Staff Tag', 'username' => 'IT001', 'email' => 'staff@test.id', 'password' => 'rahasia123', 'role' => 'staff',
        ]);
        $this->printer = Category::create([
            'name' => 'Printer', 'slug' => 'printer', 'description' => 'Test', 'icon' => 'bi-printer',
        ]);
        $this->laptop = Category::create([
            'name' => 'Laptop', 'slug' => 'laptop', 'description' => 'Test', 'icon' => 'bi-laptop',
        ]);
    }

    private function makeTag(string $name): Tag
    {
        return Tag::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        );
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

    private function articlePayload(array $overrides = []): array
    {
        return array_merge([
            'category_id' => $this->printer->id,
            'title' => 'Judul Artikel',
            'slug' => 'judul-artikel',
            'excerpt' => 'Ringkasan artikel.',
            'content' => '<p>Isi artikel.</p>',
            'status' => Article::STATUS_PUBLISHED,
        ], $overrides);
    }

    public function test_admin_can_attach_normalized_tags_when_creating_article(): void
    {
        $this->actingAs($this->admin)
            ->post('/dashboard/articles', $this->articlePayload([
                'title' => 'Artikel Dengan Tag',
                'slug' => 'artikel-dengan-tag',
                'tags' => 'Printer, Driver USB, driver-usb, , printer',
            ]))
            ->assertRedirect('/dashboard/articles');

        $article = Article::where('slug', 'artikel-dengan-tag')->firstOrFail();

        $this->assertSame(2, $article->tags()->count());
        $this->assertDatabaseHas('tags', ['slug' => 'printer', 'name' => 'Printer']);
        $this->assertDatabaseHas('tags', ['slug' => 'driver-usb']);
    }

    public function test_updating_article_syncs_replaced_tags(): void
    {
        $article = $this->makeArticle();
        $article->tags()->attach($this->makeTag('Printer Lama'));

        $this->actingAs($this->admin)
            ->put("/dashboard/articles/{$article->id}", $this->articlePayload([
                'tags' => 'jaringan, wifi',
            ]))
            ->assertRedirect('/dashboard/articles');

        $this->assertSame(
            ['jaringan', 'wifi'],
            $article->tags()->orderBy('slug')->pluck('slug')->all()
        );
    }

    public function test_update_without_tags_field_preserves_existing_tags(): void
    {
        $article = $this->makeArticle();
        $article->tags()->attach($this->makeTag('Printer'));

        $this->actingAs($this->admin)
            ->put("/dashboard/articles/{$article->id}", $this->articlePayload())
            ->assertRedirect('/dashboard/articles');

        $this->assertSame(1, $article->tags()->count());
    }

    public function test_submitting_empty_tags_clears_attachments(): void
    {
        $article = $this->makeArticle();
        $article->tags()->attach($this->makeTag('Printer'));

        $this->actingAs($this->admin)
            ->put("/dashboard/articles/{$article->id}", $this->articlePayload(['tags' => '']))
            ->assertRedirect('/dashboard/articles');

        $this->assertSame(0, $article->tags()->count());
    }

    public function test_more_than_eight_tags_is_rejected(): void
    {
        $tags = implode(', ', array_map(fn (int $i) => "tag-{$i}", range(1, 9)));

        $this->actingAs($this->admin)
            ->post('/dashboard/articles', $this->articlePayload([
                'slug' => 'terlalu-banyak-tag',
                'tags' => $tags,
            ]))
            ->assertSessionHasErrors('tags');

        $this->assertDatabaseMissing('articles', ['slug' => 'terlalu-banyak-tag']);
    }

    public function test_tag_longer_than_thirty_characters_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post('/dashboard/articles', $this->articlePayload([
                'slug' => 'tag-terlalu-panjang',
                'tags' => str_repeat('a', 31),
            ]))
            ->assertSessionHasErrors('tags');

        $this->assertDatabaseMissing('articles', ['slug' => 'tag-terlalu-panjang']);
    }

    public function test_search_matches_article_by_tag_name(): void
    {
        $tagged = $this->makeArticle([
            'title' => 'Koneksi Tidak Stabil',
            'slug' => 'koneksi-tidak-stabil',
            'excerpt' => 'Panduan koneksi.',
            'content' => '<p>Hubungi IT.</p>',
        ]);
        $tagged->tags()->attach($this->makeTag('wifi'));

        $this->makeArticle([
            'title' => 'Artikel Tanpa Tag',
            'slug' => 'artikel-tanpa-tag',
            'excerpt' => 'Tidak terkait.',
        ]);

        $draft = $this->makeArticle([
            'title' => 'Artikel Draft Wifi',
            'slug' => 'artikel-draft-wifi',
            'status' => Article::STATUS_DRAFT,
        ]);
        $draft->tags()->attach($this->makeTag('wifi'));

        $this->get('/artikel?q=wifi')
            ->assertOk()
            ->assertSee('Koneksi Tidak Stabil')
            ->assertDontSee('Artikel Tanpa Tag')
            ->assertDontSee('Artikel Draft Wifi');
    }

    public function test_tag_filter_shows_only_published_articles_with_tag(): void
    {
        $tagged = $this->makeArticle([
            'title' => 'Printer Macet Total',
            'slug' => 'printer-macet-total',
        ]);
        $tagged->tags()->attach($this->makeTag('printer'));

        $this->makeArticle([
            'title' => 'Laptop Lemot',
            'slug' => 'laptop-lemot',
            'category_id' => $this->laptop->id,
        ]);

        $draft = $this->makeArticle([
            'title' => 'Printer Draft',
            'slug' => 'printer-draft',
            'status' => Article::STATUS_DRAFT,
        ]);
        $draft->tags()->attach($this->makeTag('printer'));

        $this->get('/artikel?tag=printer')
            ->assertOk()
            ->assertSee('Printer Macet Total')
            ->assertDontSee('Laptop Lemot')
            ->assertDontSee('Printer Draft')
            ->assertViewHas('activeTag', fn (?Tag $tag) => $tag?->slug === 'printer')
            ->assertViewHas('tags', function ($tags) {
                return (int) ($tags->firstWhere('slug', 'printer')?->articles_count) === 1;
            });
    }

    public function test_tag_sidebar_only_lists_tags_with_published_articles(): void
    {
        $published = $this->makeArticle(['slug' => 'artikel-terbit']);
        $published->tags()->attach($this->makeTag('alfa-terbit'));

        $draft = $this->makeArticle(['slug' => 'artikel-draft', 'status' => Article::STATUS_DRAFT]);
        $draft->tags()->attach($this->makeTag('beta-draft'));

        $this->get('/artikel')
            ->assertOk()
            ->assertViewHas('tags', function ($tags) {
                $slugs = $tags->pluck('slug')->all();

                return in_array('alfa-terbit', $slugs, true) && ! in_array('beta-draft', $slugs, true);
            });
    }

    public function test_article_detail_displays_tags_with_filter_links(): void
    {
        $article = $this->makeArticle([
            'title' => 'Artikel Detail Tag',
            'slug' => 'artikel-detail-tag',
        ]);
        $article->tags()->attach($this->makeTag('Jaringan'));

        $this->get('/artikel/artikel-detail-tag')
            ->assertOk()
            ->assertSee('Jaringan')
            ->assertSee(route('articles.index', ['tag' => 'jaringan']), false);
    }

    public function test_related_articles_prioritize_shared_tags(): void
    {
        $main = $this->makeArticle([
            'title' => 'Artikel Utama',
            'slug' => 'artikel-utama',
        ]);
        $wifi = $this->makeTag('wifi');
        $driver = $this->makeTag('driver');
        $main->tags()->attach([$wifi->id, $driver->id]);

        $twoShared = $this->makeArticle([
            'title' => 'Dua Tag Sama',
            'slug' => 'dua-tag-sama',
            'views_count' => 1,
        ]);
        $twoShared->tags()->attach([$wifi->id, $driver->id]);

        $oneShared = $this->makeArticle([
            'title' => 'Satu Tag Sama',
            'slug' => 'satu-tag-sama',
            'views_count' => 1,
        ]);
        $oneShared->tags()->attach($wifi->id);

        $categoryOnly = $this->makeArticle([
            'title' => 'Kategori Sama Tanpa Tag',
            'slug' => 'kategori-sama-tanpa-tag',
            'views_count' => 100,
        ]);

        $this->makeArticle([
            'title' => 'Kategori Lain',
            'slug' => 'kategori-lain',
            'category_id' => $this->laptop->id,
            'views_count' => 500,
        ]);

        $this->get('/artikel/artikel-utama')
            ->assertOk()
            ->assertViewHas('related', function ($related) use ($twoShared, $oneShared, $categoryOnly) {
                return $related->pluck('id')->all() === [$twoShared->id, $oneShared->id, $categoryOnly->id];
            });
    }
}
