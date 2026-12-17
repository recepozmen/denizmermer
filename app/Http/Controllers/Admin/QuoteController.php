<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\WorkOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $query = Quote::with('customer');
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('quote_number', 'like', '%'.$search.'%')->orWhereHas('customer', function ($customer) use ($search) {
                    foreach (preg_split('/\s+/', $search) as $part) {
                        $customer->where(fn($name) => $name->where('first_name', 'like', '%'.$part.'%')->orWhere('last_name', 'like', '%'.$part.'%')->orWhere('phone', 'like', '%'.$part.'%'));
                    }
                });
            });
        }
        $quotes = $query->latest()->paginate(20)->withQueryString();
        return view('admin.quotes.index', compact('quotes'));
    }

    public function create(Request $request)
    {
        $customers = Customer::orderBy('first_name')->get();
        if ($request->boolean('customers')) {
            return response()->json($customers->map(fn($c) => ['id'=>$c->id, 'text'=>$c->full_name.' ('.$c->phone.')']))->header('Cache-Control', 'private, no-store');
        }
        $products = Product::active()->orderBy('name')->get();
        $selectedCustomerId = $request->input('customer_id');

        return view('admin.quotes.form', [
            'quote' => new Quote([
                'customer_id' => $selectedCustomerId,
                'tax_rate' => 20,
                'validity_date' => now()->addDays(15),
                'payment_terms' => '%50 Kapora, %50 Montaj Tesliminde',
                'status' => 'draft',
                'items' => [['product' => '', 'description' => '', 'qty' => 1, 'unit' => 'm²', 'unit_price' => 0, 'total' => 0]],
            ]),
            'customers' => $customers,
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->prepareQuoteData($request);
        $data['created_by'] = Auth::id();
        $quote = Quote::create($data);

        if ($quote->customer && in_array($quote->customer->status, ['new', 'contacted', 'surveyed'])) {
            $quote->customer->update(['status' => 'quoted', 'last_contact_at' => now()]);
        }

        ActivityLog::record('quote_created', $quote);
        return redirect()->route('admin.quotes.show', $quote)->with('success', 'Fiyat teklifi oluşturuldu.');
    }

    public function show(Request $request, Quote $quote)
    {
        $quote->load(['customer', 'createdBy', 'order']);
        if ($request->boolean('preview')) {
            $settings = SiteSetting::pluck('value', 'key')->toArray();
            $logoData = \App\Support\BrandAssets::pdfLogo($settings['logo_path'] ?? null);
            $browserPreview = true;
            return response()->view('admin.quotes.pdf', compact('quote', 'settings', 'logoData', 'browserPreview'))->header('Cache-Control', 'private, no-store');
        }
        $services = Service::active()->orderBy('sort_order')->get();
        return view('admin.quotes.show', compact('quote', 'services'));
    }

    public function edit(Quote $quote)
    {
        $customers = Customer::orderBy('first_name')->get();
        $products = Product::active()->orderBy('name')->get();
        return view('admin.quotes.form', compact('quote', 'customers', 'products'));
    }

    public function update(Request $request, Quote $quote)
    {
        $data = $this->prepareQuoteData($request);
        $quote->update($data);
        ActivityLog::record('quote_updated', $quote);
        return redirect()->route('admin.quotes.show', $quote)->with('success', 'Teklif güncellendi.');
    }

    public function destroy(Quote $quote)
    {
        ActivityLog::record('quote_deleted', $quote);
        $quote->delete();
        return redirect()->route('admin.quotes.index')->with('success', 'Teklif silindi.');
    }

    public function downloadPdf(Request $request, Quote $quote)
    {
        $quote->load(['customer', 'createdBy']);
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        $logoData = \App\Support\BrandAssets::pdfLogo($settings['logo_path'] ?? null);
        try {
            @set_time_limit(90);
            $pdf = Pdf::loadView('admin.quotes.pdf', compact('quote', 'settings', 'logoData'))->setPaper('a4', 'portrait');
            $filename = preg_replace('/[^A-Za-z0-9_-]/', '-', $quote->quote_number ?: 'teklif-' . $quote->id) . '.pdf';
            $response = $request->boolean('onizle') ? $pdf->stream($filename) : $pdf->download($filename);
            $response->headers->set('Cache-Control', 'private, no-store');
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            return $response;
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('admin.quotes.show', $quote)->with('error', 'PDF oluşturulamadı. Sunucu kayıtlarına hata eklendi; lütfen tekrar deneyin.');
        }
    }

    public function convertToOrder(Request $request, Quote $quote)
    {
        if ($quote->order) {
            return redirect()->route('admin.orders.show', $quote->order)->with('info', 'Bu teklif zaten siparişe dönüştürülmüş.');
        }

        $request->validate([
            'service_id' => ['nullable', 'exists:services,id'],
            'delivery_date' => ['nullable', 'date'],
        ]);

        $order = DB::transaction(function () use ($quote, $request) {
            $order = Order::create([
                'customer_id' => $quote->customer_id,
                'quote_id' => $quote->id,
                'service_id' => $request->input('service_id'),
                'created_by' => Auth::id(),
                'status' => 'confirmed',
                'total_amount' => $quote->total,
                'deposit_amount' => 0,
                'paid_amount' => 0,
                'remaining_amount' => $quote->total,
                'delivery_date' => $request->input('delivery_date') ?? now()->addDays(7),
                'address' => $quote->customer?->address,
                'notes' => $quote->notes,
            ]);

            WorkOrder::create([
                'order_id' => $order->id,
                'customer_id' => $quote->customer_id,
                'assigned_to' => $quote->customer?->assigned_to ?? Auth::id(),
                'status' => 'confirmed',
                'items' => $quote->items,
                'measurements' => ['not' => $quote->customer?->measurement_notes],
                'due_date' => $order->delivery_date,
                'notes' => $quote->notes,
            ]);

            $quote->update(['status' => 'converted']);

            if ($quote->customer) {
                $totalSales = $quote->customer->orders()->where('status', '!=', 'cancelled')->sum('total_amount');
                $quote->customer->update([
                    'status' => 'confirmed',
                    'total_sales' => $totalSales,
                    'last_contact_at' => now(),
                ]);
            }

            ActivityLog::record('quote_converted_to_order', $order);
            return $order;
        });

        return redirect()->route('admin.orders.show', $order)->with('success', 'Teklif onaylandı ve sipariş + iş emri oluşturuldu.');
    }

    private function prepareQuoteData(Request $request): array
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit' => ['required', 'string', 'max:30'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'labor_cost' => ['nullable', 'numeric', 'min:0'],
            'installation_cost' => ['nullable', 'numeric', 'min:0'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'payment_terms' => ['nullable', 'string', 'max:255'],
            'validity_date' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,sent,approved,rejected,converted'],
            'notes' => ['nullable', 'string'],
            'internal_notes' => ['nullable', 'string'],
        ]);

        $items = [];
        $subtotal = 0;
        foreach ($validated['items'] as $row) {
            $lineTotal = round((float) $row['qty'] * (float) $row['unit_price'], 2);
            $items[] = [
                'product' => $row['product'],
                'description' => $row['description'] ?? '',
                'qty' => (float) $row['qty'],
                'unit' => $row['unit'],
                'unit_price' => (float) $row['unit_price'],
                'total' => $lineTotal,
            ];
            $subtotal += $lineTotal;
        }

        $discountPercent = (float) ($validated['discount_percent'] ?? 0);
        $discountAmount = $discountPercent > 0
            ? round($subtotal * ($discountPercent / 100), 2)
            : (float) ($validated['discount_amount'] ?? 0);
        $discountAmount = min($subtotal, $discountAmount);

        $labor = (float) ($validated['labor_cost'] ?? 0);
        $installation = (float) ($validated['installation_cost'] ?? 0);
        $shipping = (float) ($validated['shipping_cost'] ?? 0);

        $taxable = max(0, $subtotal - $discountAmount) + $labor + $installation + $shipping;
        $taxRate = (float) $validated['tax_rate'];
        $taxAmount = round($taxable * ($taxRate / 100), 2);
        $total = round($taxable + $taxAmount, 2);

        return [
            'customer_id' => $validated['customer_id'],
            'items' => $items,
            'subtotal' => $subtotal,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'labor_cost' => $labor,
            'installation_cost' => $installation,
            'shipping_cost' => $shipping,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'payment_terms' => $validated['payment_terms'] ?? null,
            'validity_date' => $validated['validity_date'] ?? null,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'internal_notes' => $validated['internal_notes'] ?? null,
        ];
    }
}
