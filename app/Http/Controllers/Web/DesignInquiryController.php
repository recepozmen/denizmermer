<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AiGeneration;
use App\Models\DesignInquiry;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class DesignInquiryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'generation_id' => ['required', 'integer'],
            'consent' => ['accepted'],
            'channel' => ['required', 'in:whatsapp,form'],
        ]);

        $generation = AiGeneration::with('product')->findOrFail($data['generation_id']);
        abort_unless($generation->session_id === $request->session()->getId(), 403);
        $number = preg_replace('/[^0-9]/', '', (string) SiteSetting::getValue('whatsapp_number', ''));
        if ($data['channel'] === 'whatsapp' && !$number) {
            return response()->json(['message' => 'WhatsApp numarası henüz tanımlanmamış. Teklif formunu kullanabilirsiniz.'], 422);
        }

        $lock = Cache::lock('design-inquiry:' . $generation->id, 30);
        if (!$lock->get()) return response()->json(['message' => 'Talebiniz hazırlanıyor. Lütfen tekrar deneyin.'], 409);

        try {
            DesignInquiry::purgeExpiredImages();
            $inquiry = DesignInquiry::where('ai_generation_id', $generation->id)->first();
            if (!$inquiry) {
                $path = $generation->generated_image_path;
                $disk = Storage::disk('local');
                $ext = strtolower(pathinfo((string) $path, PATHINFO_EXTENSION));
                if ($generation->status !== 'success' || $generation->cleaned_at || !$generation->expires_at?->isFuture()
                    || !$path || !str_starts_with($path, 'ai-temp/') || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !$disk->exists($path)) {
                    return response()->json(['message' => 'Tasarım artık mevcut değil. Lütfen yeniden oluşturun.'], 410);
                }
                $copy = 'design-inquiries/' . Str::uuid() . '.' . $ext;
                try {
                    if (!$disk->copy($path, $copy)) throw new \RuntimeException('Design copy failed.');
                    $inquiry = DesignInquiry::create([
                        'code' => 'DM-' . strtoupper(Str::random(12)),
                        'ai_generation_id' => $generation->id,
                        'product_name' => $generation->product_name,
                        'product_code' => $generation->product?->product_code,
                        'image_path' => $copy,
                        'consented_at' => now(),
                        'expires_at' => now()->addDays(DesignInquiry::RETENTION_DAYS),
                    ]);
                } catch (Throwable $e) {
                    $disk->delete($copy);
                    throw $e;
                }
            }
            if (!$inquiry->hasImage()) return response()->json(['message' => 'Tasarımın paylaşım süresi dolmuş.'], 410);
            if ($data['channel'] === 'whatsapp' && !$inquiry->whatsapp_prepared_at) {
                $inquiry->update(['whatsapp_prepared_at' => now()]);
            }
            $stone = $inquiry->product_name . ($inquiry->product_code ? ' (' . $inquiry->product_code . ')' : '');
            $message = "Merhaba Dörtyol Mermer, yapay zekâ ile mutfak tezgâhımda {$stone} taşını denedim. Ölçü ve fiyat teklifi almak istiyorum.\nTasarım kodum: {$inquiry->code}";

            return response()->json([
                'code' => $inquiry->code,
                'whatsapp_url' => $number ? 'https://wa.me/' . $number . '?text=' . rawurlencode($message) : null,
                'quote_url' => route('quote.index', ['urun' => $inquiry->product_name, 'tasarim' => $inquiry->code], false),
            ]);
        } finally {
            $lock->release();
        }
    }
}
