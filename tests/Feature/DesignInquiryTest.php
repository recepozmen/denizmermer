<?php

namespace Tests\Feature;

use App\Models\AiGeneration;
use App\Models\DesignInquiry;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DesignInquiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withCredentials();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
        SiteSetting::setValue('whatsapp_number', '905551234567');
    }

    private function generation(): AiGeneration
    {
        $product = Product::active()->firstOrFail();
        $image = imagecreatetruecolor(24, 16);
        ob_start(); imagepng($image); $bytes = ob_get_clean(); imagedestroy($image);
        Storage::disk('local')->put('ai-temp/outputs/result.png', $bytes);
        $generation = AiGeneration::create([
            'session_id' => Str::random(40), 'ip_hash' => hash('sha256', 'test'),
            'product_id' => $product->id, 'product_name' => $product->name, 'model_used' => 'test',
            'original_image_path' => 'ai-temp/originals/source.png', 'generated_image_path' => 'ai-temp/outputs/result.png',
            'status' => 'success', 'expires_at' => now()->addHour(),
        ]);
        return $generation;
    }

    private function submit(AiGeneration $generation, string $channel = 'whatsapp')
    {
        return $this->postJson(route('ai-designer.inquiry'), ['generation_id' => $generation->id, 'consent' => true, 'channel' => $channel]);
    }

    public function test_consent_and_session_ownership_are_required(): void
    {
        $generation = $this->generation();
        $this->submit($generation)->assertForbidden();
        $this->withCookie(config('session.cookie'), $generation->session_id);
        $this->postJson(route('ai-designer.inquiry'), ['generation_id' => $generation->id, 'consent' => false, 'channel' => 'whatsapp'])->assertUnprocessable();
        $this->assertDatabaseCount('design_inquiries', 0);
    }

    public function test_whatsapp_code_is_reusable_and_private_image_survives_source_cleanup(): void
    {
        $generation = $this->generation();
        $this->withCookie(config('session.cookie'), $generation->session_id);
        $response = $this->submit($generation)->assertOk();
        $inquiry = DesignInquiry::firstOrFail();
        $response->assertJsonPath('code', $inquiry->code);
        $this->assertStringContainsString($inquiry->code, rawurldecode($response->json('whatsapp_url')));
        $this->assertStringNotContainsString($inquiry->image_path, $response->json('whatsapp_url'));
        $this->assertSame(Storage::disk('local')->get($generation->generated_image_path), Storage::disk('local')->get($inquiry->image_path));
        $this->assertNotNull($inquiry->whatsapp_prepared_at);
        $this->assertNull($inquiry->customer_id);
        $this->submit($generation)->assertOk()->assertJsonPath('code', $inquiry->code);
        $this->assertDatabaseCount('design_inquiries', 1);
        $generation->update(['expires_at' => now()->subMinute()]);
        $this->artisan('ai:cleanup')->assertExitCode(0);
        Storage::disk('local')->assertExists($inquiry->image_path);
        $url = route('admin.design-inquiries.image', $inquiry);
        $this->get($url)->assertRedirect();
        $this->actingAs(User::where('role', 'staff')->firstOrFail())->withSession(['2fa_verified' => true]);
        $this->get($url)->assertForbidden();
        $this->actingAs(User::where('role', 'owner')->firstOrFail())->withSession(['2fa_verified' => true]);
        $this->get(route('admin.design-inquiries.index', ['q' => $inquiry->code]))->assertOk()->assertSee($inquiry->code);
        $this->get(route('admin.design-inquiries.show', $inquiry))->assertOk()->assertSee($inquiry->product_name);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
        $inquiry->update(['expires_at' => now()->subMinute()]);
        $this->get($url)->assertNotFound();
        $this->artisan('design-inquiries:cleanup')->assertExitCode(0);
        Storage::disk('local')->assertMissing($inquiry->image_path);
        $this->assertNull($inquiry->fresh()->image_path);
    }

    public function test_form_connects_saved_design_to_crm_only_after_submission(): void
    {
        $generation = $this->generation();
        $this->withCookie(config('session.cookie'), $generation->session_id);
        $response = $this->submit($generation, 'form')->assertOk();
        $inquiry = DesignInquiry::firstOrFail();
        $this->assertNull($inquiry->customer_id);
        $this->get($response->json('quote_url'))->assertOk()->assertSee($inquiry->code);
        $this->post(route('quote.store'), [
            'name' => 'Tasarım Müşterisi', 'phone' => '05551231212', 'service' => 'Ürün: ' . $inquiry->product_name,
            'message' => 'Ölçü talebi', 'kvkk_accepted' => '1', 'design_code' => $inquiry->code,
        ])->assertSessionHas('success');
        $this->assertNotNull($inquiry->fresh()->customer_id);
        $this->assertNotNull($inquiry->fresh()->form_submitted_at);
        $this->assertDatabaseHas('quote_requests', ['message' => "Ölçü talebi\nTasarım kodu: " . $inquiry->code]);
    }

    public function test_missing_source_does_not_create_an_inquiry(): void
    {
        $generation = $this->generation();
        Storage::disk('local')->delete($generation->generated_image_path);
        $this->withCookie(config('session.cookie'), $generation->session_id);
        $this->submit($generation)->assertStatus(410);
        $this->assertDatabaseCount('design_inquiries', 0);
    }
}
