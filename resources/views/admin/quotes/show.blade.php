@extends('layouts.admin')

@section('title', $quote->quote_number)
@section('page_title', 'Teklif Detayı: ' . $quote->quote_number)

@section('content')
<div class="space-y-6">
    @php
        $waPhone = preg_replace('/[^0-9]/', '', $quote->customer?->phone ?? '');
        if (str_starts_with($waPhone, '0')) $waPhone = '90' . substr($waPhone, 1);
        $waMsg = urlencode("Sayın {$quote->customer?->full_name}, Dörtyol Mermer olarak {$quote->quote_number} numaralı fiyat teklifiniz hazırlanmıştır. Toplam Tutar: " . number_format($quote->total, 2, ',', '.') . " TL. Detaylar için bizimle iletişime geçebilirsiniz.");
    @endphp

    <div class="bg-white border border-[#E5E3DC] p-6 rounded-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#C49A22]">{{ $quote->status_label }}</span>
            <h2 class="text-2xl font-bold text-[#222222]">{{ $quote->quote_number }}</h2>
            <p class="text-sm text-[#666666]">Müşteri: <a href="{{ route('admin.crm.show', $quote->customer) }}" class="font-semibold text-[#222222] hover:underline">{{ $quote->customer?->full_name }}</a></p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.quotes.pdf', $quote) }}" class="px-4 py-2 bg-[#222222] text-white text-xs font-semibold rounded-sm">Kurumsal PDF İndir</a>
            <a href="{{ route('admin.quotes.show', ['quote' => $quote, 'preview' => 1]) }}" target="_blank" rel="noopener" class="px-4 py-2 border border-[#E5E3DC] bg-white text-xs font-semibold rounded-sm">PDF Önizle</a>
            @if($waPhone)
            <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank" rel="noopener" class="px-4 py-2 bg-[#25D366] text-white text-xs font-semibold rounded-sm">WhatsApp'ta Paylaş</a>
            @endif
            @if(!$quote->order)
            <a href="{{ route('admin.quotes.edit', $quote) }}" class="px-4 py-2 border border-[#E5E3DC] text-xs font-semibold rounded-sm">Düzenle</a>
            @else
            <a href="{{ route('admin.orders.show', $quote->order) }}" class="px-4 py-2 bg-emerald-700 text-white text-xs font-semibold rounded-sm">Siparişe Git ({{ $quote->order->order_number }})</a>
            @endif
        </div>
    </div>

    <div class="bg-white border border-[#E5E3DC] p-6 rounded-sm">
        <table class="w-full text-sm">
            <thead class="bg-[#F5F4F0] text-xs uppercase text-[#666666]">
                <tr><th class="text-left p-3">Ürün / Kalem</th><th class="text-left p-3">Açıklama</th><th class="text-right p-3">Miktar</th><th class="text-right p-3">Birim Fiyat</th><th class="text-right p-3">Tutar</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @foreach($quote->items ?? [] as $item)
                <tr>
                    <td class="p-3 font-semibold">{{ $item['product'] }}</td>
                    <td class="p-3 text-xs text-[#666666]">{{ $item['description'] ?? '-' }}</td>
                    <td class="p-3 text-right">{{ $item['qty'] }} {{ $item['unit'] }}</td>
                    <td class="p-3 text-right">{{ number_format($item['unit_price'], 2, ',', '.') }} ₺</td>
                    <td class="p-3 text-right font-bold">{{ number_format($item['total'], 2, ',', '.') }} ₺</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 pt-4 border-t border-[#E5E3DC] flex flex-col sm:flex-row justify-between gap-6">
            <div class="text-xs text-[#666666] space-y-1">
                <p><strong>Ödeme Koşulları:</strong> {{ $quote->payment_terms ?? '-' }}</p>
                <p><strong>Geçerlilik Tarihi:</strong> {{ $quote->validity_date?->format('d.m.Y') ?? '-' }}</p>
                <p><strong>Notlar:</strong> {{ $quote->notes ?? '-' }}</p>
            </div>
            <div class="text-right text-sm space-y-1 min-w-[240px]">
                <p>Ara Toplam: <strong>{{ number_format($quote->subtotal, 2, ',', '.') }} ₺</strong></p>
                @if($quote->discount_amount > 0)<p>İndirim: <strong>-{{ number_format($quote->discount_amount, 2, ',', '.') }} ₺</strong></p>@endif
                @if($quote->labor_cost > 0)<p>İşçilik: <strong>{{ number_format($quote->labor_cost, 2, ',', '.') }} ₺</strong></p>@endif
                @if($quote->installation_cost > 0)<p>Montaj: <strong>{{ number_format($quote->installation_cost, 2, ',', '.') }} ₺</strong></p>@endif
                @if($quote->shipping_cost > 0)<p>Nakliye: <strong>{{ number_format($quote->shipping_cost, 2, ',', '.') }} ₺</strong></p>@endif
                <p>KDV (%{{ $quote->tax_rate }}): <strong>{{ number_format($quote->tax_amount, 2, ',', '.') }} ₺</strong></p>
                <p class="text-lg font-bold text-[#C49A22] pt-2 border-t border-[#E5E3DC]">Genel Toplam: {{ number_format($quote->total, 2, ',', '.') }} ₺</p>
            </div>
        </div>
    </div>

    @if(!$quote->order)
    <!-- Tek Tıkla Siparişe Dönüştür -->
    <form action="{{ route('admin.quotes.convert', $quote) }}" method="POST" class="bg-[#F5F4F0] border border-[#C49A22] p-5 rounded-sm flex flex-wrap items-end gap-4">
        @csrf
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-bold mb-1">Hizmet Kategorisi (Raporlama İçin)</label>
            <select name="service_id" class="w-full px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm">
                <option value="">Genel</option>
                @foreach($services as $srv)
                    <option value="{{ $srv->id }}">{{ $srv->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Hedef Teslim Tarihi</label>
            <input type="date" name="delivery_date" value="{{ now()->addDays(7)->format('Y-m-d') }}" class="px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <button type="submit" class="px-6 py-2.5 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-bold rounded-sm">
            Teklifi Onayla & Siparişe Dönüştür
        </button>
    </form>
    @endif
</div>
@endsection
