<?php

namespace Tests\Feature;

use App\Models\AiGeneration;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AiDesignerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_ai_designer_gracefully_disables_when_api_key_is_missing(): void
    {
        config(['services.gemini.api_key' => '']);

        $response = $this->get('/yapay-zeka-ile-tasarla');
        $response->assertStatus(200)
            ->assertSee('Yapay Zekâ Tasarım Stüdyosu Şu Anda Aktif Değil');

        $product = Product::active()->firstOrFail();
        $file = UploadedFile::fake()->image('kitchen.jpg', 800, 600);

        $this->postJson('/yapay-zeka-ile-tasarla/olustur', [
            'product_id' => $product->id,
            'kitchen_image' => $file,
        ])->assertStatus(503);
    }

    public function test_ai_designer_uses_live_catalog_and_never_leaks_api_key(): void
    {
        $secretKey = 'AIzaSyTEST_SECRET_KEY_MUST_NOT_LEAK';
        config(['services.gemini.api_key' => $secretKey]);

        $product = Product::active()->firstOrFail();
        $response = $this->get('/yapay-zeka-ile-tasarla');

        $response->assertStatus(200)
            ->assertSee($product->name)
            ->assertDontSee($secretKey);

        // Pasif yapılan taş dinamik olarak gizlenmeli
        $product->update(['is_active' => false]);
        $this->get('/yapay-zeka-ile-tasarla')->assertDontSee($product->name);
    }

    public function test_ai_generation_flow_with_mocked_gemini_and_daily_limits(): void
    {
        Storage::fake('local');
        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.image_model' => 'gemini-3.1-flash-lite-image',
        ]);

        // Geçerli küçük 1x1 PNG baytları
        $samplePngBase64 = base64_encode($this->createValidPngBytes(64, 48));

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'inlineData' => [
                                'mimeType' => 'image/png',
                                'data' => $samplePngBase64,
                            ],
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $product = Product::active()->firstOrFail();
        $kitchenFile = UploadedFile::fake()->image('mutfak.jpg', 640, 480);
        $maskDataUri = 'data:image/png;base64,' . $samplePngBase64;

        // 1. üretim (başarılı + maske ile)
        $res1 = $this->postJson('/yapay-zeka-ile-tasarla/olustur', [
            'product_id' => $product->id,
            'kitchen_image' => $kitchenFile,
            'mask_data' => $maskDataUri,
        ]);

        $res1->assertStatus(200)
            ->assertJson(['ok' => true])
            ->assertJsonPath('limits.user_remaining', 2);

        $gen = AiGeneration::firstOrFail();
        $this->assertEquals('success', $gen->status);
        $this->assertTrue($gen->has_mask);
        $this->assertEquals('gemini-3.1-flash-lite-image', $gen->model_used);
        Storage::disk('local')->assertExists($gen->original_image_path);
        Storage::disk('local')->assertExists($gen->generated_image_path);

        Http::assertSent(function ($request) {
            $body = $request->data();
            $parts = $body['contents'][0]['parts'];
            return $body['generationConfig']['imageConfig']['aspectRatio'] === '4:3'
                && count(array_filter($parts, fn ($part) => isset($part['inlineData']))) === 2; // photo + mask, never the catalog cover
        });

        // İmzalı indirme bağlantısı çalışır, imzasız farklı oturumda 403 döner
        $this->withCookie(config('session.cookie'), $gen->session_id);
        $this->get($res1->json('download_url'))->assertStatus(200);
        $this->get($res1->json('original_url'))->assertStatus(200)->assertHeader('Content-Type', 'image/jpeg');
        $this->get($res1->json('generated_url'))->assertStatus(200)->assertHeader('Content-Type', 'image/png');
        $this->get('/yapay-zeka-ile-tasarla/gorsel/' . $gen->id . '/sonra')->assertStatus(403);
        $this->get('/yapay-zeka-ile-tasarla/indir/' . $gen->id)->assertStatus(403);

        // 2. ve 3. üretim upload_token ile farklı taş denenerek yapılabilir
        $token = $res1->json('upload_token');
        $this->postJson('/yapay-zeka-ile-tasarla/olustur', [
            'product_id' => $product->id,
            'upload_token' => $token,
        ])->assertStatus(200)->assertJsonPath('limits.user_remaining', 1);

        $this->postJson('/yapay-zeka-ile-tasarla/olustur', [
            'product_id' => $product->id,
            'upload_token' => $token,
        ])->assertStatus(200)->assertJsonPath('limits.user_remaining', 0);

        // 4. üretim günlük kullanıcı limitinden (3) dolayı engellenmeli
        $this->postJson('/yapay-zeka-ile-tasarla/olustur', [
            'product_id' => $product->id,
            'upload_token' => $token,
        ])->assertStatus(429);
    }

    public function test_duplicate_pending_request_is_blocked_to_prevent_redundant_api_calls(): void
    {
        Storage::fake('local');
        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.image_model' => 'gemini-3.1-flash-lite-image',
        ]);

        $product = Product::active()->firstOrFail();
        $ipHash = hash('sha256', '127.0.0.1|' . config('app.key'));

        AiGeneration::create([
            'session_id' => 'active-sess',
            'ip_hash' => $ipHash,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'model_used' => 'gemini-3.1-flash-lite-image',
            'original_image_path' => 'ai-temp/uploads/sample.jpg',
            'status' => 'pending',
            'expires_at' => now()->addHours(24),
        ]);

        $this->postJson('/yapay-zeka-ile-tasarla/olustur', [
            'product_id' => $product->id,
            'kitchen_image' => UploadedFile::fake()->image('mutfak.jpg', 640, 480),
        ])->assertStatus(429);
    }

    public function test_ai_cleanup_command_deletes_expired_temp_files(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        Storage::disk('local')->put('ai-temp/uploads/old.jpg', 'img');
        Storage::disk('local')->put('ai-temp/outputs/old.png', 'img');

        $gen = AiGeneration::create([
            'session_id' => 'sess-1',
            'ip_hash' => 'hash-1',
            'product_name' => 'Test Taş',
            'model_used' => 'gemini-3.1-flash-lite-image',
            'original_image_path' => 'ai-temp/uploads/old.jpg',
            'generated_image_path' => 'ai-temp/outputs/old.png',
            'status' => 'success',
            'expires_at' => now()->subHour(),
        ]);

        $this->artisan('ai:cleanup')->assertExitCode(0);

        $gen->refresh();
        $this->assertNotNull($gen->cleaned_at);
        Storage::disk('local')->assertMissing('ai-temp/uploads/old.jpg');
        Storage::disk('local')->assertMissing('ai-temp/outputs/old.png');
    }

    public function test_reference_is_optional_and_a_copied_swatch_is_not_successful(): void
    {
        Storage::fake('local');
        config(['services.gemini.api_key' => 'test-gemini-key']);
        $product = Product::active()->firstOrFail();
        $reference = $this->createValidPngBytes(64, 48);
        Storage::disk('local')->put('ai-stone-references/texture.png', $reference);
        $product->update(['ai_reference_image' => 'ai-stone-references/texture.png']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['candidates' => [['content' => ['parts' => [['inlineData' => ['mimeType' => 'image/png', 'data' => base64_encode($reference)]]]]]]], 200)]);
        $this->postJson('/yapay-zeka-ile-tasarla/olustur', ['product_id' => $product->id, 'kitchen_image' => UploadedFile::fake()->image('kitchen.jpg', 640, 480)])->assertStatus(502)->assertJsonPath('ok', false);
        $generation = AiGeneration::latest('id')->firstOrFail();
        $this->assertEquals('failed', $generation->status);
        $this->assertNull($generation->generated_image_path);
        $this->assertTrue($generation->api_completed);
        $this->assertGreaterThan(0, (float) $generation->estimated_cost_usd);
        Http::assertSent(function ($request) use ($reference) {
            $parts = $request->data()['contents'][0]['parts'];
            return count(array_filter($parts, fn ($p) => isset($p['inlineData']))) === 2 && in_array(base64_encode($reference), array_map(fn ($p) => $p['inlineData']['data'] ?? null, $parts), true);
        });
        Http::assertSentCount(1);
    }

    public function test_wrong_orientation_is_rejected_without_automatic_retry(): void
    {
        Storage::fake('local');
        config(['services.gemini.api_key' => 'test-gemini-key']);
        $product = Product::active()->firstOrFail();
        $wrong = $this->createValidPngBytes(64, 48);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['candidates' => [['content' => ['parts' => [['inlineData' => ['mimeType' => 'image/png', 'data' => base64_encode($wrong)]]]]]]], 200)]);
        $this->postJson('/yapay-zeka-ile-tasarla/olustur', ['product_id' => $product->id, 'kitchen_image' => UploadedFile::fake()->image('portrait.jpg', 480, 640)])->assertStatus(502)->assertJsonPath('limits.user_remaining', 2);
        $this->assertEquals('failed', AiGeneration::latest('id')->firstOrFail()->status);
        Http::assertSent(fn ($request) => $request->data()['generationConfig']['imageConfig']['aspectRatio'] === '3:4');
        Http::assertSentCount(1);
    }

    public function test_admin_can_upload_a_separate_texture_without_replacing_catalog_cover(): void
    {
        Storage::fake('local');
        $owner = User::where('role', 'owner')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $previousImages = $product->images;
        $this->actingAs($owner)->withSession(['2fa_verified' => true]);
        $response = $this->put(route('admin.products.update', $product), [
            'name' => $product->name,
            'stock_status' => $product->stock_status,
            'is_active' => 1,
            'ai_reference_file' => UploadedFile::fake()->image('texture.png', 512, 512),
        ]);
        $response->assertRedirect(route('admin.products.index'));
        $product->refresh();
        $this->assertNotNull($product->ai_reference_image);
        Storage::disk('local')->assertExists($product->ai_reference_image);
        $this->assertEquals($previousImages, $product->images);
    }

    public function test_admin_ai_management_access_and_settings_update(): void
    {
        $staff = User::where('role', 'staff')->first();
        $owner = User::where('role', 'owner')->first();

        $this->actingAs($staff)->withSession(['2fa_verified' => true]);
        $this->get('/admin/yapay-zeka')->assertStatus(403);

        $this->actingAs($owner)->withSession(['2fa_verified' => true]);
        $this->get('/admin/yapay-zeka')->assertStatus(200)->assertSee('Yapay Zekâ Yönetimi');

        $this->post('/admin/yapay-zeka/ayarlar', [
            'ai_enabled' => '1',
            'ai_user_daily_limit' => 5,
            'ai_daily_limit' => 150,
            'ai_monthly_limit' => 1200,
            'ai_retention_hours' => 12,
            'ai_estimated_cost_usd' => 0.04,
            'ai_model_override' => 'gemini-3.1-flash-lite-image',
        ])->assertRedirect();

        $this->assertEquals('5', SiteSetting::getValue('ai_user_daily_limit'));
        $this->assertEquals('1200', SiteSetting::getValue('ai_monthly_limit'));
    }

    private function createValidPngBytes(int $width = 10, int $height = 10): string
    {
        $im = imagecreatetruecolor($width, $height);
        ob_start();
        imagepng($im);
        $bytes = ob_get_clean();
        imagedestroy($im);
        return $bytes;
    }
}
