<?php

use App\Http\Controllers\Admin\AiManagementController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\CrmController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\UserSecurityController;
use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest / Auth routes
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Two Factor Challenge
    Route::middleware('auth')->group(function () {
        Route::get('/2fa-dogrulama', [AdminAuthController::class, 'showTwoFactorChallenge'])->name('2fa.challenge');
        Route::post('/2fa-dogrulama', [AdminAuthController::class, 'verifyTwoFactor'])->name('2fa.verify');
    });

    // Protected Admin Routes (All authenticated active roles: super_admin, owner, staff)
    Route::middleware(['auth', 'role:super_admin,owner,staff'])->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRM & Müşteriler (All roles)
        Route::prefix('crm')->name('crm.')->group(function () {
            Route::get('/', [CrmController::class, 'index'])->name('index');
            Route::get('/kanban', [CrmController::class, 'kanban'])->name('kanban');
            Route::post('/kanban/status', [CrmController::class, 'updateStatus'])->name('update-status');
            Route::get('/talepler', [CrmController::class, 'requests'])->name('requests');
            Route::post('/talepler/{quoteRequest}/okundu', [CrmController::class, 'markRequestRead'])->name('requests.read');
            Route::get('/mesajlar', [CrmController::class, 'messages'])->name('messages');
            Route::post('/mesajlar/{contactMessage}/okundu', [CrmController::class, 'markMessageRead'])->name('messages.read');
            Route::get('/yeni', [CrmController::class, 'create'])->name('create');
            Route::post('/', [CrmController::class, 'store'])->name('store');
            Route::get('/{customer}', [CrmController::class, 'show'])->name('show');
            Route::get('/{customer}/duzenle', [CrmController::class, 'edit'])->name('edit');
            Route::put('/{customer}', [CrmController::class, 'update'])->name('update');
            Route::delete('/{customer}', [CrmController::class, 'destroy'])->name('destroy');
            Route::post('/{customer}/not', [CrmController::class, 'addNote'])->name('note.store');
            Route::post('/{customer}/dosya', [CrmController::class, 'uploadFile'])->name('file.store');
            Route::delete('/dosya/{file}', [CrmController::class, 'deleteFile'])->name('file.destroy');
        });

        // Teklif Yönetimi (All roles can view/create; owner/super_admin manage approvals)
        Route::prefix('quotes')->name('quotes.')->group(function () {
            Route::get('/', [QuoteController::class, 'index'])->name('index');
            Route::get('/yeni', [QuoteController::class, 'create'])->name('create');
            Route::post('/', [QuoteController::class, 'store'])->name('store');
            Route::get('/{quote}', [QuoteController::class, 'show'])->name('show');
            Route::get('/{quote}/duzenle', [QuoteController::class, 'edit'])->name('edit');
            Route::put('/{quote}', [QuoteController::class, 'update'])->name('update');
            Route::delete('/{quote}', [QuoteController::class, 'destroy'])->name('destroy');
            Route::get('/{quote}/pdf', [QuoteController::class, 'downloadPdf'])->name('pdf');
            Route::post('/{quote}/siparise-donustur', [QuoteController::class, 'convertToOrder'])->name('convert');
        });

        // Sipariş & İş Emirleri
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::get('/{order}', [OrderController::class, 'show'])->name('show');
            Route::put('/{order}', [OrderController::class, 'update'])->name('update');
            Route::delete('/{order}', [OrderController::class, 'destroy'])->name('destroy');
            Route::post('/{order}/is-emri', [OrderController::class, 'createWorkOrder'])->name('work-order.store');
            Route::put('/is-emri/{workOrder}', [OrderController::class, 'updateWorkOrder'])->name('work-order.update');
            Route::post('/is-emri/{workOrder}/stok-dus', [OrderController::class, 'deductStock'])->name('work-order.deduct-stock');
        });

        // Stok Yönetimi
        Route::prefix('stock')->name('stock.')->group(function () {
            Route::get('/', [StockController::class, 'index'])->name('index');
            Route::get('/yeni', [StockController::class, 'create'])->name('create');
            Route::post('/', [StockController::class, 'store'])->name('store');
            Route::get('/{stock}/duzenle', [StockController::class, 'edit'])->name('edit');
            Route::put('/{stock}', [StockController::class, 'update'])->name('update');
            Route::delete('/{stock}', [StockController::class, 'destroy'])->name('destroy');
            Route::post('/{stock}/hareket', [StockController::class, 'addMovement'])->name('movement');
        });

        // İş Takvimi
        Route::prefix('calendar')->name('calendar.')->group(function () {
            Route::get('/', [CalendarController::class, 'index'])->name('index');
            Route::post('/', [CalendarController::class, 'store'])->name('store');
            Route::put('/{appointment}', [CalendarController::class, 'update'])->name('update');
            Route::delete('/{appointment}', [CalendarController::class, 'destroy'])->name('destroy');
        });

        // Profil & 2FA (All roles)
        Route::get('/guvenlik/profil', [UserSecurityController::class, 'profile'])->name('security.profile');
        Route::post('/guvenlik/2fa-olustur', [UserSecurityController::class, 'enableTwoFactor'])->name('security.2fa.enable');
        Route::post('/guvenlik/2fa-onayla', [UserSecurityController::class, 'confirmTwoFactor'])->name('security.2fa.confirm');
        Route::post('/guvenlik/2fa-kapat', [UserSecurityController::class, 'disableTwoFactor'])->name('security.2fa.disable');

        // Owner & Super Admin Only Modules (CMS, Finans, Raporlar, Ayarlar)
        Route::middleware('role:super_admin,owner')->group(function () {
            Route::prefix('akilli-teklifler')->name('design-inquiries.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\DesignInquiryController::class, 'index'])->name('index');
                Route::get('/{inquiry}', [\App\Http\Controllers\Admin\DesignInquiryController::class, 'show'])->name('show');
                Route::get('/{inquiry}/gorsel', [\App\Http\Controllers\Admin\DesignInquiryController::class, 'image'])->name('image');
                Route::put('/{inquiry}', [\App\Http\Controllers\Admin\DesignInquiryController::class, 'update'])->name('update');
            });
            // CMS Modülleri
            Route::prefix('cms')->name('cms.')->group(function () {
                Route::get('/bolumler', [CmsController::class, 'sections'])->name('sections');
                Route::put('/bolumler/{section}', [CmsController::class, 'updateSection'])->name('sections.update');
                Route::post('/bolumler/{section}/sirala', [CmsController::class, 'moveSection'])->name('sections.move');
                Route::post('/bolumler/{section}/gorunurluk', [CmsController::class, 'toggleSection'])->name('sections.toggle');

                Route::get('/ayarlar', [CmsController::class, 'settings'])->name('settings');
                Route::post('/ayarlar', [CmsController::class, 'updateSettings'])->name('settings.update');

                Route::get('/medya', [CmsController::class, 'media'])->name('media');
                Route::post('/medya', [CmsController::class, 'uploadMedia'])->name('media.upload');
                Route::delete('/medya/{media}', [CmsController::class, 'deleteMedia'])->name('media.delete');

                Route::get('/yorumlar', [CmsController::class, 'reviews'])->name('reviews');
                Route::post('/yorumlar', [CmsController::class, 'storeReview'])->name('reviews.store');
                Route::put('/yorumlar/{review}', [CmsController::class, 'updateReview'])->name('reviews.update');
                Route::delete('/yorumlar/{review}', [CmsController::class, 'deleteReview'])->name('reviews.delete');

                Route::get('/sss', [CmsController::class, 'faqs'])->name('faqs');
                Route::post('/sss', [CmsController::class, 'storeFaq'])->name('faqs.store');
                Route::put('/sss/{faq}', [CmsController::class, 'updateFaq'])->name('faqs.update');
                Route::delete('/sss/{faq}', [CmsController::class, 'deleteFaq'])->name('faqs.delete');

                Route::get('/sertifikalar', [CmsController::class, 'certificates'])->name('certificates');
                Route::post('/sertifikalar', [CmsController::class, 'storeCertificate'])->name('certificates.store');
                Route::put('/sertifikalar/{certificate}', [CmsController::class, 'updateCertificate'])->name('certificates.update');
                Route::delete('/sertifikalar/{certificate}', [CmsController::class, 'deleteCertificate'])->name('certificates.delete');
            });

            // Hizmetler
            Route::resource('services', AdminServiceController::class)->except(['show']);
            // Ürünler & Kategoriler
            Route::post('products/categories', [AdminProductController::class, 'storeCategory'])->name('products.categories.store');
            Route::delete('products/categories/{category}', [AdminProductController::class, 'destroyCategory'])->name('products.categories.destroy');
            Route::resource('products', AdminProductController::class)->except(['show']);
            // Projeler
            Route::resource('projects', AdminProjectController::class)->except(['show']);
            // Blog
            Route::post('blog/categories', [AdminBlogController::class, 'storeCategory'])->name('blog.categories.store');
            Route::resource('blog', AdminBlogController::class)->except(['show']);

            // Ön Muhasebe & Finans
            Route::prefix('finance')->name('finance.')->group(function () {
                Route::get('/', [FinanceController::class, 'index'])->name('index');
                Route::post('/islem', [FinanceController::class, 'storeTransaction'])->name('transaction.store');
                Route::delete('/islem/{transaction}', [FinanceController::class, 'destroyTransaction'])->name('transaction.destroy');
                Route::post('/kategori', [FinanceController::class, 'storeCategory'])->name('category.store');
                Route::post('/tedarikci-borc', [FinanceController::class, 'storeSupplierDebt'])->name('supplier-debt.store');
                Route::post('/tedarikci-borc/{debt}/odeme', [FinanceController::class, 'paySupplierDebt'])->name('supplier-debt.pay');
                Route::delete('/tedarikci-borc/{debt}', [FinanceController::class, 'destroySupplierDebt'])->name('supplier-debt.destroy');
                Route::get('/export/excel', [FinanceController::class, 'exportExcel'])->name('export.excel');
                Route::get('/export/pdf', [FinanceController::class, 'exportPdf'])->name('export.pdf');
            });

            // Raporlar & Analitik
            Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

            // Yapay Zekâ Yönetimi
            Route::prefix('yapay-zeka')->name('ai.')->group(function () {
                Route::get('/', [AiManagementController::class, 'index'])->name('index');
                Route::post('/ayarlar', [AiManagementController::class, 'updateSettings'])->name('settings');
                Route::post('/baglanti-testi', [AiManagementController::class, 'testConnection'])->name('test');
                Route::post('/temizle', [AiManagementController::class, 'runCleanup'])->name('cleanup');
            });

            // İşlem Kayıtları & Yedekleme
            Route::get('/guvenlik/kayitlar', [UserSecurityController::class, 'logs'])->name('security.logs');
            Route::get('/guvenlik/yedek-indir', [UserSecurityController::class, 'downloadBackup'])->name('security.backup');
        });

        // Super Admin Only: Kullanıcı & Yetki Yönetimi
        Route::middleware('role:super_admin')->prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserSecurityController::class, 'users'])->name('index');
            Route::post('/', [UserSecurityController::class, 'storeUser'])->name('store');
            Route::put('/{user}', [UserSecurityController::class, 'updateUser'])->name('update');
            Route::delete('/{user}', [UserSecurityController::class, 'destroyUser'])->name('destroy');
        });
    });
});
