<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AiGeneration;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SiteSetting;
use App\Services\GeminiImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class AiDesignerController extends Controller
{
    public function __construct(private GeminiImageService $gemini)
    {
    }

    public function index(Request $request)
    {
        $aiEnabled = (bool) SiteSetting::getValue('ai_enabled', true);
        $apiConfigured = $this->gemini->isConfigured();
        $isAvailable = $aiEnabled && $apiConfigured;

        $products = Product::active()
            ->with('category')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        $categories = ProductCategory::active()->orderBy('sort_order')->get();
        $stoneTypes = $products->pluck('stone_type')->filter()->unique()->values();

        $limits = $this->getRemainingLimits($request);
        $retentionHours = (int) SiteSetting::getValue('ai_retention_hours', 24);
        $preselectedProduct = $request->input('urun');

        return view('pages.ai-designer', compact(
            'aiEnabled',
            'apiConfigured',
            'isAvailable',
            'products',
            'categories',
            'stoneTypes',
            'limits',
            'retentionHours',
            'preselectedProduct'
        ));
    }

    public function generate(Request $request)
    {
        @set_time_limit(150);

        // Honeypot anti-bot
        if ($request->filled('website_url')) {
            return response()->json(['ok' => false, 'message' => 'Geçersiz istek.'], 422);
        }

        if (!((bool) SiteSetting::getValue('ai_enabled', true))) {
            return response()->json(['ok' => false, 'message' => 'Yapay Zekâ ile Tasarla modülü şu anda bakım nedeniyle geçici olarak kapalıdır.'], 503);
        }

        if (!$this->gemini->isConfigured()) {
            return response()->json(['ok' => false, 'message' => 'Yapay zekâ servisi henüz yapılandırılmamıştır. Lütfen daha sonra tekrar deneyin veya doğrudan teklif alın.'], 503);
        }

        $ipHash = $this->makeIpHash($request);
        $sessionId = $request->session()->getId();

        // Eşzamanlı tekrarlanan istek kilidi (aynı kullanıcı/IP aynı anda 1 istek, 180 saniye)
        $lock = Cache::lock('ai_gen_lock_' . $ipHash, 180);
        if (!$lock->get()) {
            return response()->json([
                'ok' => false,
                'message' => 'Önceki tasarım isteğiniz halen işleniyor. Lütfen işlemin tamamlanmasını bekleyin.',
            ], 429);
        }

        $generation = null;
        $lockReleased = false;

        // Zaman aşımı veya beklenmeyen fatal hata durumunda pending kaydını ve kilidi güvenli temizle
        register_shutdown_function(function () use (&$generation, &$lockReleased, $lock) {
            if ($generation && $generation->exists && $generation->status === 'pending') {
                try {
                    $error = error_get_last();
                    $msg = ($error && str_contains($error['message'] ?? '', 'Maximum execution time'))
                        ? 'İstek sunucu çalışma süresi sınırını aştı (zaman aşımı).'
                        : 'İşlem tamamlanmadan kesildi.';
                    $generation->update([
                        'status' => 'failed',
                        'error_message' => $msg,
                    ]);
                } catch (\Throwable $ignored) {
                }
            }
            if (!$lockReleased) {
                try {
                    $lock->release();
                    $lockReleased = true;
                } catch (\Throwable $ignored) {
                }
            }
        });

        try {
            // Aktif devam eden (son 180 sn içinde) pending kayıt varsa mükerrer API isteğini engelle
            $activePending = AiGeneration::where('status', 'pending')
                ->where('created_at', '>=', now()->subSeconds(180))
                ->where(fn ($q) => $q->where('ip_hash', $ipHash)->orWhere('session_id', $sessionId))
                ->exists();
            if ($activePending) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Devam eden bir tasarım işleminiz bulunmaktadır. Lütfen tamamlanmasını bekleyin.',
                ], 429);
            }

            // Eski takılı kalmış (>180 sn) pending kayıtları failed olarak işaretle
            AiGeneration::where('status', 'pending')
                ->where('created_at', '<', now()->subSeconds(180))
                ->update([
                    'status' => 'failed',
                    'error_message' => 'Zaman aşımı nedeniyle sonlandırıldı.',
                ]);
            // Kısa süreli bot / spam rate-limit
            $burstKey = 'ai-burst:' . $ipHash;
            if (RateLimiter::tooManyAttempts($burstKey, 6)) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Çok hızlı ardışık istek gönderildi. Lütfen bir dakika bekleyiniz.',
                ], 429);
            }
            RateLimiter::hit($burstKey, 60);

            // Sunucu taraflı günlük/aylık limit kontrolü
            $limits = $this->getRemainingLimits($request);
            if ($limits['user_remaining'] <= 0) {
                return response()->json([
                    'ok' => false,
                    'message' => "Günlük {$limits['user_daily_limit']} ücretsiz tasarım deneme hakkınızı doldurdunuz. Yarın tekrar deneyebilir veya ücretsiz keşif için bizimle iletişime geçebilirsiniz.",
                    'limits' => $limits,
                ], 429);
            }

            if ($limits['site_daily_remaining'] <= 0 || $limits['site_monthly_remaining'] <= 0) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Sistem günlük veya aylık yapay zekâ tasarım kotasına ulaşmıştır. Lütfen WhatsApp veya Teklif Formu üzerinden bize ulaşın.',
                    'limits' => $limits,
                ], 429);
            }

            $validated = $request->validate([
                'product_id' => ['required', 'integer', 'exists:products,id'],
                'kitchen_image' => ['required_without:upload_token', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
                'upload_token' => ['nullable', 'string', 'max:80'],
                'mask_data' => ['nullable', 'string', 'max:6000000'],
            ], [
                'product_id.required' => 'Lütfen katalogdan bir taş modeli seçiniz.',
                'kitchen_image.required_without' => 'Lütfen mutfak tezgâhınızın bir fotoğrafını yükleyiniz.',
                'kitchen_image.image' => 'Yalnızca geçerli görsel dosyaları yüklenebilir.',
                'kitchen_image.mimes' => 'Desteklenen formatlar: JPG, JPEG, PNG, WEBP.',
                'kitchen_image.max' => 'Fotoğraf boyutu en fazla 8 MB olabilir.',
            ]);

            $product = Product::active()->find($validated['product_id']);
            if (!$product) {
                return response()->json(['ok' => false, 'message' => 'Seçilen taş modeli şu anda aktif değil.'], 422);
            }

            // Orijinal fotoğrafı al veya güvenli session token'dan yeniden kullan
            $uploadToken = $validated['upload_token'] ?? null;
            $sessionUploads = $request->session()->get('ai_uploads', []);
            $originalPath = null;

            if ($request->hasFile('kitchen_image')) {
                $file = $request->file('kitchen_image');
                $info = @getimagesize($file->getRealPath());
                if ($info === false) {
                    return response()->json(['ok' => false, 'message' => 'Geçersiz görsel dosyası.'], 422);
                }

                // GD ile yeniden kodlayarak EXIF / zararlı metadata temizliği ve max 1600px boyutlandırma yap
                $originalPath = $this->sanitizeAndStoreImage($file->getRealPath());
                if (!$originalPath) {
                    return response()->json(['ok' => false, 'message' => 'Görsel işlenirken bir hata oluştu.'], 422);
                }
                $uploadToken = (string) Str::uuid();
                $sessionUploads[$uploadToken] = $originalPath;
                $request->session()->put('ai_uploads', array_slice($sessionUploads, -10, 10, true));
            } elseif ($uploadToken && isset($sessionUploads[$uploadToken]) && Storage::disk('local')->exists($sessionUploads[$uploadToken])) {
                $originalPath = $sessionUploads[$uploadToken];
            } else {
                return response()->json(['ok' => false, 'message' => 'Yüklenen fotoğrafın süresi dolmuş. Lütfen fotoğrafı yeniden yükleyin.'], 422);
            }

            // Opsiyonel yüzey işaretleme maskesi
            $maskPath = null;
            if (!empty($validated['mask_data'])) {
                $maskPath = $this->storeCanvasMask($validated['mask_data']);
            }

            $retentionHours = max(1, (int) SiteSetting::getValue('ai_retention_hours', 24));
            $model = $this->gemini->getActiveModel();
            $estimatedCost = (float) SiteSetting::getValue('ai_estimated_cost_usd', 0.039);

            $generation = AiGeneration::create([
                'session_id' => $sessionId,
                'ip_hash' => $ipHash,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'model_used' => $model,
                'original_image_path' => $originalPath,
                'mask_image_path' => $maskPath,
                'has_mask' => $maskPath !== null,
                'status' => 'pending',
                'estimated_cost_usd' => 0,
                'expires_at' => now()->addHours($retentionHours),
            ]);

            $result = $this->gemini->generateCountertopDesign($originalPath, $product, $maskPath);

            if ($result['success']) {
                $generation->update([
                    'status' => 'success',
                    'api_completed' => true,
                    'generated_image_path' => $result['path'],
                    'duration_ms' => $result['duration_ms'],
                    'estimated_cost_usd' => $estimatedCost,
                ]);

                $this->cleanupExpiredOpportunistically();

                $updatedLimits = $this->getRemainingLimits($request);

                return response()->json([
                    'ok' => true,
                    'generation_id' => $generation->id,
                    'upload_token' => $uploadToken,
                    'original_url' => URL::temporarySignedRoute('ai-designer.preview', $generation->expires_at, ['generation' => $generation->id, 'variant' => 'once'], absolute: false),
                    'generated_url' => URL::temporarySignedRoute('ai-designer.preview', $generation->expires_at, ['generation' => $generation->id, 'variant' => 'sonra'], absolute: false),
                    'download_url' => URL::temporarySignedRoute('ai-designer.download', $generation->expires_at, ['generation' => $generation->id], absolute: false),
                    'product' => [
                        'id' => $product->id,
                        'name' => $product->name,
                        'code' => $product->product_code,
                        'stone_type' => $product->stone_type,
                        'color' => $product->color,
                        'has_texture_reference' => (bool) ($result['has_texture_reference'] ?? false),
                        'catalog_url' => route('catalog.show', $product->slug),
                        'quote_url' => route('quote.index', ['urun' => $product->name]),
                    ],
                    'limits' => $updatedLimits,
                ]);
            }

            $generation->update([
                'status' => 'failed',
                'api_completed' => (bool) ($result['api_completed'] ?? false),
                'estimated_cost_usd' => !empty($result['api_completed']) ? $estimatedCost : 0,
                'error_message' => $result['error'] ?? 'Bilinmeyen API hatası',
                'duration_ms' => $result['duration_ms'] ?? 0,
            ]);

            return response()->json([
                'ok' => false,
                'message' => $result['error'] ?? 'Tasarım oluşturulamadı.',
                'upload_token' => $uploadToken,
                'limits' => $this->getRemainingLimits($request),
            ], 502);
        } finally {
            if (!$lockReleased) {
                $lock->release();
                $lockReleased = true;
            }
        }
    }

    public function preview(Request $request, AiGeneration $generation, string $variant)
    {
        $this->authorizeImageAccess($request, $generation);
        $path = $variant === 'once' ? $generation->original_image_path : $generation->generated_image_path;
        abort_unless($path && str_starts_with($path, 'ai-temp/') && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function authorizeImageAccess(Request $request, AiGeneration $generation): void
    {
        abort_unless($request->hasValidSignature(false) && $generation->session_id === $request->session()->getId(), 403);
        abort_if($generation->status !== 'success' || $generation->cleaned_at || !$generation->expires_at || $generation->expires_at->isPast(), 404);
    }

    public function download(Request $request, AiGeneration $generation)
    {
        $this->authorizeImageAccess($request, $generation);

        if (!$generation->generated_image_path || !str_starts_with($generation->generated_image_path, 'ai-temp/') || !Storage::disk('local')->exists($generation->generated_image_path)) {
            abort(404, 'Görsel bulunamadı veya saklama süresi dolduğu için silindi.');
        }

        $ext = pathinfo($generation->generated_image_path, PATHINFO_EXTENSION) ?: 'png';
        $filename = 'dortyol-mermer-' . Str::slug($generation->product_name) . '.' . $ext;
        return Storage::disk('local')->download($generation->generated_image_path, $filename, ['Cache-Control' => 'private, no-store']);
    }

    private function getRemainingLimits(Request $request): array
    {
        $ipHash = $this->makeIpHash($request);
        $sessionId = $request->session()->getId();

        $userDailyLimit = max(1, (int) SiteSetting::getValue('ai_user_daily_limit', 3));
        $siteDailyLimit = max(1, (int) SiteSetting::getValue('ai_daily_limit', 100));
        $siteMonthlyLimit = max(1, (int) SiteSetting::getValue('ai_monthly_limit', 1000));

        // Başarılı üretimler + aktif bekleyenler (son 180 sn) kullanıcının günlük denemesinden düşülür
        $userUsedToday = AiGeneration::whereDate('created_at', today())
            ->where(function ($q) {
                $q->where('status', 'success')
                  ->orWhere('api_completed', true)
                  ->orWhere(fn ($sub) => $sub->where('status', 'pending')->where('created_at', '>=', now()->subSeconds(180)));
            })
            ->where(fn ($q) => $q->where('ip_hash', $ipHash)->orWhere('session_id', $sessionId))
            ->count();

        $siteUsedToday = AiGeneration::whereDate('created_at', today())
            ->where(fn ($q) => $q->where('status', 'success')->orWhere('api_completed', true)->orWhere(fn ($sub) => $sub->where('status', 'pending')->where('created_at', '>=', now()->subSeconds(180))))
            ->count();

        $siteUsedMonth = AiGeneration::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->where(fn ($q) => $q->where('status', 'success')->orWhere('api_completed', true)->orWhere(fn ($sub) => $sub->where('status', 'pending')->where('created_at', '>=', now()->subSeconds(180))))
            ->count();

        return [
            'user_daily_limit' => $userDailyLimit,
            'user_used_today' => $userUsedToday,
            'user_remaining' => max(0, $userDailyLimit - $userUsedToday),
            'site_daily_limit' => $siteDailyLimit,
            'site_daily_remaining' => max(0, $siteDailyLimit - $siteUsedToday),
            'site_monthly_limit' => $siteMonthlyLimit,
            'site_monthly_remaining' => max(0, $siteMonthlyLimit - $siteUsedMonth),
        ];
    }

    private function makeIpHash(Request $request): string
    {
        return hash('sha256', (string) $request->ip() . '|' . config('app.key'));
    }

    private function sanitizeAndStoreImage(string $tmpPath): ?string
    {
        $raw = @file_get_contents($tmpPath);
        if ($raw === false) {
            return null;
        }
        $src = @imagecreatefromstring($raw);
        if (!$src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $maxDim = 1600;

        if ($w > $maxDim || $h > $maxDim) {
            $ratio = min($maxDim / $w, $maxDim / $h);
            $nw = max(1, (int) round($w * $ratio));
            $nh = max(1, (int) round($h * $ratio));
            $dst = imagecreatetruecolor($nw, $nh);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($src);
            $src = $dst;
        }

        ob_start();
        imagejpeg($src, null, 88);
        $jpegBytes = ob_get_clean();
        imagedestroy($src);

        if (!$jpegBytes) {
            return null;
        }

        $path = 'ai-temp/uploads/' . date('Ymd') . '/' . Str::uuid() . '.jpg';
        return Storage::disk('local')->put($path, $jpegBytes) ? $path : null;
    }

    private function storeCanvasMask(string $dataUri): ?string
    {
        if (!preg_match('/^data:image\/png;base64,([A-Za-z0-9+\/=]+)$/', $dataUri, $matches)) {
            return null;
        }
        $raw = base64_decode($matches[1], true);
        if ($raw === false || strlen($raw) > 4 * 1024 * 1024) {
            return null;
        }
        $im = @imagecreatefromstring($raw);
        if (!$im) {
            return null;
        }
        imagedestroy($im);

        $path = 'ai-temp/masks/' . date('Ymd') . '/' . Str::uuid() . '.png';
        return Storage::disk('local')->put($path, $raw) ? $path : null;
    }

    private function cleanupExpiredOpportunistically(): void
    {
        $expired = AiGeneration::expiredUnclaimed()->limit(10)->get();
        foreach ($expired as $rec) {
            foreach ([$rec->original_image_path, $rec->mask_image_path, $rec->generated_image_path] as $p) {
                if ($p && str_starts_with($p, 'ai-temp/')) {
                    $stillUsed = AiGeneration::where('id', '!=', $rec->id)->whereNull('cleaned_at')
                        ->where('expires_at', '>', now())->where(fn ($q) => $q->where('original_image_path', $p)->orWhere('mask_image_path', $p)->orWhere('generated_image_path', $p))->exists();
                    if (!$stillUsed) {
                        Storage::disk('local')->delete($p);
                        Storage::disk('public')->delete($p); // legacy files from older installations
                    }
                }
            }
            $rec->update(['cleaned_at' => now()]);
        }
    }
}
