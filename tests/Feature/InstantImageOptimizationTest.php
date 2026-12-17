<?php

namespace Tests\Feature;

use App\Models\{BlogPost, Certificate, MediaFile, PageSection, Product, Project, Service, User};
use App\Support\{ImageOptimizer, SiteImage};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InstantImageOptimizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
        Storage::fake('local');
        $this->actingAs(User::where('role', 'owner')->firstOrFail())->withSession(['2fa_verified' => true]);
    }

    private function photo(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('stone.png', file_get_contents(public_path('images/demo/hero-marble.png')));
    }

    private function assertOptimized(string $url): string
    {
        $path = substr($url, strlen('/storage/'));
        $variant = SiteImage::variant($path);
        $disk = Storage::disk('public');
        $disk->assertExists([$path, $variant]);
        $this->assertSame(hash_file('sha256', public_path('images/demo/hero-marble.png')), hash_file('sha256', $disk->path($path)));
        $this->assertLessThan($disk->size($path) * .9, $disk->size($variant));
        $this->assertSame('image/webp', getimagesize($disk->path($variant))['mime']);
        $this->get('/storage/' . $variant)->assertOk()->assertHeader('Content-Type', 'image/webp');
        return '/storage/' . $variant;
    }

    public function test_product_and_service_uploads_optimize_immediately_including_galleries(): void
    {
        $this->post(route('admin.products.store'), ['name' => 'Instant Stone', 'stock_status' => 'in_stock', 'is_active' => '1', 'image_files' => [$this->photo()], 'ai_reference_file' => $this->photo()])->assertSessionHasNoErrors()->assertSessionHas('success');
        $product = Product::where('slug', 'instant-stone')->firstOrFail();
        $optimized = $this->assertOptimized($product->cover_image);
        $this->get(route('catalog.show', $product->slug))->assertOk()->assertSee($optimized);
        Storage::disk('local')->assertExists($product->ai_reference_image);
        Storage::disk('local')->assertMissing(SiteImage::variant($product->ai_reference_image));

        $this->post(route('admin.services.store'), ['name' => 'Instant Service', 'is_active' => '1', 'image_file' => $this->photo(), 'gallery_files' => [$this->photo()]])->assertSessionHasNoErrors()->assertSessionHas('success');
        $service = Service::where('slug', 'instant-service')->firstOrFail();
        $cover = $this->assertOptimized($service->image);
        $gallery = $this->assertOptimized($service->gallery[0]);
        $this->get(route('services.show', $service->slug))->assertOk()->assertSee($cover)->assertSee($gallery);
    }

    public function test_project_blog_sections_and_certificates_optimize_on_upload(): void
    {
        $this->post(route('admin.projects.store'), ['name' => 'Instant Project', 'is_active' => '1', 'cover_file' => $this->photo(), 'gallery_files' => [$this->photo()]])->assertSessionHasNoErrors()->assertSessionHas('success');
        $project = Project::where('slug', 'instant-project')->firstOrFail();
        $cover = $this->assertOptimized($project->cover_image);
        $gallery = $this->assertOptimized($project->images[0]);
        $this->get(route('projects.show', $project->slug))->assertOk()->assertSee($cover)->assertSee($gallery);
        $this->post(route('admin.blog.store'), ['title' => 'Instant Blog', 'status' => 'published', 'image_file' => $this->photo()])->assertSessionHasNoErrors()->assertSessionHas('success');
        $post = BlogPost::where('slug', 'instant-blog')->firstOrFail();
        $image = $this->assertOptimized($post->image);
        $this->get(route('blog.show', $post->slug))->assertOk()->assertSee($image);
        $section = PageSection::where('page', 'home')->firstOrFail();
        $this->put(route('admin.cms.sections.update', $section), ['image_file' => $this->photo()])->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertOptimized($section->fresh()->image);
        $this->post(route('admin.cms.certificates.store'), ['title' => 'Instant Certificate', 'image_file' => $this->photo()])->assertSessionHasNoErrors()->assertSessionHas('success');
        $certificate = Certificate::where('title', 'Instant Certificate')->firstOrFail();
        $this->assertOptimized($certificate->image);
        $this->put(route('admin.cms.certificates.update', $certificate), ['title' => 'Instant Certificate', 'image_file' => $this->photo()])->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertOptimized($certificate->fresh()->image);
    }

    public function test_media_library_shows_both_sizes_and_deletes_the_variant_with_original(): void
    {
        $this->post(route('admin.cms.media.upload'), ['file' => $this->photo()])->assertSessionHasNoErrors()->assertSessionHas('success');
        $media = MediaFile::latest()->firstOrFail();
        $optimized = $this->assertOptimized('/storage/' . $media->path);
        $this->get(route('admin.cms.media'))->assertOk()->assertSee($optimized)->assertSee('Orijinal:')->assertSee('WebP:');
        $this->delete(route('admin.cms.media.delete', $media))->assertSessionHas('success');
        Storage::disk('public')->assertMissing([$media->path, SiteImage::variant($media->path)]);
        $this->post(route('admin.cms.media.upload'), ['file' => UploadedFile::fake()->image('small.png', 24, 16)])->assertSessionHasNoErrors()->assertSessionHas('success');
        $small = MediaFile::where('name', 'small.png')->firstOrFail();
        Storage::disk('public')->assertExists($small->path);
        Storage::disk('public')->assertMissing(SiteImage::variant($small->path));
        $this->get('/storage/' . $small->path)->assertOk();
    }

    public function test_large_rotated_jpeg_is_resized_and_oriented_without_exif_extension(): void
    {
        $image = imagecreatetruecolor(2000, 1000);
        imagefill($image, 0, 0, imagecolorallocate($image, 200, 10, 10));
        imagefilledrectangle($image, 1000, 0, 1999, 999, imagecolorallocate($image, 0, 0, 200));
        ob_start(); imagejpeg($image, null, 100); $raw = ob_get_clean();
        $tiff = 'II' . pack('vVv', 42, 8, 1) . pack('vvVv', 0x0112, 3, 1, 6) . "\0\0" . pack('V', 0);
        $app = "Exif\0\0" . $tiff;
        $raw = substr($raw, 0, 2) . "\xFF\xE1" . pack('n', strlen($app) + 2) . $app . substr($raw, 2);
        $disk = Storage::disk('public');
        $disk->put('products/rotated.jpg', $raw);
        $path = $disk->path('products/rotated.jpg');
        $this->assertNotNull(ImageOptimizer::optimize($path));
        $variant = SiteImage::variant($path);
        $info = getimagesize($variant);
        $this->assertSame([800, 1600], [$info[0], $info[1]]);
        $this->assertSame($raw, file_get_contents($path));
        $rotated = imagecreatefromwebp($variant);
        $top = imagecolorsforindex($rotated, imagecolorat($rotated, 400, 100));
        $bottom = imagecolorsforindex($rotated, imagecolorat($rotated, 400, 1500));
        $this->assertGreaterThan($top['blue'], $top['red']);
        $this->assertGreaterThan($bottom['red'], $bottom['blue']);
    }

    public function test_static_webp_is_optimized_and_never_recursively_recompressed(): void
    {
        $source = imagecreatefrompng(public_path('images/demo/hero-marble.png'));
        ob_start(); imagewebp($source, null, IMG_WEBP_LOSSLESS); $raw = ob_get_clean();
        $disk = Storage::disk('public');
        $disk->put('products/source.webp', $raw);
        $path = $disk->path('products/source.webp');
        $this->assertNotNull(ImageOptimizer::optimize($path));
        $variant = SiteImage::variant($path);
        $this->assertFileExists($variant);
        $this->assertLessThan(strlen($raw), filesize($variant));
        $this->assertNull(ImageOptimizer::optimize($variant));
        $this->assertSame($raw, file_get_contents($path));
    }
}
