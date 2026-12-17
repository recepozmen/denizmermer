<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TransactionsExport;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Order;
use App\Models\SiteSetting;
use App\Models\SupplierDebt;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate, $period] = $this->resolvePeriod($request);

        $transactionsQuery = Transaction::with(['category', 'customer', 'order'])
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()]);

        if ($typeFilter = $request->input('type')) {
            $transactionsQuery->where('type', $typeFilter);
        }
        if ($methodFilter = $request->input('payment_method')) {
            $transactionsQuery->where('payment_method', $methodFilter);
        }

        $transactions = $transactionsQuery->orderByDesc('date')->orderByDesc('id')->paginate(25)->withQueryString();

        // Dönemsel finansal özet (Satış cirosu ile tahsilatlar ayrı tutulur!)
        $periodSalesTurnover = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$startDate->copy()->startOfDay(), $endDate->copy()->endOfDay()])
            ->sum('total_amount');

        $periodIncome = Transaction::where('type', 'income')
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->sum('amount');

        $periodCollections = Transaction::where('type', 'income')
            ->where('is_collection', true)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->sum('amount');

        $periodDeposits = Transaction::where('type', 'income')
            ->where('is_deposit', true)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->sum('amount');

        $periodExpense = Transaction::where('type', 'expense')
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->sum('amount');

        $periodNet = $periodIncome - $periodExpense;

        // Kasa/Banka Dağılımı
        $cashBalance = Transaction::where('payment_method', 'cash')->where('type', 'income')->sum('amount')
            - Transaction::where('payment_method', 'cash')->where('type', 'expense')->sum('amount');
        $bankBalance = Transaction::whereIn('payment_method', ['bank_transfer', 'credit_card'])->where('type', 'income')->sum('amount')
            - Transaction::whereIn('payment_method', ['bank_transfer', 'credit_card'])->where('type', 'expense')->sum('amount');

        // Müşteri Alacakları & Tedarikçi Borçları
        $customerReceivables = Order::with('customer')
            ->where('status', '!=', 'cancelled')
            ->where('remaining_amount', '>', 0)
            ->get();
        $totalCustomerReceivables = $customerReceivables->sum('remaining_amount');

        $supplierDebts = SupplierDebt::orderBy('due_date')->get();
        $totalSupplierDebts = $supplierDebts->sum(fn ($d) => $d->remaining_amount);

        // İş Bazlı Kârlılık
        $jobProfitability = Order::with(['customer', 'workOrders', 'transactions'])
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($order) {
                $cost = $order->workOrders->sum('cost') + $order->transactions->where('type', 'expense')->sum('amount');
                return [
                    'order' => $order,
                    'cost' => $cost,
                    'profit' => (float) $order->total_amount - (float) $cost,
                ];
            });

        // Grafik verisi (seçili tarih aralığında gün/ay bazlı)
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];
        $daysDiff = $startDate->diffInDays($endDate);
        if ($daysDiff <= 31) {
            $cursor = $startDate->copy();
            while ($cursor->lte($endDate)) {
                $chartLabels[] = $cursor->format('d.m');
                $chartIncome[] = (float) Transaction::where('type', 'income')->whereDate('date', $cursor->toDateString())->sum('amount');
                $chartExpense[] = (float) Transaction::where('type', 'expense')->whereDate('date', $cursor->toDateString())->sum('amount');
                $cursor->addDay();
            }
        } else {
            $cursor = $startDate->copy()->startOfMonth();
            while ($cursor->lte($endDate)) {
                $chartLabels[] = $cursor->translatedFormat('M Y');
                $chartIncome[] = (float) Transaction::where('type', 'income')->whereYear('date', $cursor->year)->whereMonth('date', $cursor->month)->sum('amount');
                $chartExpense[] = (float) Transaction::where('type', 'expense')->whereYear('date', $cursor->year)->whereMonth('date', $cursor->month)->sum('amount');
                $cursor->addMonth();
            }
        }

        $categories = TransactionCategory::where('is_active', true)->orderBy('type')->orderBy('name')->get();
        $orders = Order::with('customer')->where('status', '!=', 'cancelled')->latest()->get();
        $customers = Customer::orderBy('first_name')->get();

        return view('admin.finance.index', compact(
            'transactions',
            'period',
            'startDate',
            'endDate',
            'periodSalesTurnover',
            'periodIncome',
            'periodCollections',
            'periodDeposits',
            'periodExpense',
            'periodNet',
            'cashBalance',
            'bankBalance',
            'customerReceivables',
            'totalCustomerReceivables',
            'supplierDebts',
            'totalSupplierDebts',
            'jobProfitability',
            'chartLabels',
            'chartIncome',
            'chartExpense',
            'categories',
            'orders',
            'customers'
        ));
    }

    public function storeTransaction(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'category_id' => ['nullable', \Illuminate\Validation\Rule::exists('transaction_categories', 'id')->where(fn ($query) => $query->where('type', $request->input('type'))->where('is_active', true))],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:cash,bank_transfer,credit_card,check,other'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'order_id' => ['nullable', 'exists:orders,id'],
            'date' => ['required', 'date'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $isDeposit = $data['type'] === 'income' && $request->boolean('is_deposit');
        $isCollection = $data['type'] === 'income' && ($request->boolean('is_collection') || $isDeposit || !empty($data['order_id']));

        DB::transaction(function () use ($data, $isDeposit, $isCollection) {
            $order = !empty($data['order_id']) ? Order::lockForUpdate()->find($data['order_id']) : null;
            $customerId = $data['customer_id'] ?? $order?->customer_id;

            $tx = Transaction::create([
                'type' => $data['type'],
                'category_id' => $data['category_id'] ?? null,
                'description' => $data['description'],
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'customer_id' => $customerId,
                'order_id' => $order?->id,
                'date' => $data['date'],
                'is_deposit' => $isDeposit,
                'is_collection' => $isCollection,
                'reference_number' => $data['reference_number'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            if ($order && $isCollection && $data['type'] === 'income') {
                $this->recalculateOrderPayments($order);
            }

            ActivityLog::record('transaction_created', $tx);
        });

        return back()->with('success', 'Finansal işlem kaydedildi.');
    }

    public function destroyTransaction(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            $order = $transaction->order;
            ActivityLog::record('transaction_deleted', $transaction);
            $transaction->delete();
            if ($order) {
                $this->recalculateOrderPayments($order);
            }
        });

        return back()->with('success', 'İşlem kaydı silindi ve bakiye güncellendi.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:income,expense'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);
        TransactionCategory::create($data + ['is_active' => true]);
        return back()->with('success', 'Finans kategorisi eklendi.');
    }

    public function storeSupplierDebt(Request $request)
    {
        $data = $request->validate([
            'supplier_name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:255'],
            'total_amount' => ['required', 'numeric', 'min:0.01'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        SupplierDebt::create($data + [
            'paid_amount' => 0,
            'status' => 'unpaid',
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Tedarikçi borcu eklendi.');
    }

    public function paySupplierDebt(Request $request, SupplierDebt $debt)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:cash,bank_transfer,credit_card,check,other'],
            'date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($debt, $data) {
            $payAmount = min($debt->remaining_amount, (float) $data['amount']);
            $newPaid = (float) $debt->paid_amount + $payAmount;
            $status = $newPaid >= (float) $debt->total_amount ? 'paid' : 'partial';

            $debt->update([
                'paid_amount' => $newPaid,
                'status' => $status,
            ]);

            $cat = TransactionCategory::where('name', 'Tedarikçi Ödemesi')->first();
            Transaction::create([
                'type' => 'expense',
                'category_id' => $cat?->id,
                'description' => 'Tedarikçi Ödemesi: ' . $debt->supplier_name . ' (' . $debt->description . ')',
                'amount' => $payAmount,
                'payment_method' => $data['payment_method'],
                'date' => $data['date'],
                'created_by' => Auth::id(),
            ]);
        });

        return back()->with('success', 'Tedarikçi ödemesi gider olarak kaydedildi.');
    }

    public function destroySupplierDebt(SupplierDebt $debt)
    {
        $debt->delete();
        return back()->with('success', 'Tedarikçi borç kaydı silindi.');
    }

    public function exportExcel(Request $request)
    {
        [$startDate, $endDate] = $this->resolvePeriod($request);
        $transactions = Transaction::with(['category', 'customer', 'order'])
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderByDesc('date')
            ->get();

        $filename = 'dortyol-mermer-finans-' . $startDate->format('Ymd') . '-' . $endDate->format('Ymd') . '.xlsx';
        $bytes = Excel::raw(new TransactionsExport($transactions), \Maatwebsite\Excel\Excel::XLSX);
        return response($bytes, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($bytes),
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function exportPdf(Request $request)
    {
        [$startDate, $endDate] = $this->resolvePeriod($request);
        $transactions = Transaction::with(['category', 'customer', 'order'])
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderByDesc('date')
            ->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $settings = SiteSetting::pluck('value', 'key')->toArray();

        $logoData = \App\Support\BrandAssets::pdfLogo($settings['logo_path'] ?? null);
        $pdf = Pdf::loadView('admin.finance.pdf', compact('transactions', 'totalIncome', 'totalExpense', 'startDate', 'endDate', 'settings', 'logoData'))
            ->setPaper('a4', 'landscape');

        $response = $pdf->download('dortyol-mermer-finans-raporu.pdf');
        $response->headers->set('Cache-Control', 'private, no-store');
        return $response;
    }

    private function recalculateOrderPayments(Order $order): void
    {
        $paid = (float) $order->transactions()->where('type', 'income')->where('is_collection', true)->sum('amount');
        $deposits = (float) $order->transactions()->where('type', 'income')->where('is_deposit', true)->sum('amount');
        $remaining = max(0, (float) $order->total_amount - $paid);

        $order->update([
            'paid_amount' => $paid,
            'deposit_amount' => $deposits,
            'remaining_amount' => $remaining,
        ]);

        if ($order->customer) {
            $customerPaid = $order->customer->orders()->where('status', '!=', 'cancelled')->sum('paid_amount');
            $order->customer->update(['total_paid' => $customerPaid]);
        }
    }

    private function resolvePeriod(Request $request): array
    {
        $period = $request->input('period', 'monthly');
        $now = Carbon::now();

        return match($period) {
            'daily'   => [$now->copy()->startOfDay(), $now->copy()->endOfDay(), 'daily'],
            'weekly'  => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek(), 'weekly'],
            '3m'      => [$now->copy()->subMonths(3)->startOfDay(), $now->copy()->endOfDay(), '3m'],
            '6m'      => [$now->copy()->subMonths(6)->startOfDay(), $now->copy()->endOfDay(), '6m'],
            'yearly'  => [$now->copy()->startOfYear(), $now->copy()->endOfYear(), 'yearly'],
            'custom'  => [
                Carbon::parse($request->input('start_date', $now->copy()->startOfMonth()->toDateString())),
                Carbon::parse($request->input('end_date', $now->toDateString())),
                'custom',
            ],
            default   => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), 'monthly'],
        };
    }
}
