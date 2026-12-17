<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactClick;
use App\Models\Customer;
use App\Models\Order;
use App\Models\PageView;
use App\Models\Product;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $days = (int) $request->input('days', 30);
        $since = Carbon::now()->subDays($days)->startOfDay();

        // Ziyaretçi İstatistikleri
        $dailyVisitors = PageView::whereDate('created_at', Carbon::today())->count();
        $periodVisitors = PageView::where('created_at', '>=', $since)->count();

        $topPages = PageView::select('page', DB::raw('count(*) as total'))
            ->where('created_at', '>=', $since)
            ->groupBy('page')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $topProducts = Product::orderByDesc('view_count')->limit(8)->get();

        // En çok talep edilen hizmetler (teklif taleplerinden)
        $topRequestedServices = QuoteRequest::select('service', DB::raw('count(*) as total'))
            ->whereNotNull('service')
            ->groupBy('service')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        // İletişim Buton Tıklamaları vs Gerçekleşen Satışlar (Ayrı değerlendirilir!)
        $whatsappClicks = ContactClick::where('type', 'whatsapp')->where('created_at', '>=', $since)->count();
        $phoneClicks = ContactClick::where('type', 'phone')->where('created_at', '>=', $since)->count();

        $totalQuoteRequests = QuoteRequest::where('created_at', '>=', $since)->count();
        $totalLeads = Customer::where('created_at', '>=', $since)->count();
        $convertedSalesCount = Customer::whereIn('status', ['confirmed', 'completed'])
            ->where('created_at', '>=', $since)
            ->count();
        $conversionRate = $totalLeads > 0 ? round(($convertedSalesCount / $totalLeads) * 100, 1) : 0;

        // Müşteri kazanım kaynakları
        $customerSources = Customer::select('source', DB::raw('count(*) as total'))
            ->groupBy('source')
            ->orderByDesc('total')
            ->get();

        // Hizmet bazlı satış performansı ve kârlılık
        $servicePerformance = Service::with(['orders' => function ($q) {
            $q->where('status', '!=', 'cancelled')->with(['workOrders', 'transactions']);
        }])->get()->map(function ($service) {
            $sales = $service->orders->sum('total_amount');
            $cost = $service->orders->sum(function ($o) {
                return $o->workOrders->sum('cost') + $o->transactions->where('type', 'expense')->sum('amount');
            });
            return [
                'name' => $service->name,
                'order_count' => $service->orders->count(),
                'sales' => $sales,
                'cost' => $cost,
                'profit' => $sales - $cost,
            ];
        })->filter(fn ($row) => $row['order_count'] > 0)->values();

        // Aylık gelir-gider karşılaştırması (son 6 ay)
        $monthlyLabels = [];
        $monthlyIncome = [];
        $monthlyExpense = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $m->translatedFormat('M Y');
            $monthlyIncome[] = (float) Transaction::where('type', 'income')->whereYear('date', $m->year)->whereMonth('date', $m->month)->sum('amount');
            $monthlyExpense[] = (float) Transaction::where('type', 'expense')->whereYear('date', $m->year)->whereMonth('date', $m->month)->sum('amount');
        }

        // Günlük trafik grafiği (son 14 gün)
        $trafficLabels = [];
        $trafficCounts = [];
        for ($i = 13; $i >= 0; $i--) {
            $d = Carbon::now()->subDays($i);
            $trafficLabels[] = $d->format('d.m');
            $trafficCounts[] = PageView::whereDate('created_at', $d->toDateString())->count();
        }

        return view('admin.reports.index', compact(
            'days',
            'dailyVisitors',
            'periodVisitors',
            'topPages',
            'topProducts',
            'topRequestedServices',
            'whatsappClicks',
            'phoneClicks',
            'totalQuoteRequests',
            'totalLeads',
            'convertedSalesCount',
            'conversionRate',
            'customerSources',
            'servicePerformance',
            'monthlyLabels',
            'monthlyIncome',
            'monthlyExpense',
            'trafficLabels',
            'trafficCounts'
        ));
    }
}
