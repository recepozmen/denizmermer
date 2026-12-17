@extends('layouts.admin')

@section('title', 'Gelir, Gider ve Ön Muhasebe')
@section('page_title', 'Finans & Ön Muhasebe Sistemi')

@section('content')
<div class="space-y-6">
    <!-- Period Filter & Exports -->
    <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap items-center gap-2 text-xs">
            @foreach(['daily'=>'Günlük','weekly'=>'Haftalık','monthly'=>'Aylık','3m'=>'3 Aylık','6m'=>'6 Aylık','yearly'=>'Yıllık'] as $pk => $pl)
                <a href="{{ route('admin.finance.index', ['period' => $pk]) }}"
                   class="px-3 py-1.5 rounded-sm border font-semibold {{ $period === $pk ? 'bg-[#C49A22] text-white border-[#C49A22]' : 'bg-[#F5F4F0] text-[#222222] border-[#E5E3DC]' }}">
                    {{ $pl }}
                </a>
            @endforeach
            <input type="hidden" name="period" value="custom">
            <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="px-2 py-1 border border-[#E5E3DC] rounded-sm">
            <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="px-2 py-1 border border-[#E5E3DC] rounded-sm">
            <button type="submit" class="px-3 py-1.5 bg-[#222222] text-white rounded-sm font-semibold">Özel Aralık</button>
        </form>

        <div class="flex gap-2">
            <a href="{{ route('admin.finance.export.excel', request()->query()) }}" class="px-3 py-1.5 bg-emerald-700 text-white text-xs font-semibold rounded-sm">Excel İndir</a>
            <a href="{{ route('admin.finance.export.pdf', request()->query()) }}" class="px-3 py-1.5 bg-[#222222] text-white text-xs font-semibold rounded-sm">PDF Rapor İndir</a>
        </div>
    </div>

    <!-- Financial KPIs (Satış Cirosu ile Tahsilatlar Ayrı!) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Dönem Satış Cirosu</p>
            <p class="text-xl font-bold text-[#222222] mt-1">{{ number_format($periodSalesTurnover, 2, ',', '.') }} ₺</p>
            <p class="text-[10px] text-[#666666] mt-0.5">Onaylanan sipariş toplamı</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Gerçekleşen Tahsilat</p>
            <p class="text-xl font-bold text-emerald-700 mt-1">{{ number_format($periodCollections, 2, ',', '.') }} ₺</p>
            <p class="text-[10px] text-[#C49A22] mt-0.5">Kapora: {{ number_format($periodDeposits, 2, ',', '.') }} ₺</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Dönem Toplam Gider</p>
            <p class="text-xl font-bold text-red-600 mt-1">{{ number_format($periodExpense, 2, ',', '.') }} ₺</p>
            <p class="text-[10px] text-[#666666] mt-0.5">Net Nakit Farkı: {{ number_format($periodNet, 2, ',', '.') }} ₺</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Kasa / Banka Bakiye</p>
            <p class="text-sm font-bold text-[#222222] mt-1">Nakit: {{ number_format($cashBalance, 0, ',', '.') }} ₺</p>
            <p class="text-xs font-semibold text-[#666666]">Banka/POS: {{ number_format($bankBalance, 0, ',', '.') }} ₺</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Alacak / Tedarikçi Borç</p>
            <p class="text-sm font-bold text-amber-700 mt-1">Alacak: {{ number_format($totalCustomerReceivables, 0, ',', '.') }} ₺</p>
            <p class="text-xs font-semibold text-red-600">Borç: {{ number_format($totalSupplierDebts, 0, ',', '.') }} ₺</p>
        </div>
    </div>

    <!-- Chart + New Transaction Form -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <h3 class="text-xs font-bold uppercase tracking-wider mb-3">Gelir — Gider Hareket Grafiği</h3>
            <div class="h-64">
                <canvas id="financeChart"></canvas>
            </div>
        </div>

        <form action="{{ route('admin.finance.transaction.store') }}" id="new-transaction" method="POST" x-data="{ type: @js(old('type', 'income')), category: @js((string) old('category_id', '')) }" class="lg:col-span-5 bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-3">
            @csrf
            <h3 class="text-xs font-bold uppercase tracking-wider">Yeni Gelir / Tahsilat / Gider Kaydı</h3>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold mb-1">İşlem Türü</label>
                    <select name="type" x-model="type" @change="category = ''" class="w-full px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                        <option value="income">Gelir / Tahsilat</option>
                        <option value="expense">Gider / Masraf</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold mb-1">Kategori</label>
                    <select name="category_id" x-model="category" class="w-full px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                        <option value="">Kategori seçin</option>
                        @foreach($categories as $cat)
                            <option :hidden="type !== @js($cat->type)" :disabled="type !== @js($cat->type)" value="{{ $cat->id }}">[{{ $cat->type === 'income' ? 'Gelir' : 'Gider' }}] {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-bold mb-1">Açıklama *</label>
                <input type="text" name="description" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-xs" placeholder="Örn: Sipariş kapora tahsilatı / Plaka alımı">
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-[11px] font-bold mb-1">Tutar (₺) *</label>
                    <input type="number" step="0.01" name="amount" required class="w-full px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold mb-1">Ödeme Yöntemi</label>
                    <select name="payment_method" class="w-full px-2 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                        <option value="cash">Nakit</option>
                        <option value="bank_transfer">Havale/EFT</option>
                        <option value="credit_card">Kredi Kartı</option>
                        <option value="check">Çek/Senet</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold mb-1">Tarih</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full px-2 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-bold mb-1">İlişkili Sipariş (Opsiyonel)</label>
                <select name="order_id" class="w-full px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                    <option value="">Sipariş Seçilmedi (Genel İşlem)</option>
                    @foreach($orders as $ord)
                        <option value="{{ $ord->id }}">{{ $ord->order_number }} — {{ $ord->customer?->full_name }} (Kalan: {{ number_format($ord->remaining_amount, 0, ',', '.') }} ₺)</option>
                    @endforeach
                </select>
            </div>
            <div x-show="type === 'income'" x-cloak class="flex flex-wrap gap-4 text-xs">
                <label class="flex items-center gap-1.5"><input type="checkbox" name="is_collection" value="1" :disabled="type !== 'income'" @checked(old('is_collection')) class="accent-[#C49A22]"> Sipariş Tahsilatı</label>
                <label class="flex items-center gap-1.5"><input type="checkbox" name="is_deposit" value="1" :disabled="type !== 'income'" @checked(old('is_deposit')) class="accent-[#C49A22]"> Kapora</label>
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm">Finans Kaydı Oluştur</button>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-[#F5F4F0] uppercase text-[#666666]">
                <tr><th class="text-left p-3">Tarih</th><th class="text-left p-3">Kategori</th><th class="text-left p-3">Açıklama</th><th class="text-left p-3">Yöntem / Sipariş</th><th class="text-right p-3">Tutar</th><th class="text-right p-3">İşlem</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @foreach($transactions as $tx)
                <tr>
                    <td class="p-3">{{ $tx->date->format('d.m.Y') }}</td>
                    <td class="p-3 font-semibold">{{ $tx->category?->name ?? '-' }}</td>
                    <td class="p-3">{{ $tx->description }} @if($tx->is_deposit)<span class="px-1.5 py-0.5 bg-amber-50 text-[#C49A22] rounded-sm text-[10px]">Kapora</span>@endif</td>
                    <td class="p-3">{{ $tx->payment_method_label }} {{ $tx->order ? '• '.$tx->order->order_number : '' }}</td>
                    <td class="p-3 text-right font-bold {{ $tx->type === 'income' ? 'text-emerald-700' : 'text-red-600' }}">
                        {{ $tx->type === 'income' ? '+' : '-' }}{{ number_format($tx->amount, 2, ',', '.') }} ₺
                    </td>
                    <td class="p-3 text-right">
                        <form action="{{ route('admin.finance.transaction.destroy', $tx) }}" method="POST" onsubmit="return confirm('Bu finansal kaydı silmek istiyor musunuz?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Sil</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $transactions->links() }}

    <!-- Supplier Debts & Job Profitability -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider">Tedarikçi Borçları</h3>
            <form action="{{ route('admin.finance.supplier-debt.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                @csrf
                <input type="text" name="supplier_name" placeholder="Tedarikçi Adı" required class="px-2.5 py-1.5 border border-[#E5E3DC] rounded-sm text-xs">
                <input type="text" name="description" placeholder="Fatura/Malzeme" required class="px-2.5 py-1.5 border border-[#E5E3DC] rounded-sm text-xs">
                <input type="number" step="0.01" name="total_amount" placeholder="Tutar" required class="px-2.5 py-1.5 border border-[#E5E3DC] rounded-sm text-xs">
                <button type="submit" class="px-3 py-1.5 bg-[#222222] text-white text-xs font-semibold rounded-sm">Borç Ekle</button>
            </form>
            <div class="space-y-2">
                @foreach($supplierDebts as $debt)
                <div class="p-3 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm text-xs flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-bold">{{ $debt->supplier_name }} — {{ $debt->description }}</p>
                        <p class="text-[#666666]">Toplam: {{ number_format($debt->total_amount, 0, ',', '.') }} ₺ | Kalan: <strong class="text-red-600">{{ number_format($debt->remaining_amount, 0, ',', '.') }} ₺</strong></p>
                    </div>
                    @if($debt->remaining_amount > 0)
                    <form action="{{ route('admin.finance.supplier-debt.pay', $debt) }}" method="POST" class="flex gap-1">
                        @csrf
                        <input type="hidden" name="payment_method" value="bank_transfer">
                        <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                        <input type="number" step="0.01" name="amount" value="{{ $debt->remaining_amount }}" class="w-24 px-2 py-1 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                        <button type="submit" class="px-2.5 py-1 bg-[#C49A22] text-white rounded-sm font-semibold">Öde</button>
                    </form>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
            <h3 class="text-xs font-bold uppercase tracking-wider mb-3">İş Bazlı Kârlılık Analizi</h3>
            <table class="w-full text-xs">
                <thead class="bg-[#F5F4F0] text-[#666666]">
                    <tr><th class="text-left p-2">Sipariş</th><th class="text-right p-2">Satış</th><th class="text-right p-2">Maliyet</th><th class="text-right p-2">Net Kâr</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E5E3DC]">
                    @foreach($jobProfitability as $jp)
                    <tr>
                        <td class="p-2 font-semibold">{{ $jp['order']->order_number }} ({{ $jp['order']->customer?->full_name }})</td>
                        <td class="p-2 text-right">{{ number_format($jp['order']->total_amount, 0, ',', '.') }} ₺</td>
                        <td class="p-2 text-right text-red-600">{{ number_format($jp['cost'], 0, ',', '.') }} ₺</td>
                        <td class="p-2 text-right font-bold text-emerald-700">{{ number_format($jp['profit'], 0, ',', '.') }} ₺</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('financeChart');
    if (ctx && window.Chart) {
        new window.Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    { label: 'Gelir', data: @json($chartIncome), borderColor: '#C49A22', backgroundColor: 'rgba(196,154,34,0.1)', fill: true, tension: 0.3 },
                    { label: 'Gider', data: @json($chartExpense), borderColor: '#222222', backgroundColor: 'rgba(34,34,34,0.05)', fill: true, tension: 0.3 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
});
</script>
@endpush
