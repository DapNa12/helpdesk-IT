<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardUxTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Article $published;

    private Article $draft;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin', 'username' => 'ADM001', 'email' => 'admin@test.id', 'password' => 'rahasia123', 'role' => 'admin',
        ]);

        $category = Category::create([
            'name' => 'Printer', 'slug' => 'printer', 'description' => 'Panduan printer', 'icon' => 'bi-printer',
        ]);

        $this->published = $this->createArticle($category, 'Cara Mengatasi Paper Jam', Article::STATUS_PUBLISHED);
        $this->draft = $this->createArticle($category, 'Draft Panduan Printer', Article::STATUS_DRAFT);
    }

    public function test_dashboard_stats_link_to_their_reports(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertOk();

        $xpath = $this->xpath($response->getContent());
        $links = $xpath->query('//a[contains(concat(" ", normalize-space(@class), " "), " stat-card-link ")]');

        $this->assertCount(4, $links);

        $hrefs = [];

        foreach ($links as $link) {
            $hrefs[] = $link->getAttribute('href');
        }

        $this->assertSame([
            route('dashboard.articles.index'),
            route('dashboard.articles.index'),
            route('dashboard.ratings'),
            route('dashboard.ratings'),
        ], $hrefs);
    }

    public function test_dashboard_sidebar_toggle_is_visible_and_accessible(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertOk();

        $xpath = $this->xpath($response->getContent());
        $toggle = $xpath->query('//button[@id="sidebarToggle"]')->item(0);

        $this->assertNotNull($toggle);
        $this->assertStringContainsString('sidebar-brand-toggle', $toggle->getAttribute('class'));
        $this->assertSame('sidebarMain', $toggle->getAttribute('aria-controls'));
        $this->assertSame('true', $toggle->getAttribute('aria-expanded'));
        $this->assertSame('Ciutkan sidebar', $toggle->getAttribute('aria-label'));
        $this->assertSame('', $toggle->getAttribute('title'));
        $this->assertSame(0, $xpath->query('//button[@id="sidebarToggle"]//*[@data-lucide="chevron-left"]')->length);
        $this->assertSame(0, $xpath->query('//button[@id="sidebarToggle"]//*[contains(@class, "sidebar-brand-chevron")]')->length);
        $this->assertSame(1, $xpath->query('//button[@id="sidebarToggle"]//*[contains(@class, "sidebar-brand-text") and normalize-space()="KB IT RS Melati"]')->length);
        $this->assertSame(1, $xpath->query('//div[contains(concat(" ", normalize-space(@class), " "), " sidebar-header ")]//button[@id="sidebarToggle"]')->length);
        $this->assertSame(0, $xpath->query('//aside[@id="sidebarMain"]//nav//button[@id="sidebarToggle"]')->length);
        $this->assertSame(1, $xpath->query('//button[@data-bs-toggle="offcanvas" and @data-bs-target="#mobileSidebarOffcanvas" and @aria-controls="mobileSidebarOffcanvas" and @aria-label="Buka menu dashboard"]')->length);
        $this->assertSame(1, $xpath->query('//div[@id="mobileSidebarOffcanvas" and contains(concat(" ", normalize-space(@class), " "), " offcanvas ")]')->length);
        $this->assertSame(0, $xpath->query('//aside[@id="sidebarMain"]//a[normalize-space(.)="Lihat Website"]')->length);
        $this->assertSame(0, $xpath->query('//div[@id="mobileSidebarOffcanvas"]//a[normalize-space(.)="Lihat Website"]')->length);
    }

    public function test_article_form_has_sticky_save_and_unsaved_guard(): void
    {
        $this->actingAs($this->admin)
            ->get(route('dashboard.articles.edit', $this->published))
            ->assertOk()
            ->assertSee('id="article-form"', false)
            ->assertSee('data-article-form', false)
            ->assertSee('class="article-form"', false)
            ->assertSee('article-form-sidebar', false)
            ->assertSee('article-save-bar d-lg-none', false)
            ->assertSee('form="article-form"', false)
            ->assertSee('data-unsaved-indicator', false)
            ->assertSee('Perubahan belum disimpan.');
    }

    public function test_status_toggle_confirms_before_unpublishing(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('dashboard.articles.index'))
            ->assertOk();

        $xpath = $this->xpath($response->getContent());
        $publishedForm = $xpath->query('//form[@action="'.route('dashboard.articles.toggle-status', $this->published).'"]')->item(0);
        $draftForm = $xpath->query('//form[@action="'.route('dashboard.articles.toggle-status', $this->draft).'"]')->item(0);

        $this->assertNotNull($publishedForm);
        $this->assertNotNull($draftForm);
        $this->assertStringContainsString('Ubah artikel ini menjadi draft?', $publishedForm->getAttribute('onsubmit'));
        $this->assertSame('', $draftForm->getAttribute('onsubmit'));
    }

    private function createArticle(Category $category, string $title, string $status): Article
    {
        return Article::create([
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'title' => $title,
            'excerpt' => 'Ringkasan '.$title,
            'content' => '<p>Langkah troubleshooting.</p>',
            'status' => $status,
        ]);
    }

    private function xpath(string $html): \DOMXPath
    {
        $dom = new \DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        libxml_clear_errors();

        return new \DOMXPath($dom);
    }
}
