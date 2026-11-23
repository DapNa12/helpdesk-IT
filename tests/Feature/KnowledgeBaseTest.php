<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleRating;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KnowledgeBaseTest extends TestCase
{
    use RefreshDatabase;

    private array $categories = [];

    private array $users = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->users['admin'] = User::create([
            'name' => 'Admin', 'username' => 'ADM001', 'email' => 'admin@test.id', 'password' => '123456', 'role' => 'admin',
        ]);
        $this->users['staff'] = User::create([
            'name' => 'Staff', 'username' => 'IT001', 'email' => 'staff@test.id', 'password' => '123456', 'role' => 'staff',
        ]);

        foreach (['printer', 'komputer-pc'] as $slug) {
            $this->categories[$slug] = Category::create([
                'name' => ucfirst($slug), 'slug' => $slug, 'description' => 'Test', 'icon' => 'bi-printer',
            ]);
        }

        $article = Article::create([
            'category_id' => $this->categories['printer']->id,
            'user_id' => $this->users['staff']->id,
            'title' => 'Cara Mengatasi Paper Jam',
            'excerpt' => 'Panduan paper jam',
            'content' => '<p>Langkah pertama matikan printer.</p>',
            'status' => Article::STATUS_PUBLISHED,
            'views_count' => 10,
        ]);

        ArticleRating::create([
            'article_id' => $article->id,
            'session_id' => 'seeded-session',
            'helpful' => true,
        ]);
    }

    public function test_public_pages_load(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/artikel')->assertStatus(200);
        $this->get('/artikel?q=printer')->assertStatus(200);
        $this->get('/artikel?category=printer')->assertStatus(200);
    }

    public function test_article_detail_and_search(): void
    {
        $this->get('/artikel/cara-mengatasi-paper-jam')->assertStatus(200)->assertSee('Paper Jam');
        $this->get('/artikel?q=paper')->assertSee('Cara Mengatasi Paper Jam');
        $this->get('/artikel?category=komputer-pc')->assertDontSee('Cara Mengatasi Paper Jam');
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_guest_can_rate_article_without_login(): void
    {
        $article = Article::first();

        $this->post("/artikel/{$article->id}/rating", ['helpful' => true])->assertRedirect();

        $this->assertDatabaseHas('article_ratings', [
            'article_id' => $article->id,
            'helpful' => 1,
            'user_id' => null,
        ]);
        $this->assertNotNull($article->ratings()->whereNotNull('session_id')->first());
    }

    public function test_guest_cannot_rate_same_article_twice(): void
    {
        $article = Article::first();
        $before = $article->ratings()->count();

        $this->post("/artikel/{$article->id}/rating", ['helpful' => true])->assertRedirect();
        $this->post("/artikel/{$article->id}/rating", ['helpful' => false])->assertRedirect();

        $this->assertSame($before + 1, $article->ratings()->count());
    }

    public function test_staff_can_access_dashboard_and_articles(): void
    {
        $this->actingAs($this->users['staff'])->get('/dashboard')->assertStatus(200);
        $this->actingAs($this->users['staff'])->get('/dashboard/articles')->assertStatus(200);
        $this->actingAs($this->users['staff'])->get('/dashboard/articles/create')->assertStatus(200);
        $this->actingAs($this->users['staff'])->get('/dashboard/laporan-rating')->assertStatus(200);
    }

    public function test_admin_can_access_all_dashboard_area(): void
    {
        $this->actingAs($this->users['admin'])->get('/dashboard')->assertStatus(200);
        $this->actingAs($this->users['admin'])->get('/dashboard/categories')->assertStatus(200);
        $this->actingAs($this->users['admin'])->get('/dashboard/users')->assertStatus(200);
    }

    public function test_staff_cannot_access_user_management(): void
    {
        $this->actingAs($this->users['staff'])->get('/dashboard/users')->assertForbidden();
        $this->actingAs($this->users['staff'])->get('/dashboard/categories')->assertForbidden();
    }

    public function test_login_logout_flow(): void
    {
        $this->post('/login', ['identity' => 'IT001', 'password' => '123456'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_can_login_with_email(): void
    {
        $this->post('/login', ['identity' => 'staff@test.id', 'password' => '123456'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $this->post('/login', ['identity' => 'IT001', 'password' => 'salah123'])
            ->assertSessionHasErrors('identity');
        $this->assertGuest();
    }

    public function test_admin_can_create_article(): void
    {
        $response = $this->actingAs($this->users['admin'])->post('/dashboard/articles', [
            'category_id' => $this->categories['printer']->id,
            'title' => 'Printer Ngeprint Barengan',
            'content' => '<p>Solusinya adalah antrikan print.</p>',
            'status' => 'published',
        ]);

        $response->assertRedirect('/dashboard/articles');
        $this->assertDatabaseHas('articles', ['title' => 'Printer Ngeprint Barengan']);
    }

    public function test_admin_can_create_user_with_username(): void
    {
        $this->actingAs($this->users['admin'])->post('/dashboard/users', [
            'name' => 'Dewi Lestari',
            'username' => 'it003',
            'email' => 'dewi@test.id',
            'password' => 'rahasia123',
            'role' => 'staff',
        ])->assertRedirect('/dashboard/users');

        $this->assertDatabaseHas('users', ['username' => 'IT003', 'role' => 'staff']);
    }

    public function test_admin_can_manage_categories(): void
    {
        $response = $this->actingAs($this->users['admin'])->post('/dashboard/categories', [
            'name' => 'CCTV', 'description' => 'Perangkat keamanan', 'icon' => 'bi-camera',
        ]);

        $response->assertRedirect('/dashboard/categories');
        $this->assertDatabaseHas('categories', ['name' => 'CCTV', 'slug' => 'cctv']);
    }

    public function test_admin_can_rate_and_article_view_increments(): void
    {
        $article = Article::first();
        $before = $article->views_count;

        $this->actingAs($this->users['admin'])->get("/artikel/{$article->slug}")->assertStatus(200);

        $this->assertDatabaseHas('articles', ['id' => $article->id, 'views_count' => $before + 1]);
    }

    public function test_admin_can_upload_article_image(): void
    {
        Storage::fake('public');

        $this->actingAs($this->users['admin'])->post('/dashboard/articles', [
            'category_id' => $this->categories['printer']->id,
            'title' => 'Cara Bersihkan Head Printer',
            'content' => '<p>Langkah membersihkan head.</p>',
            'status' => 'published',
            'images' => [UploadedFile::fake()->image('printer.jpg', 400, 300)],
            'captions' => ['Gambar bagian head'],
        ])->assertRedirect('/dashboard/articles');

        $article = Article::where('title', 'Cara Bersihkan Head Printer')->first();
        $this->assertNotNull($article);
        $this->assertCount(1, $article->images);
        $this->assertSame('Gambar bagian head', $article->images->first()->caption);
    }
}
