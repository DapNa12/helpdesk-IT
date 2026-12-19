<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin', 'username' => 'ADM001', 'email' => 'admin@test.id', 'password' => 'rahasia123', 'role' => 'admin',
        ]);

        $this->category = Category::create([
            'name' => 'Printer', 'slug' => 'printer', 'description' => 'Test', 'icon' => 'bi-printer',
        ]);
    }

    public function test_login_is_rate_limited(): void
    {
        $payload = ['identity' => 'ADM001', 'password' => 'password-salah'];

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->post('/login', $payload)->assertSessionHasErrors('identity');
        }

        $this->post('/login', $payload)->assertStatus(429);
    }

    public function test_new_password_must_be_at_least_eight_characters(): void
    {
        $this->actingAs($this->admin)->post('/dashboard/users', [
            'name' => 'Staf Baru',
            'username' => 'IT009',
            'email' => 'staf9@test.id',
            'password' => 'pendek7',
            'role' => 'staff',
        ])->assertSessionHasErrors('password');
    }

    public function test_article_content_is_sanitized_before_saving(): void
    {
        $this->actingAs($this->admin)->post('/dashboard/articles', [
            'category_id' => $this->category->id,
            'title' => 'Uji Sanitasi Konten',
            'content' => '<p>Langkah aman</p><script>alert("xss")</script><img src="x" onerror="alert(1)"><h3>Sub Judul</h3>',
            'status' => 'published',
        ])->assertRedirect('/dashboard/articles');

        $article = Article::where('title', 'Uji Sanitasi Konten')->firstOrFail();

        $this->assertStringNotContainsString('<script', $article->content);
        $this->assertStringNotContainsString('onerror', $article->content);
        $this->assertStringContainsString('Langkah aman', $article->content);
        $this->assertStringContainsString('<h3>Sub Judul</h3>', $article->content);
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');
    }

    public function test_sitemap_lists_only_published_articles(): void
    {
        Article::create([
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'title' => 'Artikel Publik',
            'slug' => 'artikel-publik',
            'content' => '<p>Isi</p>',
            'status' => Article::STATUS_PUBLISHED,
        ]);

        Article::create([
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'title' => 'Artikel Draft',
            'slug' => 'artikel-draft',
            'content' => '<p>Isi</p>',
            'status' => Article::STATUS_DRAFT,
        ]);

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('artikel-publik')
            ->assertDontSee('artikel-draft');
    }

    public function test_article_page_exposes_seo_metadata(): void
    {
        $article = Article::create([
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'title' => 'Panduan SEO Artikel',
            'slug' => 'panduan-seo-artikel',
            'excerpt' => 'Ringkasan panduan SEO untuk halaman artikel.',
            'content' => '<p>Isi panduan.</p>',
            'status' => Article::STATUS_PUBLISHED,
        ]);

        $this->get('/artikel/'.$article->slug)
            ->assertStatus(200)
            ->assertSee('name="description"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee(route('articles.show', $article->slug), false);
    }
}
