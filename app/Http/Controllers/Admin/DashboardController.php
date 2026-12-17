<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ContactClick;
use App\Models\Customer;
use App\Models\Order;
use App\Models\PageView;
use App\Models\Quote;
use App\Models\QuoteRequest;
use App\Models\StockItem;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        // Satış & Finans (Personel rolü finansal toplamları görmez)
        $dailySales = Order::whereDate('created_at', $today)->where('status', '!=', 'cancelled')->sum('total_amount');
        $monthlySales = Order::where('created_at', '>=', $monthStart)->where('status', '!=', 'cancelled')->sum('total_amount');

        $totalIncome = Transaction::where('type', 'income')->sum('amount');
        $totalExpense = Transaction::where('type', 'expense')->sum('amount');
        $netCash = $totalIncome - $totalExpense;
        $totalCollections = Transaction::where('type', 'income')->where('is_collection', true)->sum('amount');
        $pendingReceivables = Order::where('status', '!=', 'cancelled')->sum('remaining_amount');

        // Operasyonel KPI'lar
        $newRequestsCount = QuoteRequest::where('is_read', false)->count();
        $newCustomersCount = Customer::where('status', 'new')->count();
        $pendingQuotesCount = Quote::whereIn('status', ['draft', 'sent'])->count();
        $ongoingOrdersCount = Order::whereIn('status', ['confirmed', 'measured', 'in_progress', 'ready', 'installation'])->count();
        $overdueOrdersCount = Order::overdue()->count();
        $completedOrdersCount = Order::where('status', 'completed')->count();

        // Yaklaşan & Geciken Randevular
        $upcomingAppointments = Appointment::with('customer')
            ->where('status', 'pending')
            ->orderBy('start_at')
            ->limit(6)
            ->get();

        // Kritik Stok Uyarıları
        $lowStockItems = StockItem::where('is_active', true)
            ->whereColumn('available_sqm', '<=', 'min_quantity')
            ->get();

        // Web İstatistikleri (son 30 gün)
        $visitors30d = PageView::where('created_at', '>=', now()->subDays(30))->count();
        $whatsappClicks30d = ContactClick::where('type', 'whatsapp')->where('created_at', '>=', now()->subDays(30))->count();
        $phoneClicks30d = ContactClick::where('type', 'phone')->where('created_at', '>=', now()->subDays(30))->count();

        // Son 6 ay gelir-gider grafiği
        $monthsLabels = [];
        $incomeSeries = [];
        $expenseSeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $monthsLabels[] = $m->translatedFormat('M Y');
            $incomeSeries[] = (float) Transaction::where('type', 'income')
                ->whereYear('date', $m->year)
                ->whereMonth('date', $m->month)
                ->sum('amount');
            $expenseSeries[] = (float) Transaction::where('type', 'expense')
                ->whereYear('date', $m->year)
                ->whereMonth('date', $m->month)
                ->sum('amount');
        }

        $recentOrders = Order::with('customer')->latest()->limit(5)->get();
        $recentRequests = QuoteRequest::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'user',
            'dailySales',
            'monthlySales',
            'totalIncome',
            'totalExpense',
            'netCash',
            'totalCollections',
            'pendingReceivables',
            'newRequestsCount',
            'newCustomersCount',
            'pendingQuotesCount',
            'ongoingOrdersCount',
            'completedOrdersCount',
            'overdueOrdersCount',
            'upcomingAppointments',
            'lowStockItems',
            'visitors30d',
            'whatsappClicks30d',
            'phoneClicks30d',
            'monthsLabels',
            'incomeSeries',
            'expenseSeries',
            'recentOrders',
            'recentRequests'
        ));
    }
}
