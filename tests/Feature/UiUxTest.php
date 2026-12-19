<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UiUxTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Category $category;

    private Article $article;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin', 'username' => 'ADM001', 'email' => 'admin@test.id', 'password' => 'rahasia123', 'role' => 'admin',
        ]);

        $this->category = Category::create([
            'name' => 'Printer', 'slug' => 'printer', 'description' => 'Panduan printer', 'icon' => 'bi-printer',
        ]);

        $this->article = Article::create([
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'title' => 'Cara Mengatasi Paper Jam',
            'slug' => 'cara-mengatasi-paper-jam',
            'excerpt' => 'Panduan paper jam.',
            'content' => '<h2>Persiapan</h2><p>Matikan printer.</p><h3>Langkah</h3><p>Buka penutup.</p>',
            'status' => Article::STATUS_PUBLISHED,
        ]);
    }

    public function test_home_guides_guests_and_uses_a_real_search_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Cari Kendala Yang Anda Alami')
            ->assertSee('action="'.route('articles.index').'"', false)
            ->assertSee('name="q"', false)
            ->assertSee('data-open-ai-chat', false)
            ->assertSee('images/rs-melati.jpg', false)
            ->assertSee('Panduan tersedia')
            ->assertSee('Kategori perangkat')
            ->assertSee('Terbantu mandiri')
            ->assertDontSee('href="'.route('login').'"', false)
            ->assertDontSee('Masuk Staff IT')
            ->assertSee('Alur Praktis')
            ->assertSee('Sudah coba panduan tapi kendala belum selesai?')
            ->assertSee('mailto:'.config('helpdesk.support_email'), false)
            ->assertSee('Tutup pencarian')
            ->assertSee('for="kb-search-input"', false)
            ->assertDontSee('Search documentation')
            ->assertDontSee('Akses Cepat');
    }

    public function test_public_site_does_not_show_login_shortcuts(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('href="'.route('login').'"', false)
            ->assertDontSee('Masuk Staff IT');

        $this->get('/artikel')
            ->assertOk()
            ->assertDontSee('href="'.route('login').'"', false);
    }

    public function test_authenticated_header_keeps_profile_in_user_menu_only(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/')
            ->assertOk();

        $dom = new \DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML($response->getContent());
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);

        $this->assertSame(0, $xpath->query('//nav//a[normalize-space(.)="Akun"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//nav//a[contains(normalize-space(.), "Profil Saya")]')->length);
    }

    public function test_article_list_has_stretched_links_and_mobile_filters(): void
    {
        $this->get('/artikel?q=paper')
            ->assertOk()
            ->assertSee('stretched-link')
            ->assertSee('data-live-search', false)
            ->assertSee('Filter &amp; Kategori', false)
            ->assertSee('data-bs-target="#articleFilters"', false)
            ->assertSee('Cari')
            ->assertSee('Reset');
    }

    public function test_article_detail_has_mobile_toc_and_contact_fallback(): void
    {
        $this->get('/artikel/'.$this->article->slug)
            ->assertOk()
            ->assertSee('Daftar Isi')
            ->assertSee('Cetak Panduan')
            ->assertSee('data-print-article', false)
            ->assertSee('Langkah di atas belum menyelesaikan kendala?')
            ->assertSee('Hubungi '.config('helpdesk.support_phone_label'))
            ->assertSee(route('articles.index', ['category' => $this->category->slug]), false);
    }

    public function test_empty_search_offers_contact_fallback(): void
    {
        $this->get('/artikel?q=tidak-ada-hasil')
            ->assertOk()
            ->assertSee('Panduan belum ditemukan')
            ->assertSee('Hubungi IT ('.config('helpdesk.support_phone_label').')')
            ->assertSee(config('helpdesk.support_phone_link'), false);
    }

    public function test_login_page_has_a_way_back_to_the_public_site(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Kembali ke beranda')
            ->assertSee(route('home'), false);
    }

    public function test_brand_and_contact_content_is_configuration_driven(): void
    {
        config([
            'helpdesk.brand_name' => 'KB Uji',
            'helpdesk.organization' => 'Rumah Sakit Uji',
            'helpdesk.organization_short' => 'RSU',
            'helpdesk.brand_description' => 'Deskripsi knowledge base uji.',
            'helpdesk.office_address' => 'Gedung Uji',
            'helpdesk.office_hours' => 'Jam Layanan Uji',
            'helpdesk.support_phone' => 'Ext. 999',
            'helpdesk.support_phone_link' => 'tel:999',
            'helpdesk.support_phone_label' => 'Ext. 999',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('KB Uji')
            ->assertSee('RSU')
            ->assertSee('Rumah Sakit Uji')
            ->assertSee('Deskripsi knowledge base uji.')
            ->assertSee('Gedung Uji')
            ->assertSee('Jam Layanan Uji')
            ->assertSee('tel:999', false)
            ->assertSee('Hubungi Ext. 999');

        $this->get('/artikel?q=kata-kunci-tidak-ada')
            ->assertOk()
            ->assertSee('tel:999', false)
            ->assertSee('Hubungi IT (Ext. 999)');
    }

    public function test_article_edit_uses_external_image_delete_form(): void
    {
        Storage::fake('public');

        $image = ArticleImage::create([
            'article_id' => $this->article->id,
            'path' => 'articles/'.$this->article->id.'/foto.jpg',
            'caption' => 'Foto printer',
            'position' => 1,
        ]);

        $response = $this->actingAs($this->admin)
            ->get('/dashboard/articles/'.$this->article->id.'/edit')
            ->assertOk()
            ->assertSee('form="delete-image-'.$image->id.'"', false)
            ->assertSee('id="delete-image-'.$image->id.'"', false);

        $dom = new \DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML($response->getContent());
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $form = $xpath->query('//form[@id="delete-image-'.$image->id.'"]')->item(0);

        $this->assertNotNull($form);
        $this->assertSame(0, $xpath->query('//form//form')->length);
    }

    public function test_custom_404_page_renders_friendly_illustration_and_home_button(): void
    {
        $this->get('/alamat-halaman-tidak-ada-404')
            ->assertNotFound()
            ->assertSee('Uppss!!! Alamat yang Anda tuju tidak ditemukan')
            ->assertSee('Mohon periksa kembali URL yang Anda ketikkan atau mohon hubungi administrator.')
            ->assertSee('Kembali ke Beranda')
            ->assertSee('images/404-ufo.jpg', false);
    }
}
