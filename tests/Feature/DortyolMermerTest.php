<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\Quote;
use App\Models\Service;
use App\Models\StockItem;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TotpService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DortyolMermerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_and_dynamic_details_load_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Dörtyol Mermer');
        $this->get('/kurumsal')->assertStatus(200)->assertSee('Kurumsal');
        $this->get('/hizmetlerimiz')->assertStatus(200)->assertSee('Mutfak Tezgahları');
        $this->get('/katalog')->assertStatus(200)->assertSee('Marmara Beyazı');
        $this->get('/projelerimiz')->assertStatus(200)->assertSee('Projelerimiz');
        $this->get('/teklif-al')->assertStatus(200)->assertSee('Teklif Al');
        $this->get('/blog')->assertStatus(200)->assertSee('Blog');
        $this->get('/iletisim')->assertStatus(200)->assertSee('İletişim');

        $service = Service::first();
        $this->get('/hizmetlerimiz/' . $service->slug)->assertStatus(200)->assertSee($service->name);

        $product = Product::first();
        $this->get('/katalog/' . $product->slug)->assertStatus(200)->assertSee($product->name);

        $this->get('/sitemap.xml')->assertStatus(200)->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $this->get('/robots.txt')->assertStatus(200)->assertSee('Disallow: /admin');
    }

    public function test_quote_form_creates_crm_customer_and_requires_kvkk(): void
    {
        $this->post('/teklif-al', [
            'name' => 'Test Müşteri',
            'phone' => '0555 123 45 67',
            'service' => 'Mutfak Tezgahları',
            'message' => 'Test talebi',
        ])->assertSessionHasErrors('kvkk_accepted');

        $this->post('/teklif-al', [
            'name' => 'Ayşe Demir',
            'phone' => '0555 987 65 43',
            'service' => 'Granit Tezgahlar',
            'city' => 'Dörtyol / Hatay',
            'message' => '3 metre granit tezgah teklifi istiyorum.',
            'kvkk_accepted' => '1',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('customers', [
            'first_name' => 'Ayşe',
            'last_name' => 'Demir',
            'status' => 'new',
            'source' => 'Web Teklif Formu',
        ]);
        $this->assertDatabaseHas('quote_requests', ['name' => 'Ayşe Demir']);
    }

    public function test_contact_click_tracking_records_stats(): void
    {
        $this->postJson('/iletisim/track-click', [
            'type' => 'whatsapp',
            'page' => '/hizmetlerimiz/mutfak-tezgahlari',
        ])->assertStatus(200)->assertJson(['status' => 'ok']);

        $this->assertDatabaseHas('contact_clicks', [
            'type' => 'whatsapp',
            'page' => '/hizmetlerimiz/mutfak-tezgahlari',
        ]);
    }

    public function test_role_based_access_control_on_admin_routes(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');

        $staff = User::where('role', 'staff')->first();
        $owner = User::where('role', 'owner')->first();
        $superAdmin = User::where('role', 'super_admin')->first();

        // Staff: allowed on CRM/Orders/Stock, blocked on Finance/CMS/Users
        $this->actingAs($staff)->withSession(['2fa_verified' => true]);
        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/admin/crm')->assertStatus(200);
        $this->get('/admin/orders')->assertStatus(200);
        $this->get('/admin/finance')->assertStatus(403);
        $this->get('/admin/cms/ayarlar')->assertStatus(403);
        $this->get('/admin/users')->assertStatus(403);

        // Owner: allowed on Finance & CMS, blocked on Users
        $this->actingAs($owner)->withSession(['2fa_verified' => true]);
        $this->get('/admin/finance')->assertStatus(200);
        $this->get('/admin/cms/ayarlar')->assertStatus(200);
        $this->get('/admin/reports')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(403);

        // Super Admin: allowed everywhere
        $this->actingAs($superAdmin)->withSession(['2fa_verified' => true]);
        $this->get('/admin/users')->assertStatus(200);
    }

    public function test_quote_pdf_conversion_to_order_stock_deduction_and_finance_no_double_counting(): void
    {
        $owner = User::where('role', 'owner')->first();
        $customer = Customer::first();
        $stock = StockItem::first();
        $initialSqm = (float) $stock->available_sqm;

        $this->actingAs($owner)->withSession(['2fa_verified' => true]);

        // Create quote
        $this->post('/admin/quotes', [
            'customer_id' => $customer->id,
            'items' => [
                ['product' => 'Star Galaxy Granit', 'description' => 'Tezgah', 'qty' => 4, 'unit' => 'm²', 'unit_price' => 3000],
            ],
            'labor_cost' => 1000,
            'installation_cost' => 500,
            'shipping_cost' => 0,
            'discount_percent' => 0,
            'tax_rate' => 20,
            'status' => 'sent',
        ])->assertRedirect();

        $quote = Quote::latest('id')->first();
        // (4 * 3000 + 1000 + 500) * 1.20 = 13500 * 1.20 = 16200
        $this->assertEquals(16200.00, (float) $quote->total);

        // PDF generation works
        $this->get('/admin/quotes/' . $quote->id . '/pdf')->assertStatus(200);

        // Convert to order
        $this->post('/admin/quotes/' . $quote->id . '/siparise-donustur', [
            'delivery_date' => now()->addDays(5)->format('Y-m-d'),
        ])->assertRedirect();

        $order = Order::where('quote_id', $quote->id)->firstOrFail();
        $this->assertEquals(16200.00, (float) $order->total_amount);
        $this->assertEquals(16200.00, (float) $order->remaining_amount);

        // Deduct stock from work order
        $wo = $order->workOrders()->firstOrFail();
        $this->post('/admin/orders/is-emri/' . $wo->id . '/stok-dus', [
            'stock_item_id' => $stock->id,
            'sqm' => 2.5,
            'quantity' => 1,
        ])->assertRedirect();

        $stock->refresh();
        $this->assertEquals(round($initialSqm - 2.5, 2), (float) $stock->available_sqm);

        // Record deposit collection -> updates order paid_amount & remaining_amount cleanly
        $this->post('/admin/finance/islem', [
            'type' => 'income',
            'description' => 'Kapora Tahsilatı',
            'amount' => 5000,
            'payment_method' => 'cash',
            'order_id' => $order->id,
            'date' => now()->toDateString(),
            'is_deposit' => '1',
            'is_collection' => '1',
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals(5000.00, (float) $order->paid_amount);
        $this->assertEquals(11200.00, (float) $order->remaining_amount);
    }

    public function test_cms_homepage_section_toggle_reflects_on_public_site(): void
    {
        $owner = User::where('role', 'owner')->first();
        $this->actingAs($owner)->withSession(['2fa_verified' => true]);

        $section = PageSection::where('page', 'home')->where('section_key', 'why_us')->firstOrFail();
        $this->assertTrue($section->is_visible);

        $this->post('/admin/cms/bolumler/' . $section->id . '/gorunurluk')->assertRedirect();
        $section->refresh();
        $this->assertFalse($section->is_visible);

        $this->get('/')->assertDontSee('Neden Dörtyol Mermer?');
    }

    public function test_totp_2fa_service_verifies_valid_code(): void
    {
        $secret = TotpService::generateSecret();
        $code = TotpService::getCode($secret);
        $this->assertTrue(TotpService::verifyCode($secret, $code));
        $this->assertFalse(TotpService::verifyCode($secret, '000000'));
    }
}
