<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerNote;
use App\Models\DesignInquiry;
use App\Models\Product;
use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class QuoteRequestController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::active()->orderBy('sort_order')->get();
        $products = Product::active()->orderBy('name')->get();
        $selectedService = $request->input('hizmet');
        $selectedProduct = $request->input('urun');
        $designInquiry = $this->ownedDesign($request, $request->input('tasarim', old('design_code')));
        if ($designInquiry) $selectedProduct = $designInquiry->product_name;

        return view('pages.quote', compact('services', 'products', 'selectedService', 'selectedProduct', 'designInquiry'));
    }

    public function store(Request $request)
    {
        // Honeypot spam koruması
        if ($request->filled('website_url')) {
            return back()->with('success', 'Talebiniz alınmıştır.');
        }

        $key = 'quote-request:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['rate_limit' => 'Kısa süre içinde çok fazla talep gönderdiniz. Lütfen biraz bekleyin.'])->withInput();
        }
        RateLimiter::hit($key, 300);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'service' => ['nullable', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:2000'],
            'design_code' => ['nullable', 'string', 'max:24'],
            'kvkk_accepted' => ['accepted'],
        ], [
            'name.required' => 'Adınız ve soyadınız zorunludur.',
            'phone.required' => 'Telefon numaranız zorunludur.',
            'email.email' => 'Geçerli bir e-posta adresi giriniz.',
            'kvkk_accepted.accepted' => 'KVKK aydınlatma metnini onaylamanız gerekmektedir.',
        ]);

        $designInquiry = $this->ownedDesign($request, $validated['design_code'] ?? null);
        if (!empty($validated['design_code']) && !$designInquiry) {
            return back()->withErrors(['design_code' => 'Tasarım bağlantısı geçersiz veya süresi dolmuş. Tasarımı yeniden oluşturabilirsiniz.'])->withInput($request->except('design_code'));
        }
        if ($designInquiry) {
            $validated['message'] = trim(($validated['message'] ?? '') . "\nTasarım kodu: " . $designInquiry->code);
            $validated['service'] = 'Ürün: ' . $designInquiry->product_name;
        }

        // İsim ayrıştırma
        $parts = preg_split('/\s+/', trim($validated['name']), 2);
        $firstName = $parts[0] ?? $validated['name'];
        $lastName = $parts[1] ?? '-';

        // CRM'de mevcut müşteri var mı telefonla kontrol et, yoksa otomatik oluştur
        $cleanPhone = preg_replace('/\s+/', '', $validated['phone']);
        $customer = Customer::whereRaw("REPLACE(phone, ' ', '') = ?", [$cleanPhone])->first();

        if (!$customer) {
            $customer = Customer::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'city' => $validated['city'] ?? 'Dörtyol / Hatay',
                'status' => 'new',
                'source' => 'Web Teklif Formu',
                'service_interest' => $validated['service'] ?? null,
                'notes' => $validated['message'] ?? null,
                'kvkk_approved_ip' => $request->ip(),
                'kvkk_approved_at' => now(),
                'is_active' => true,
            ]);
        } else {
            $customer->update([
                'last_contact_at' => now(),
                'service_interest' => $validated['service'] ?? $customer->service_interest,
            ]);
        }

        CustomerNote::create([
            'customer_id' => $customer->id,
            'type' => 'note',
            'content' => 'Web teklif formundan yeni talep geldi. Hizmet: ' . ($validated['service'] ?? 'Belirtilmedi') . '. Mesaj: ' . ($validated['message'] ?? '-'),
        ]);

        QuoteRequest::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'service' => $validated['service'] ?? null,
            'city' => $validated['city'] ?? null,
            'message' => $validated['message'] ?? null,
            'is_read' => false,
            'is_converted' => true,
            'customer_id' => $customer->id,
            'ip' => $request->ip(),
            'page' => $request->headers->get('referer'),
        ]);

        if ($designInquiry) {
            $designInquiry->update(['customer_id' => $customer->id, 'form_submitted_at' => now()]);
        }

        return back()->with('success', 'Teklif talebiniz başarıyla alınmıştır. Ustalarımız en kısa sürede sizinle iletişime geçecektir.');
    }

    private function ownedDesign(Request $request, mixed $code): ?DesignInquiry
    {
        if (!is_string($code) || $code === '' || strlen($code) > 24) return null;
        $inquiry = DesignInquiry::where('code', $code)->whereHas('generation', fn ($q) => $q->where('session_id', $request->session()->getId()))->first();
        return $inquiry?->hasImage() ? $inquiry : null;
    }
}
