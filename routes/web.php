<?php

use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\AiDesignerController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\ProjectController;
use App\Http\Controllers\Web\QuoteRequestController;
use App\Http\Controllers\Web\ServiceController;
use App\Http\Controllers\Web\SitemapController;
use Illuminate\Support\Facades\Route;

// Keep existing /storage URLs working without symlinks (Windows, shared hosting).
Route::get('/storage/{privatePath}', [\App\Http\Controllers\Web\MediaController::class, 'privateFile'])
    ->where('privatePath', '(?:customers|work-orders)/.*')->middleware(['auth', 'role:super_admin,owner,staff'])->name('media.private');
Route::get('/storage/{path}', [\App\Http\Controllers\Web\MediaController::class, 'show'])
    ->where('path', '(?:cms|media|products|projects|services|blog)/.*')->name('media.public');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kurumsal', [AboutController::class, 'index'])->name('about');

Route::get('/hizmetlerimiz', [ServiceController::class, 'index'])->name('services.index');
Route::get('/hizmetlerimiz/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/katalog', [ProductController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{slug}', [ProductController::class, 'show'])->name('catalog.show');

Route::get('/yapay-zeka-ile-tasarla', [AiDesignerController::class, 'index'])->name('ai-designer.index');
Route::post('/yapay-zeka-ile-tasarla/olustur', [AiDesignerController::class, 'generate'])->name('ai-designer.generate');
Route::post('/yapay-zeka-ile-tasarla/akilli-teklif', [\App\Http\Controllers\Web\DesignInquiryController::class, 'store'])->middleware('throttle:15,1')->name('ai-designer.inquiry');
Route::get('/yapay-zeka-ile-tasarla/gorsel/{generation}/{variant}', [AiDesignerController::class, 'preview'])->whereIn('variant', ['once', 'sonra'])->name('ai-designer.preview');
Route::get('/yapay-zeka-ile-tasarla/indir/{generation}', [AiDesignerController::class, 'download'])->name('ai-designer.download');

Route::get('/projelerimiz', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projelerimiz/{slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/teklif-al', [QuoteRequestController::class, 'index'])->name('quote.index');
Route::post('/teklif-al', [QuoteRequestController::class, 'store'])->name('quote.store');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/iletisim', [ContactController::class, 'index'])->name('contact.index');
Route::post('/iletisim', [ContactController::class, 'store'])->name('contact.store');
Route::post('/iletisim/track-click', [ContactController::class, 'trackClick'])->name('contact.track');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
