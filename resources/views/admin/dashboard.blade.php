@extends('layouts.admin')

@section('title', 'Genel Bakış')
@section('page_title', 'Genel Bakış — Dashboard')

@section('content')
<div class="space-y-6">
    <section class="bg-white border border-[#E5E3DC] p-4 rounded-sm"><h2 class="font-bold text-sm mb-3">Hızlı işlemler</h2><div class="flex flex-wrap gap-2"><a class="px-4 py-2 rounded-sm bg-[#C49A22] text-white text-sm font-semibold" href="{{ route('admin.quotes.create') }}">+ Yeni teklif</a><a class="px-4 py-2 rounded-sm border text-sm font-semibold" href="{{ route('admin.crm.create') }}">+ Yeni müşteri</a><a class="px-4 py-2 rounded-sm border text-sm font-semibold" href="{{ route('admin.calendar.index', ['view'=>'day']) }}#new-appointment">+ Randevu</a>@if(auth()->user()->isOwner())<a class="px-4 py-2 rounded-sm border text-sm font-semibold" href="{{ route('admin.finance.index') }}#new-transaction">+ Gelir / gider</a><a class="px-4 py-2 rounded-sm border text-sm font-semibold" href="{{ route('admin.design-inquiries.index') }}">Akıllı teklifler</a>@endif</div></section>
    @if($overdueOrdersCount)<a href="{{ route('admin.orders.index', ['overdue'=>1]) }}" class="block rounded-sm border border-red-200 bg-red-50 text-red-800 p-4 text-sm font-semibold">{{ $overdueOrdersCount }} siparişin teslim tarihi geçti. Geciken işleri görüntüle →</a>@endif
    @if(auth()->user()->isOwner())
    <!-- Financial KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#666666]">Günlük / Aylık Satış</p>
            <p class="text-2xl font-bold text-[#222222] mt-2">{{ number_format($monthlySales, 0, ',', '.') }} ₺</p>
            <p class="text-xs text-[#C49A22] mt-1 font-medium">Bugün: {{ number_format($dailySales, 0, ',', '.') }} ₺</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#666666]">Toplam Gelir / Gider</p>
            <p class="text-2xl font-bold text-emerald-700 mt-2">{{ number_format($totalIncome, 0, ',', '.') }} ₺</p>
            <p class="text-xs text-red-600 mt-1 font-medium">Gider: {{ number_format($totalExpense, 0, ',', '.') }} ₺ (Fark: {{ number_format($netCash, 0, ',', '.') }} ₺)</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#666666]">Gerçekleşen Tahsilatlar</p>
            <p class="text-2xl font-bold text-[#222222] mt-2">{{ number_format($totalCollections, 0, ',', '.') }} ₺</p>
            <p class="text-xs text-[#666666] mt-1">Satış cirosundan ayrı takip edilir</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#666666]">Bekleyen Müşteri Alacakları</p>
            <p class="text-2xl font-bold text-amber-700 mt-2">{{ number_format($pendingReceivables, 0, ',', '.') }} ₺</p>
            <a href="{{ route('admin.finance.index') }}" class="text-xs text-[#C49A22] hover:underline mt-1 inline-block">Finans Detayları &rarr;</a>
        </div>
    </div>
    @endif

    <!-- Operational KPIs -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <a href="{{ route('admin.crm.requests') }}" class="bg-white border border-[#E5E3DC] hover:border-[#C49A22] p-4 rounded-sm transition-smooth">
            <p class="text-[11px] font-semibold uppercase text-[#666666]">Okunmamış Talep</p>
            <p class="text-xl font-bold text-[#C49A22] mt-1">{{ $newRequestsCount }}</p>
        </a>
        <a href="{{ route('admin.crm.index', ['status' => 'new']) }}" class="bg-white border border-[#E5E3DC] hover:border-[#C49A22] p-4 rounded-sm transition-smooth">
            <p class="text-[11px] font-semibold uppercase text-[#666666]">Yeni Müşteri</p>
            <p class="text-xl font-bold text-[#222222] mt-1">{{ $newCustomersCount }}</p>
        </a>
        <a href="{{ route('admin.quotes.index') }}" class="bg-white border border-[#E5E3DC] hover:border-[#C49A22] p-4 rounded-sm transition-smooth">
            <p class="text-[11px] font-semibold uppercase text-[#666666]">Bekleyen Teklif</p>
            <p class="text-xl font-bold text-[#222222] mt-1">{{ $pendingQuotesCount }}</p>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="bg-white border border-[#E5E3DC] hover:border-[#C49A22] p-4 rounded-sm transition-smooth">
            <p class="text-[11px] font-semibold uppercase text-[#666666]">Devam Eden İşler</p>
            <p class="text-xl font-bold text-[#222222] mt-1">{{ $ongoingOrdersCount }}</p>
        </a>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-semibold uppercase text-[#666666]">Tamamlanan İşler</p>
            <p class="text-xl font-bold text-emerald-700 mt-1">{{ $completedOrdersCount }}</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-semibold uppercase text-[#666666]">Son 30 gün sayfa görüntülenmesi</p>
            <p class="text-sm font-bold text-[#222222] mt-1">{{ $visitors30d }} Görüntülenme</p>
            <p class="text-[11px] text-[#666666]">WA: {{ $whatsappClicks30d }} | Tel: {{ $phoneClicks30d }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @if(auth()->user()->isOwner())
        <!-- Interactive Financial Chart -->
        <div class="lg:col-span-8 bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#222222]">Son 6 Ay Gelir — Gider Karşılaştırması</h2>
                <a href="{{ route('admin.finance.index') }}" class="text-xs text-[#C49A22] font-semibold hover:underline">Detaylı Finans &rarr;</a>
            </div>
            <div class="h-64">
                <canvas id="dashboardFinanceChart"></canvas>
            </div>
        </div>
        @endif

        <!-- Upcoming Appointments & Low Stock -->
        <div class="{{ auth()->user()->isOwner() ? 'lg:col-span-4' : 'lg:col-span-12' }} space-y-6">
            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-[#222222]">Yaklaşan Randevular</h2>
                    <a href="{{ route('admin.calendar.index') }}" class="text-xs text-[#C49A22] font-semibold">Takvim</a>
                </div>
                <div class="space-y-2.5">
                    @forelse($upcomingAppointments as $app)
                        <div class="p-2.5 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm text-xs">
                            <p class="font-bold {{ $app->isOverdue() ? 'text-red-600' : 'text-[#222222]' }}">{{ $app->title }}</p>
                            <p class="text-[#666666] mt-0.5">{{ $app->start_at->format('d.m.Y H:i') }} • {{ $app->type_label }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-[#666666]">Planlanmış randevu bulunmuyor.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-[#222222]">Kritik Stok Uyarıları</h2>
                    <a href="{{ route('admin.stock.index', ['filter' => 'low']) }}" class="text-xs text-[#C49A22] font-semibold">Stok</a>
                </div>
                <div class="space-y-2">
                    @forelse($lowStockItems as $st)
                        <div class="p-2.5 bg-red-50 border border-red-200 rounded-sm text-xs flex items-center justify-between">
                            <span class="font-semibold text-red-800">{{ $st->name }}</span>
                            <span class="font-bold text-red-700">{{ $st->available_sqm }} m²</span>
                        </div>
                    @empty
                        <p class="text-xs text-emerald-700">Tüm stok kalemleri yeterli seviyede.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Requests -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#222222] mb-4">Son Siparişler</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-[#F5F4F0] text-[#666666]">
                        <tr><th class="text-left p-2.5">Sipariş No</th><th class="text-left p-2.5">Müşteri</th><th class="text-left p-2.5">Durum</th><th class="text-right p-2.5">Tutar</th></tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E3DC]">
                        @forelse($recentOrders as $ord)
                        <tr>
                            <td class="p-2.5 font-semibold"><a href="{{ route('admin.orders.show', $ord) }}" class="text-[#C49A22] hover:underline">{{ $ord->order_number }}</a></td>
                            <td class="p-2.5">{{ $ord->customer?->full_name }}</td>
                            <td class="p-2.5">{{ $ord->status_label }}</td>
                            <td class="p-2.5 text-right font-bold">{{ number_format($ord->total_amount, 0, ',', '.') }} ₺</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="p-4 text-center text-[#666666]">Kayıt yok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#222222] mb-4">Son Web Teklif Talepleri</h2>
            <div class="space-y-2.5">
                @forelse($recentRequests as $req)
                    <div class="p-3 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm text-xs flex items-center justify-between">
                        <div>
                            <p class="font-bold text-[#222222]">{{ $req->name }} — {{ $req->phone }}</p>
                            <p class="text-[#666666]">{{ $req->service ?? 'Genel Talep' }} • {{ $req->created_at->diffForHumans() }}</p>
                        </div>
                        @if($req->customer_id)
                            <a href="{{ route('admin.crm.show', $req->customer_id) }}" class="px-2.5 py-1 bg-white border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm font-semibold">CRM Kartı</a>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-[#666666]">Henüz talep yok.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if(auth()->user()->isOwner())
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('dashboardFinanceChart');
    if (ctx && window.Chart) {
        new window.Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($monthsLabels),
                datasets: [
                    { label: 'Gelir (₺)', data: @json($incomeSeries), backgroundColor: '#C49A22' },
                    { label: 'Gider (₺)', data: @json($expenseSeries), backgroundColor: '#222222' }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
});
</script>
@endif
@endpush
