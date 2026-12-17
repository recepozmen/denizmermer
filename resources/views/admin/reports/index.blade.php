@extends('layouts.admin')

@section('title', 'Raporlar ve Web Analitiği')
@section('page_title', 'Raporlar & Web Sitesi Analitiği')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white border border-[#E5E3DC] p-4 rounded-sm">
        <p class="text-xs text-[#666666]">Not: İletişim butonu tıklamaları ile gerçekleşen onaylı satışlar birbirinden ayrı değerlendirilir.</p>
        <div class="flex gap-2 text-xs">
            @foreach([7=>'Son 7 Gün', 30=>'Son 30 Gün', 90=>'Son 90 Gün'] as $d => $lbl)
                <a href="{{ route('admin.reports.index', ['days' => $d]) }}" class="px-3 py-1.5 rounded-sm border {{ $days===$d ? 'bg-[#C49A22] text-white border-[#C49A22]' : 'bg-[#F5F4F0] border-[#E5E3DC]' }}">{{ $lbl }}</a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Bugün / Dönem Ziyaret</p>
            <p class="text-xl font-bold mt-1">{{ $periodVisitors }}</p>
            <p class="text-[11px] text-[#C49A22]">Bugün: {{ $dailyVisitors }}</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">WhatsApp Tıklaması</p>
            <p class="text-xl font-bold text-emerald-700 mt-1">{{ $whatsappClicks }}</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Telefon Tıklaması</p>
            <p class="text-xl font-bold text-[#C49A22] mt-1">{{ $phoneClicks }}</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Gelen Teklif Talepleri</p>
            <p class="text-xl font-bold mt-1">{{ $totalQuoteRequests }}</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Satışa Dönüşüm</p>
            <p class="text-xl font-bold text-emerald-700 mt-1">{{ $convertedSalesCount }} (%{{ $conversionRate }})</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <h3 class="text-xs font-bold uppercase tracking-wider mb-3">Günlük Ziyaretçi Trafiği (Son 14 Gün)</h3>
            <div class="h-60"><canvas id="trafficChart"></canvas></div>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <h3 class="text-xs font-bold uppercase tracking-wider mb-3">Dönemsel Gelir / Gider Karşılaştırması</h3>
            <div class="h-60"><canvas id="reportFinanceChart"></canvas></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <h3 class="text-xs font-bold uppercase tracking-wider mb-3">En Çok Ziyaret Edilen Sayfalar</h3>
            <ul class="space-y-2 text-xs">
                @forelse($topPages as $tp)
                    <li class="flex justify-between p-2 bg-[#F5F4F0] rounded-sm"><span class="truncate">{{ $tp->page }}</span><strong>{{ $tp->total }}</strong></li>
                @empty
                    <li class="text-[#666666]">Henüz ziyaret verisi yok.</li>
                @endforelse
            </ul>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <h3 class="text-xs font-bold uppercase tracking-wider mb-3">En Çok İncelenen Taşlar</h3>
            <ul class="space-y-2 text-xs">
                @foreach($topProducts as $prod)
                    <li class="flex justify-between p-2 bg-[#F5F4F0] rounded-sm"><span>{{ $prod->name }}</span><strong>{{ $prod->view_count }}</strong></li>
                @endforeach
            </ul>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <h3 class="text-xs font-bold uppercase tracking-wider mb-3">Müşteri Kazanım Kaynakları</h3>
            <ul class="space-y-2 text-xs">
                @foreach($customerSources as $src)
                    <li class="flex justify-between p-2 bg-[#F5F4F0] rounded-sm"><span>{{ $src->source ?? 'Belirtilmedi' }}</span><strong>{{ $src->total }}</strong></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
        <h3 class="text-xs font-bold uppercase tracking-wider mb-3">Hizmet Bazlı Satış ve Kârlılık Performansı</h3>
        <table class="w-full text-xs">
            <thead class="bg-[#F5F4F0] text-[#666666]">
                <tr><th class="text-left p-2.5">Hizmet</th><th class="text-right p-2.5">Sipariş Adedi</th><th class="text-right p-2.5">Satış Cirosu</th><th class="text-right p-2.5">Maliyet</th><th class="text-right p-2.5">Kâr</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @forelse($servicePerformance as $sp)
                <tr>
                    <td class="p-2.5 font-bold">{{ $sp['name'] }}</td>
                    <td class="p-2.5 text-right">{{ $sp['order_count'] }}</td>
                    <td class="p-2.5 text-right">{{ number_format($sp['sales'], 0, ',', '.') }} ₺</td>
                    <td class="p-2.5 text-right text-red-600">{{ number_format($sp['cost'], 0, ',', '.') }} ₺</td>
                    <td class="p-2.5 text-right font-bold text-emerald-700">{{ number_format($sp['profit'], 0, ',', '.') }} ₺</td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-4 text-center text-[#666666]">Hizmete bağlı sipariş kaydı bulunmuyor.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;
    new window.Chart(document.getElementById('trafficChart'), {
        type: 'line',
        data: { labels: @json($trafficLabels), datasets: [{ label: 'Sayfa Görüntüleme', data: @json($trafficCounts), borderColor: '#C49A22', tension: 0.3 }] },
        options: { responsive: true, maintainAspectRatio: false }
    });
    new window.Chart(document.getElementById('reportFinanceChart'), {
        type: 'bar',
        data: {
            labels: @json($monthlyLabels),
            datasets: [
                { label: 'Gelir', data: @json($monthlyIncome), backgroundColor: '#C49A22' },
                { label: 'Gider', data: @json($monthlyExpense), backgroundColor: '#222222' }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
@endpush
