<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiChatTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    private Category $printerCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::create([
            'name' => 'Staff IT',
            'username' => 'IT001',
            'email' => 'staff@test.id',
            'password' => 'rahasia123',
            'role' => 'staff',
        ]);

        $this->printerCategory = Category::create([
            'name' => 'Printer',
            'slug' => 'printer',
            'description' => 'Panduan printer',
            'icon' => 'bi-printer',
        ]);
    }

    public function test_public_pages_render_ai_chat_widget(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="aiChatWidget"', false)
            ->assertSee('data-endpoint="/api/ai-chat"', false)
            ->assertSee('id="aiChatCameraBtn"', false)
            ->assertSee('id="aiChatCameraModal"', false)
            ->assertSee('capture="environment"', false)
            ->assertSee('id="aiChatAttachBtn"', false)
            ->assertSee('id="aiChatFileInput"', false)
            ->assertSee('Tanya Asisten IT');
    }

    public function test_ai_chat_validates_message_and_history(): void
    {
        $this->postJson(route('ai.chat'), ['message' => 'a'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');

        $this->postJson(route('ai.chat'), [
            'message' => 'Printer kasir macet',
            'history' => [
                ['role' => 'system', 'text' => 'Injected'],
            ],
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('history.0.role');
    }

    public function test_ai_chat_queries_gemini_with_published_kb_context_only(): void
    {
        $published = Article::create([
            'category_id' => $this->printerCategory->id,
            'user_id' => $this->staff->id,
            'title' => 'Printer Kasir Thermal Macet',
            'slug' => 'printer-kasir-thermal-macet',
            'excerpt' => 'Panduan mengatasi kertas thermal macet.',
            'content' => '<p>Periksa posisi kertas thermal dan auto-cutter.</p>',
            'status' => Article::STATUS_PUBLISHED,
            'views_count' => 120,
        ]);
        $tag = Tag::create(['name' => 'thermal', 'slug' => 'thermal']);
        $published->tags()->attach($tag);

        Article::create([
            'category_id' => $this->printerCategory->id,
            'user_id' => $this->staff->id,
            'title' => 'Draft Rahasia Printer Thermal',
            'slug' => 'draft-rahasia-printer-thermal',
            'excerpt' => 'Draft belum rilis.',
            'content' => '<p>Konten internal draft.</p>',
            'status' => Article::STATUS_DRAFT,
        ]);

        config()->set('services.gemini.api_key', 'test-gemini-key');
        config()->set('services.gemini.model', 'gemini-2.5-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => "1. Cek posisi kertas thermal agar tidak terbalik.\n2. Periksa auto-cutter printer."],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('ai.chat'), [
            'message' => 'Kenapa printer thermal kasir saya macet?',
            'history' => [
                ['role' => 'user', 'text' => 'Halo'],
                ['role' => 'model', 'text' => 'Halo, ada kendala IT apa?'],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('source', 'gemini')
            ->assertJsonPath('articles.0.title', 'Printer Kasir Thermal Macet')
            ->assertJsonPath('articles.0.url', route('articles.show', $published->slug))
            ->assertJsonCount(1, 'articles');

        $this->assertStringContainsString('posisi kertas thermal', $response->json('reply'));

        Http::assertSent(function (ClientRequest $request) {
            $body = $request->data();
            $lastContent = end($body['contents']);
            $promptText = $lastContent['parts'][0]['text'] ?? '';
            $systemText = $body['systemInstruction']['parts'][0]['text'] ?? '';

            return $request->hasHeader('x-goog-api-key', 'test-gemini-key')
                && str_contains($request->url(), 'gemini-2.5-flash:generateContent')
                && str_contains($systemText, 'HANYA boleh menjawab pertanyaan seputar perbaikan')
                && str_contains($promptText, 'Printer Kasir Thermal Macet')
                && ! str_contains($promptText, 'Draft Rahasia Printer Thermal');
        });
    }

    public function test_ai_chat_falls_back_gracefully_when_api_key_is_missing(): void
    {
        Article::create([
            'category_id' => $this->printerCategory->id,
            'user_id' => $this->staff->id,
            'title' => 'Kalibrasi Printer Barcode Farmasi',
            'slug' => 'kalibrasi-printer-barcode-farmasi',
            'excerpt' => 'Cara kalibrasi sensor label barcode.',
            'content' => '<p>Tekan tombol feed 3 detik.</p>',
            'status' => Article::STATUS_PUBLISHED,
        ]);

        config()->set('services.gemini.api_key', '');

        $response = $this->postJson(route('ai.chat'), [
            'message' => 'Barcode farmasi miring saat dicetak',
        ]);

        $response->assertOk()
            ->assertJsonPath('source', 'fallback')
            ->assertJsonPath('articles.0.title', 'Kalibrasi Printer Barcode Farmasi');

        $this->assertStringContainsString(config('helpdesk.support_phone'), $response->json('reply'));
    }

    public function test_ai_chat_falls_back_from_ai_studio_to_aiplatform_for_aq_keys(): void
    {
        config()->set('services.gemini.api_key', 'AQ.FakeExpressModeKey123');
        config()->set('services.gemini.base_url', null);
        config()->set('services.gemini.model', 'gemini-2.5-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response(['error' => ['code' => 403]], 403),
            'https://aiplatform.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Silakan restart printer Anda terlebih dahulu.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->postJson(route('ai.chat'), [
            'message' => 'Printer tidak bisa mencetak',
        ])
            ->assertOk()
            ->assertJsonPath('source', 'gemini')
            ->assertJsonPath('reply', 'Silakan restart printer Anda terlebih dahulu.');

        Http::assertSent(fn (ClientRequest $request) => $request->hasHeader('x-goog-api-key', 'AQ.FakeExpressModeKey123')
            && $request->url() === 'https://aiplatform.googleapis.com/v1/publishers/google/models/gemini-2.5-flash:generateContent');
    }

    public function test_ai_chat_falls_back_when_gemini_returns_error(): void
    {
        Article::create([
            'category_id' => $this->printerCategory->id,
            'user_id' => $this->staff->id,
            'title' => 'Mengatasi Paper Jam',
            'slug' => 'mengatasi-paper-jam',
            'excerpt' => 'Langkah keluarkan kertas tersangkut.',
            'content' => '<p>Matikan printer sebelum menarik kertas.</p>',
            'status' => Article::STATUS_PUBLISHED,
        ]);

        config()->set('services.gemini.api_key', 'test-gemini-key');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response(['error' => ['message' => 'Quota exceeded']], 500),
        ]);

        $this->postJson(route('ai.chat'), [
            'message' => 'Printer mengalami paper jam',
        ])
            ->assertOk()
            ->assertJsonPath('source', 'fallback')
            ->assertJsonPath('articles.0.title', 'Mengatasi Paper Jam');
    }

    public function test_ai_chat_retries_once_on_transient_503_spike(): void
    {
        config()->set('services.gemini.api_key', 'test-gemini-key');
        config()->set('services.gemini.base_url', null);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::sequence()
                ->push(['error' => ['code' => 503, 'status' => 'UNAVAILABLE']], 503)
                ->push([
                    'candidates' => [
                        [
                            'content' => [
                                'parts' => [
                                    ['text' => '1. Cek volume dan output speaker laptop.'],
                                ],
                            ],
                        ],
                    ],
                ], 200),
        ]);

        $this->postJson(route('ai.chat'), [
            'message' => 'Audio Zoom tidak keluar',
        ])
            ->assertOk()
            ->assertJsonPath('source', 'gemini')
            ->assertJsonPath('reply', '1. Cek volume dan output speaker laptop.');
    }

    public function test_ai_chat_is_rate_limited(): void
    {
        config()->set('services.gemini.api_key', '');

        for ($i = 0; $i < 15; $i++) {
            $this->postJson(route('ai.chat'), [
                'message' => 'Printer bermasalah',
            ])->assertOk();
        }

        $this->postJson(route('ai.chat'), [
            'message' => 'Printer bermasalah',
        ])->assertStatus(429);
    }

    public function test_ai_chat_accepts_photo_only_and_sends_inline_data_to_gemini(): void
    {
        $article = Article::create([
            'category_id' => $this->printerCategory->id,
            'user_id' => $this->staff->id,
            'title' => 'Printer Kasir Thermal Macet',
            'slug' => 'printer-kasir-thermal-macet',
            'excerpt' => 'Panduan kertas thermal kasir macet.',
            'content' => '<p>Periksa posisi kertas thermal.</p>',
            'status' => Article::STATUS_PUBLISHED,
        ]);

        config()->set('services.gemini.api_key', 'test-gemini-key');
        config()->set('services.gemini.base_url', null);

        $tinyPngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Dari foto terlihat kertas printer kasir thermal macet. Silakan cek posisi roll kertas.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('ai.chat'), [
            'message' => '',
            'image' => [
                'mime_type' => 'image/png',
                'data' => $tinyPngBase64,
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('source', 'gemini')
            ->assertJsonPath('articles.0.title', $article->title);

        Http::assertSent(function (ClientRequest $request) use ($tinyPngBase64) {
            $body = $request->data();
            $lastContent = end($body['contents']);
            $firstPart = $lastContent['parts'][0] ?? [];

            return ($firstPart['inlineData']['mimeType'] ?? '') === 'image/png'
                && ($firstPart['inlineData']['data'] ?? '') === $tinyPngBase64;
        });
    }

    public function test_ai_chat_rejects_corrupt_image_payload(): void
    {
        $this->postJson(route('ai.chat'), [
            'message' => 'Tolong cek foto ini',
            'image' => [
                'mime_type' => 'image/jpeg',
                'data' => base64_encode('bukan-file-gambar-asli'),
            ],
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('image');
    }
}
