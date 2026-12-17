<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\DesignInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DesignInquiryController extends Controller
{
    public function index(Request $request)
    {
        DesignInquiry::purgeExpiredImages();
        $search = trim((string) $request->input('q', ''));
        $inquiries = DesignInquiry::with('customer')->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
            ->where('code', 'like', '%' . $search . '%')->orWhere('product_name', 'like', '%' . $search . '%')
            ->orWhere('product_code', 'like', '%' . $search . '%')))->latest()->paginate(25)->withQueryString();
        return view('admin.design-inquiries.index', compact('inquiries', 'search'));
    }

    public function show(DesignInquiry $inquiry)
    {
        DesignInquiry::purgeExpiredImages();
        $inquiry->refresh()->load('customer');
        return view('admin.design-inquiries.show', compact('inquiry'));
    }

    public function image(DesignInquiry $inquiry)
    {
        abort_unless($inquiry->hasImage(), 404);
        return Storage::disk('local')->response($inquiry->image_path, null, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function update(Request $request, DesignInquiry $inquiry)
    {
        $data = $request->validate(['customer_phone' => ['nullable', 'string', 'max:30'], 'contacted' => ['nullable', 'boolean']]);
        if (!empty($data['customer_phone'])) {
            $phone = preg_replace('/\D/', '', $data['customer_phone']);
            $matches = Customer::whereNotNull('phone')->get(['id', 'phone'])->filter(fn ($c) => preg_replace('/\D/', '', $c->phone) === $phone);
            if ($phone === '' || $matches->count() !== 1) return back()->withErrors(['customer_phone' => 'Bu numarayla tek bir CRM müşterisi bulunamadı. Numarayı müşteri kartındaki biçimiyle kontrol edin.']);
            $inquiry->customer_id = $matches->first()->id;
        }
        if (!empty($data['contacted']) && !$inquiry->contacted_at) $inquiry->contacted_at = now();
        $inquiry->save();
        return back()->with('success', 'Tasarım talebi güncellendi.');
    }
}
