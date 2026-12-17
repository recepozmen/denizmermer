<?php

namespace Tests\Feature;

use App\Models\{BlogPost, Customer, Order, Product, Project, Quote, Service, SiteSetting, StockItem, User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{Route, Storage};
use Tests\TestCase;

class SiteCheckupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_brand_upload_updates_all_shared_layouts_and_pdf_downloads(): void
    {
        Storage::fake('public');
        $this->actingAs(User::where('role', 'owner')->firstOrFail())->withSession(['2fa_verified' => true]);
        $file = UploadedFile::fake()->image('marka.png', 220, 80);
        $this->post(route('admin.cms.settings.update'), ['logo_file' => $file])->assertSessionHas('success');
        $logo = SiteSetting::getValue('logo_path');
        $this->assertStringStartsWith('/storage/cms/brand/', $logo);
        $this->get($logo)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get('/')->assertOk()->assertSee($logo)->assertSee('rel="icon" href="' . $logo . '"', false);
        $html = $this->get('/')->getContent();
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'src="' . $logo . '"'));
        $this->get(route('admin.dashboard'))->assertOk()->assertSee($logo);
        $this->get(route('admin.cms.settings'))->assertOk()->assertSee($logo);
        $this->withSession(['2fa_verified' => false])->get(route('admin.2fa.challenge'))->assertOk()->assertSee($logo);
        $this->withSession(['2fa_verified' => true]);

        $quote = Quote::firstOrFail();
        $download = $this->get(route('admin.quotes.pdf', $quote))->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertDownload($quote->quote_number . '.pdf');
        $this->assertStringStartsWith('%PDF-', $download->getContent());
        $this->assertStringContainsString('%%EOF', $download->getContent());
        $this->assertStringContainsString('/Subtype /Image', $download->getContent());
        $preview = $this->get(route('admin.quotes.pdf', ['quote' => $quote, 'onizle' => 1]))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('inline', $preview->headers->get('Content-Disposition'));
        $finance = $this->get(route('admin.finance.export.pdf'))->assertOk()->assertDownload('dortyol-mermer-finans-raporu.pdf');
        $this->assertStringStartsWith('%PDF-', $finance->getContent());
        $this->assertStringContainsString('/Subtype /Image', $finance->getContent());
        $xlsx = $this->get(route('admin.finance.export.excel'))->assertOk()->assertDownload();
        $this->assertStringStartsWith('PK', $xlsx->getContent());

        $this->post(route('admin.cms.settings.update'), ['logo_file' => UploadedFile::fake()->create('wrong.txt', 4), 'site_name' => 'Yanlış güncelleme'])->assertSessionHasErrors('logo_file');
        $this->assertSame($logo, SiteSetting::getValue('logo_path'));
        $this->assertNotSame('Yanlış güncelleme', SiteSetting::getValue('site_name'));
        $this->post(route('admin.cms.settings.update'), ['header_menu' => '{"wrong":true}'])->assertSessionHasErrors('header_menu');
        auth()->logout();
        $this->get(route('admin.login'))->assertOk()->assertSee($logo);
    }

    public function test_media_files_work_and_private_paths_are_not_public(): void
    {
        Storage::fake('public'); Storage::fake('local');
        $image = imagecreatetruecolor(24, 16);
        ob_start(); imagepng($image); $bytes = ob_get_clean();
        Storage::disk('public')->put('products/example.png', $bytes);
        Storage::disk('public')->put('customers/1/example.png', $bytes);
        Storage::disk('public')->put('ai-temp/example.png', $bytes);
        Storage::disk('local')->put('work-orders/1/example.png', $bytes);
        Storage::disk('local')->put('design-inquiries/example.png', $bytes);
        $this->get('/storage/products/example.png')->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get('/storage/products/missing.png')->assertNotFound();
        $this->get('/storage/ai-temp/example.png')->assertNotFound();
        $this->get('/storage/design-inquiries/example.png')->assertNotFound();
        $this->get('/storage/customers/1/example.png')->assertRedirect(route('admin.login'));
        $this->get('/storage/work-orders/1/example.png')->assertRedirect(route('admin.login'));
        $this->actingAs(User::where('role', 'owner')->firstOrFail())->withSession(['2fa_verified' => true]);
        $this->get('/storage/customers/1/example.png')->assertOk()->assertDownload();
        $this->get('/storage/work-orders/1/example.png')->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_public_navigation_detail_pages_and_local_image_links(): void
    {
        $urls = ['/', '/kurumsal', '/hizmetlerimiz', '/katalog', '/yapay-zeka-ile-tasarla', '/projelerimiz', '/teklif-al', '/blog', '/iletisim'];
        foreach ([['services.show', Service::active()->get()], ['catalog.show', Product::active()->get()], ['projects.show', Project::active()->get()], ['blog.show', BlogPost::published()->get()]] as [$route, $records]) {
            foreach ($records as $record) $urls[] = route($route, $record->slug, false);
        }
        $problems = [];
        foreach ($urls as $url) {
            $response = $this->get($url);
            if ($response->status() !== 200) { $problems[] = $url . ' HTTP ' . $response->status(); continue; }
            $this->inspectLinks($response->getContent(), $url, $problems);
        }
        $this->assertSame([], array_values(array_unique($problems)), implode("\n", array_unique($problems)));
        $this->get('/sitemap.xml')->assertOk();
        $this->get('/robots.txt')->assertOk();
    }

    public function test_all_admin_navigation_and_existing_detail_forms_render(): void
    {
        $this->actingAs(User::where('role', 'super_admin')->firstOrFail())->withSession(['2fa_verified' => true]);
        $names = ['dashboard', 'crm.index', 'crm.kanban', 'crm.requests', 'crm.messages', 'crm.create', 'quotes.index', 'quotes.create', 'orders.index', 'stock.index', 'stock.create', 'calendar.index', 'security.profile', 'design-inquiries.index', 'cms.sections', 'cms.settings', 'cms.media', 'cms.reviews', 'cms.faqs', 'cms.certificates', 'services.index', 'services.create', 'products.index', 'products.create', 'projects.index', 'projects.create', 'blog.index', 'blog.create', 'finance.index', 'reports.index', 'ai.index', 'security.logs', 'users.index'];
        $urls = array_map(fn ($name) => route('admin.' . $name, [], false), $names);
        foreach ([['crm.show', Customer::firstOrFail()], ['crm.edit', Customer::firstOrFail()], ['quotes.show', Quote::firstOrFail()], ['quotes.edit', Quote::firstOrFail()], ['orders.show', Order::firstOrFail()], ['stock.edit', StockItem::firstOrFail()], ['services.edit', Service::firstOrFail()], ['products.edit', Product::firstOrFail()], ['projects.edit', Project::firstOrFail()], ['blog.edit', BlogPost::firstOrFail()]] as [$name, $record]) {
            $urls[] = route('admin.' . $name, $record, false);
        }
        $problems = [];
        foreach ($urls as $url) {
            $response = $this->get($url);
            if ($response->status() !== 200) { $problems[] = $url . ' HTTP ' . $response->status(); continue; }
            $this->inspectLinks($response->getContent(), $url, $problems);
        }
        $this->assertSame([], array_values(array_unique($problems)), implode("\n", array_unique($problems)));
    }

    private function inspectLinks(string $html, string $source, array &$problems): void
    {
        $dom = new \DOMDocument();
        @$dom->loadHTML($html, LIBXML_NONET);
        foreach (['a' => 'href', 'img' => 'src'] as $tag => $attr) {
            foreach ($dom->getElementsByTagName($tag) as $node) {
                $link = $node->getAttribute($attr);
                if (!$link || str_starts_with($link, '#') || str_starts_with($link, '?')) continue;
                $parts = parse_url($link);
                if (!$parts || (isset($parts['scheme']) && !in_array($parts['scheme'], ['http', 'https'], true)) || (isset($parts['host']) && !in_array($parts['host'], ['localhost', '127.0.0.1', parse_url(config('app.url'), PHP_URL_HOST)], true))) continue;
                $path = $parts['path'] ?? '/';
                if (is_file(public_path(ltrim(rawurldecode($path), '/')))) continue;
                if ($tag === 'img' && !str_starts_with($path, '/storage/')) { $problems[] = "$source: missing image $path"; continue; }
                try { Route::getRoutes()->match(Request::create($path, 'GET')); }
                catch (\Throwable) { $problems[] = "$source: missing route $path"; }
            }
        }
    }
}
