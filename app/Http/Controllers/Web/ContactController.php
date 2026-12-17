<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ContactClick;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\CustomerNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function store(Request $request)
    {
        if ($request->filled('website_url')) {
            return back()->with('success', 'Mesajınız alınmıştır.');
        }

        $key = 'contact-msg:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['rate_limit' => 'Çok fazla mesaj gönderdiniz. Lütfen daha sonra tekrar deneyin.'])->withInput();
        }
        RateLimiter::hit($key, 300);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
            'kvkk_accepted' => ['accepted'],
        ], [
            'name.required' => 'Adınız soyadınız zorunludur.',
            'phone.required' => 'Telefon numaranız zorunludur.',
            'message.required' => 'Mesajınızı yazınız.',
            'kvkk_accepted.accepted' => 'KVKK aydınlatma metnini onaylamanız gerekmektedir.',
        ]);

        $parts = preg_split('/\s+/', trim($validated['name']), 2);
        $cleanPhone = preg_replace('/\s+/', '', $validated['phone']);
        $customer = Customer::whereRaw("REPLACE(phone, ' ', '') = ?", [$cleanPhone])->first();

        if (!$customer) {
            $customer = Customer::create([
                'first_name' => $parts[0] ?? $validated['name'],
                'last_name' => $parts[1] ?? '-',
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'status' => 'new',
                'source' => 'İletişim Formu',
                'service_interest' => $validated['subject'] ?? null,
                'notes' => $validated['message'],
                'kvkk_approved_ip' => $request->ip(),
                'kvkk_approved_at' => now(),
            ]);
        }

        CustomerNote::create([
            'customer_id' => $customer->id,
            'type' => 'note',
            'content' => 'İletişim formundan mesaj: ' . ($validated['subject'] ? "[{$validated['subject']}] " : '') . $validated['message'],
        ]);

        ContactMessage::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'customer_id' => $customer->id,
            'ip' => $request->ip(),
        ]);

        return back()->with('success', 'Mesajınız tarafımıza ulaştı. En kısa sürede dönüş yapılacaktır.');
    }

    public function trackClick(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:whatsapp,phone'],
            'page' => ['nullable', 'string', 'max:255'],
        ]);

        ContactClick::create([
            'type' => $validated['type'],
            'page' => $validated['page'] ?? '/',
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 250),
        ]);

        return response()->json(['status' => 'ok']);
    }
}
