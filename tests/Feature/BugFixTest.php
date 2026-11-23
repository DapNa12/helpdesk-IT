<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\ArticleRating;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BugFixTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    private User $otherStaff;

    private Category $printer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Satu', 'username' => 'ADM001', 'email' => 'admin@test.id', 'password' => 'rahasia123', 'role' => 'admin',
        ]);
        $this->staff = User::create([
            'name' => 'Dewi Staff', 'username' => 'IT001', 'email' => 'dewi@test.id', 'password' => 'rahasia123', 'role' => 'staff',
        ]);
        $this->otherStaff = User::create([
            'name' => 'Budi Staff', 'username' => 'IT002', 'email' => 'budi@test.id', 'password' => 'rahasia123', 'role' => 'staff',
        ]);
        $this->printer = Category::create([
            'name' => 'Printer', 'slug' => 'printer', 'description' => 'Test', 'icon' => 'bi-printer',
        ]);
    }

    private function makeArticle(array $attributes = []): Article
    {
        return Article::create(array_merge([
            'category_id' => $this->printer->id,
            'user_id' => $this->staff->id,
            'title' => 'Artikel Uji',
            'slug' => 'artikel-uji',
            'content' => '<p>Isi artikel.</p>',
            'status' => Article::STATUS_PUBLISHED,
        ], $attributes));
    }

    public function test_user_search_respects_role_filter(): void
    {
        $this->actingAs($this->admin)
            ->get('/dashboard/users?q=Staff&role=staff')
            ->assertOk()
            ->assertSee('Dewi Staff')
            ->assertSee('Budi Staff');

        $this->actingAs($this->admin)
            ->get('/dashboard/users?q=Staff&role=admin')
            ->assertOk()
            ->assertDontSee('Dewi Staff')
            ->assertDontSee('Budi Staff');

        $this->actingAs($this->admin)
            ->get('/dashboard/users?q=Dewi&role=staff')
            ->assertOk()
            ->assertSee('Dewi Staff')
            ->assertDontSee('Budi Staff');
    }

    public function test_category_can_be_created_with_explicit_slug(): void
    {
        $this->actingAs($this->admin)->post('/dashboard/categories', [
            'name' => 'Jaringan Wifi',
            'slug' => 'jaringan-wifi',
            'description' => 'Perangkat jaringan',
            'icon' => 'bi-wifi',
        ])->assertRedirect('/dashboard/categories');

        $this->assertDatabaseHas('categories', ['slug' => 'jaringan-wifi']);
    }

    public function test_duplicate_category_slug_is_rejected_on_create_and_update(): void
    {
        Category::create([
            'name' => 'Jaringan', 'slug' => 'jaringan', 'description' => null, 'icon' => 'bi-wifi',
        ]);

        $this->actingAs($this->admin)->post('/dashboard/categories', [
            'name' => 'Jaringan Baru',
            'slug' => 'jaringan',
            'icon' => 'bi-wifi',
        ])->assertSessionHasErrors('slug');

        $this->assertDatabaseMissing('categories', ['name' => 'Jaringan Baru']);

        $category = Category::create([
            'name' => 'Komputer', 'slug' => 'komputer', 'description' => null, 'icon' => 'bi-pc-display',
        ]);

        $this->actingAs($this->admin)->put("/dashboard/categories/{$category->id}", [
            'name' => 'Komputer',
            'slug' => 'jaringan',
            'icon' => 'bi-pc-display',
        ])->assertSessionHasErrors('slug');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'komputer']);
    }

    public function test_category_slug_can_be_updated_to_a_unique_value(): void
    {
        $category = Category::create([
            'name' => 'Jaringan Lama', 'slug' => 'jaringan-lama', 'description' => null, 'icon' => 'bi-wifi',
        ]);

        $this->actingAs($this->admin)->put("/dashboard/categories/{$category->id}", [
            'name' => 'Jaringan Lama',
            'slug' => 'perangkat-jaringan',
            'icon' => 'bi-wifi',
        ])->assertRedirect('/dashboard/categories');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'perangkat-jaringan']);
    }

    public function test_unknown_category_icon_is_rejected(): void
    {
        $this->actingAs($this->admin)->post('/dashboard/categories', [
            'name' => 'Kategori Aneh',
            'icon' => 'bi-icon-tidak-ada',
        ])->assertSessionHasErrors('icon');

        $this->assertDatabaseMissing('categories', ['name' => 'Kategori Aneh']);
    }

    public function test_public_category_counts_exclude_drafts(): void
    {
        $this->makeArticle(['slug' => 'terbit', 'title' => 'Artikel Terbit']);
        $this->makeArticle(['slug' => 'draft', 'title' => 'Artikel Draft', 'status' => Article::STATUS_DRAFT]);

        $this->get('/artikel')->assertOk()->assertViewHas('categories', function ($categories) {
            return (int) $categories->firstWhere('slug', 'printer')->articles_count === 1;
        });
    }

    public function test_dashboard_article_list_links_only_published_articles(): void
    {
        $this->makeArticle(['slug' => 'artikel-terbit', 'title' => 'Artikel Terbit']);
        $this->makeArticle(['slug' => 'artikel-draft', 'title' => 'Artikel Draft', 'status' => Article::STATUS_DRAFT]);

        $this->actingAs($this->admin)
            ->get('/dashboard/articles')
            ->assertOk()
            ->assertSee(route('articles.show', 'artikel-terbit'), false)
            ->assertDontSee(route('articles.show', 'artikel-draft'), false);
    }

    public function test_rating_report_lists_only_rated_articles_and_hides_draft_links(): void
    {
        $published = $this->makeArticle(['slug' => 'rating-terbit', 'title' => 'Artikel Rating Terbit']);
        $draft = $this->makeArticle(['slug' => 'rating-draft', 'title' => 'Artikel Rating Draft', 'status' => Article::STATUS_DRAFT]);
        $this->makeArticle(['slug' => 'tanpa-rating', 'title' => 'Artikel Tanpa Rating']);

        foreach ([$published, $draft] as $article) {
            ArticleRating::create([
                'article_id' => $article->id,
                'session_id' => 'sesi-'.$article->id,
                'helpful' => true,
            ]);
        }

        $this->actingAs($this->admin)
            ->get('/dashboard/laporan-rating')
            ->assertOk()
            ->assertSee('Artikel Rating Terbit')
            ->assertSee('Artikel Rating Draft')
            ->assertDontSee('Artikel Tanpa Rating')
            ->assertSee(route('articles.show', 'rating-terbit'), false)
            ->assertDontSee(route('articles.show', 'rating-draft'), false);
    }

    public function test_admin_cannot_change_own_role(): void
    {
        $this->actingAs($this->admin)->put("/dashboard/users/{$this->admin->id}", [
            'name' => $this->admin->name,
            'username' => $this->admin->username,
            'email' => $this->admin->email,
            'role' => 'staff',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id, 'role' => 'admin']);
    }

    public function test_login_username_is_case_insensitive(): void
    {
        $this->post('/login', ['identity' => 'it001', 'password' => 'rahasia123'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($this->staff);
    }

    public function test_login_throttle_normalizes_username_case(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->post('/login', ['identity' => 'adm001', 'password' => 'password-salah'])
                ->assertSessionHasErrors('identity');
        }

        $this->post('/login', ['identity' => 'ADM001', 'password' => 'password-salah'])
            ->assertStatus(429);
    }

    public function test_deleting_user_cleans_images_of_trashed_articles(): void
    {
        Storage::fake('public');

        $article = $this->makeArticle([
            'user_id' => $this->otherStaff->id,
            'slug' => 'artikel-terhapus',
            'title' => 'Artikel Terhapus',
        ]);

        $path = 'articles/'.$article->id.'/foto.jpg';
        Storage::disk('public')->put($path, 'isi-gambar');

        ArticleImage::create([
            'article_id' => $article->id,
            'path' => $path,
            'caption' => null,
            'position' => 1,
        ]);

        $article->delete();

        $this->actingAs($this->admin)
            ->delete("/dashboard/users/{$this->otherStaff->id}")
            ->assertRedirect('/dashboard/users');

        Storage::disk('public')->assertMissing($path);
        $this->assertDatabaseMissing('users', ['id' => $this->otherStaff->id]);
    }

    public function test_staff_cannot_modify_other_staff_article(): void
    {
        $article = $this->makeArticle([
            'user_id' => $this->otherStaff->id,
            'slug' => 'artikel-milik-budi',
            'title' => 'Artikel Milik Budi',
        ]);

        $this->actingAs($this->staff)
            ->get("/dashboard/articles/{$article->id}/edit")
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->patch("/dashboard/articles/{$article->id}/status")
            ->assertForbidden();

        $this->assertDatabaseHas('articles', ['id' => $article->id, 'status' => Article::STATUS_PUBLISHED]);
    }
}
