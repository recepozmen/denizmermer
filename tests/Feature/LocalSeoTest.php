<?php

namespace Tests\Feature;

use App\Models\{BlogPost, Product, Project, Service, SiteSetting, User};
use App\Support\LocalSeoDefaults;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function schema(string $html): array
    {
        $this->assertSame(1, preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $matches));
        return json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
    }

    public function test_local_business_details_and_maps_use_the_exact_coordinates(): void
    {
        $response = $this->get('/')->assertOk()->assertSee(LocalSeoDefaults::TITLE)->assertSee(LocalSeoDefaults::ADDRESS);
        $graph = $this->schema($response->getContent());
        $business = $graph[0];
        $this->assertSame('HomeAndConstructionBusiness', $business['@type']);
        $this->assertSame('Dörtyol', $business['address']['addressLocality']);
        $this->assertSame('Hatay', $business['address']['addressRegion']);
        $this->assertSame('31600', $business['address']['postalCode']);
        $this->assertSame(36.790458, $business['geo']['latitude']);
        $this->assertSame(36.220134, $business['geo']['longitude']);
        $this->assertStringContainsString('36.790458%2C36.220134', $business['hasMap']);
        $this->assertArrayNotHasKey('aggregateRating', $business);
        $this->get('/iletisim')->assertOk()->assertSee(LocalSeoDefaults::PLUS_CODE)->assertSee(LocalSeoDefaults::DIRECTIONS)->assertSee('destination=36.790458%2C36.220134');
    }

    public function test_indexing_controls_canonical_pagination_and_public_sitemap(): void
    {
        config(['seo.indexable' => false]);
        $this->get('/')->assertSee('noindex, nofollow');
        $this->get('/robots.txt')->assertSee('Disallow: /')->assertDontSee('Sitemap:');
        config(['seo.indexable' => true, 'seo.canonical_url' => 'https://example.com']);
        $this->get('/?utm_source=test')->assertSee('href="https://example.com/"', false)->assertSee('index, follow, max-image-preview:large');
        $this->get('/katalog?q=granit')->assertSee('noindex, follow')->assertSee('href="https://example.com/katalog"', false);
        $this->get('/katalog?page=2')->assertSee('href="https://example.com/katalog?page=2"', false);
        $demo = Project::active()->where('slug', 'like', '%-demo')->firstOrFail();
        $this->get(route('projects.show', $demo->slug))->assertSee('noindex, follow');
        $sitemap = $this->get('/sitemap.xml')->assertOk()->assertSee('https://example.com/iletisim')->assertDontSee($demo->slug)->assertDontSee('/admin/');
        $this->assertNotFalse(simplexml_load_string($sitemap->getContent()));
        $this->get('/robots.txt')->assertSee('Sitemap: https://example.com/sitemap.xml')->assertSee('Disallow: /admin');
    }

    public function test_detail_schema_and_lastmod_do_not_change_with_views(): void
    {
        $service = Service::active()->firstOrFail();
        $response = $this->get(route('services.show', $service->slug))->assertOk();
        $this->assertContains('Service', array_column($this->schema($response->getContent()), '@type'));
        $this->assertContains('BreadcrumbList', array_column($this->schema($response->getContent()), '@type'));
        $product = Product::active()->firstOrFail();
        $product->update(['updated_at' => now()->subDays(2)]);
        $before = $product->fresh()->updated_at->toDateTimeString();
        $this->get(route('catalog.show', $product->slug))->assertOk()->assertSee('fetchpriority="high"', false);
        $this->assertSame($before, $product->fresh()->updated_at->toDateTimeString());
        $post = BlogPost::published()->firstOrFail();
        $post->update(['updated_at' => now()->subDays(2)]);
        $before = $post->fresh()->updated_at->toDateTimeString();
        $response = $this->get(route('blog.show', $post->slug))->assertOk();
        $this->assertContains('BlogPosting', array_column($this->schema($response->getContent()), '@type'));
        $this->assertSame($before, $post->fresh()->updated_at->toDateTimeString());
    }

    public function test_brand_location_is_editable_and_main_assets_are_optimized(): void
    {
        $this->get('/')->assertOk()->assertSee('hero-marble-png-opt.webp')->assertSee('fetchpriority="high"', false);
        $this->assertLessThan(filesize(public_path('images/demo/hero-marble.png')), filesize(public_path('images/demo/hero-marble-png-opt.webp')));
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
        $this->assertArrayHasKey('resources/js/admin.js', $manifest);
        $this->assertArrayHasKey('resources/js/app.js', $manifest);
        $this->assertNotSame($manifest['resources/js/admin.js']['file'], $manifest['resources/js/app.js']['file']);
        $this->actingAs(User::where('role', 'owner')->firstOrFail())->withSession(['2fa_verified' => true]);
        $this->post(route('admin.cms.settings.update'), ['location_latitude' => '36.800001', 'location_longitude' => '36.220134'])->assertSessionHas('success');
        $this->assertEquals('36.800001', SiteSetting::getValue('location_latitude'));
        $this->get('/iletisim')->assertSee('destination=36.800001%2C36.220134');
        $this->post(route('admin.cms.settings.update'), ['location_latitude' => '190', 'location_longitude' => '36.220134'])->assertSessionHasErrors('location_latitude');
    }
}
