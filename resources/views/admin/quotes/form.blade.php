@extends('layouts.admin')

@section('title', $quote->exists ? 'Teklif Düzenle' : 'Yeni Teklif')
@section('page_title', $quote->exists ? 'Teklif Düzenle: ' . $quote->quote_number : 'Yeni Kurumsal Fiyat Teklifi')

@section('content')
<form action="{{ $quote->exists ? route('admin.quotes.update', $quote) : route('admin.quotes.store') }}" method="POST"
      x-data="quoteCalculator()"
      class="bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-6">
    @csrf
    @if($quote->exists) @method('PUT') @endif

    <div class="sticky top-16 z-10 bg-white border border-[#E5E3DC] p-3 flex items-center justify-between gap-3 rounded-sm"><span class="text-xs font-bold">KDV dahil teklif toplamı</span><strong class="text-[#A68118] text-lg whitespace-nowrap" x-text="grandTotal().toLocaleString('tr-TR',{minimumFractionDigits:2,maximumFractionDigits:2}) + ' ₺'"></strong></div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Müşteri *</label>
            <p class="mb-2"><a href="{{ route('admin.crm.create') }}" target="_blank" rel="noopener" class="text-xs text-[#A68118] underline">+ Yeni müşteri (yeni sekme)</a> <button type="button" @click="refreshCustomers()" class="ml-2 text-xs font-semibold underline">Listeyi yenile</button><span x-text="customerMessage" class="block text-xs text-[#666666] mt-1" role="status"></span></p><select name="customer_id" x-ref="customerSelect" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="">Seçiniz...</option>
                @foreach($customers as $cust)
                    <option value="{{ $cust->id }}" @selected(old('customer_id', $quote->customer_id) == $cust->id)>{{ $cust->full_name }} ({{ $cust->phone }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Teklif Geçerlilik Tarihi</label>
            <input type="date" name="validity_date" value="{{ old('validity_date', $quote->validity_date?->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Durum</label>
            <select name="status" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="draft" @selected(old('status', $quote->status) === 'draft')>Taslak</option>
                <option value="sent" @selected(old('status', $quote->status) === 'sent')>Gönderildi</option>
                <option value="approved" @selected(old('status', $quote->status) === 'approved')>Onaylandı</option>
                <option value="rejected" @selected(old('status', $quote->status) === 'rejected')>Reddedildi</option>
            </select>
        </div>
    </div>

    <!-- Kalemler -->
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold uppercase tracking-wider">Ürün / Malzeme & İşçilik Kalemleri</h3>
            <button type="button" @click="addItem()" class="px-3 py-1.5 bg-[#222222] text-white text-xs font-semibold rounded-sm">+ Kalem Ekle</button>
        </div>
        <div class="space-y-2">
            <template x-for="(item, idx) in items" :key="idx">
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-2 p-3 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm items-end">
                    <div class="xl:col-span-3">
                        <label class="block text-[11px] font-bold mb-1">Ürün / Taş Adı *</label>
                        <input type="text" :name="`items[${idx}][product]`" x-model="item.product" list="catalog-products" required class="w-full px-2.5 py-1.5 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                    </div>
                    <div class="xl:col-span-3">
                        <label class="block text-[11px] font-bold mb-1">Ölçü / Açıklama</label>
                        <input type="text" :name="`items[${idx}][description]`" x-model="item.description" class="w-full px-2.5 py-1.5 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                    </div>
                    <div class="xl:col-span-1">
                        <label class="block text-[11px] font-bold mb-1">Miktar</label>
                        <input type="number" min="0.01" step="0.01" :name="`items[${idx}][qty]`" x-model.number="item.qty" required class="w-full px-2.5 py-1.5 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                    </div>
                    <div class="xl:col-span-1">
                        <label class="block text-[11px] font-bold mb-1">Birim</label>
                        <select :name="`items[${idx}][unit]`" x-model="item.unit" class="w-full px-2 py-1.5 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                            <option value="m²">m²</option>
                            <option value="mt">mt</option>
                            <option value="adet">adet</option>
                            <option value="takım">takım</option>
                        </select>
                    </div>
                    <div class="xl:col-span-2">
                        <label class="block text-[11px] font-bold mb-1">Birim Fiyat (₺)</label>
                        <input type="number" min="0" step="0.01" :name="`items[${idx}][unit_price]`" x-model.number="item.unit_price" required class="w-full px-2.5 py-1.5 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                    </div>
                    <div class="xl:col-span-1 text-right font-bold text-xs py-2">
                        <span x-text="(item.qty * item.unit_price).toLocaleString('tr-TR', {minimumFractionDigits:2}) + ' ₺'"></span>
                    </div>
                    <div class="xl:col-span-1 text-right">
                        <button type="button" @click="removeItem(idx)" x-show="items.length > 1" class="text-xs text-red-600 px-2 py-1">Sil</button>
                    </div>
                </div>
            </template>
        </div>
        <datalist id="catalog-products">
            @foreach($products as $p)
                <option value="{{ $p->name }}">
            @endforeach
        </datalist>
    </div>

    <!-- Ek Masraflar & KDV -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 pt-4 border-t border-[#E5E3DC]">
        <div>
            <label class="block text-xs font-bold mb-1">İşçilik (₺)</label>
            <input type="number" step="0.01" name="labor_cost" x-model.number="labor" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Montaj (₺)</label>
            <input type="number" step="0.01" name="installation_cost" x-model.number="installation" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Nakliye (₺)</label>
            <input type="number" step="0.01" name="shipping_cost" x-model.number="shipping" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">İndirim (%)</label>
            <input type="number" min="0" max="100" step="0.01" name="discount_percent" x-model.number="discountPercent" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            <label x-show="!Number(discountPercent)" class="block text-xs font-bold mt-2 mb-1">Sabit indirim (₺)</label>
            <input x-show="!Number(discountPercent)" type="number" min="0" step="0.01" name="discount_amount" x-model.number="fixedDiscount" :disabled="Number(discountPercent)>0" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">KDV Oranı (%)</label>
            <input type="number" min="0" max="100" step="0.01" name="tax_rate" x-model.number="taxRate" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <!-- Canlı Özet -->
    <div class="bg-[#F5F4F0] border border-[#E5E3DC] p-5 rounded-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1 text-xs">
            <p>Ara Toplam: <strong x-text="subtotal().toLocaleString('tr-TR', {minimumFractionDigits:2}) + ' ₺'"></strong></p>
            <p>İndirim: <strong x-text="discountAmount().toLocaleString('tr-TR', {minimumFractionDigits:2}) + ' ₺'"></strong></p>
            <p>KDV: <strong x-text="taxAmount().toLocaleString('tr-TR', {minimumFractionDigits:2}) + ' ₺'"></strong></p>
        </div>
        <div class="text-right">
            <span class="text-xs uppercase text-[#666666] block">Genel Toplam</span>
            <span class="text-2xl font-bold text-[#C49A22]" x-text="grandTotal().toLocaleString('tr-TR', {minimumFractionDigits:2}) + ' ₺'"></span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Ödeme Koşulları</label>
            <input type="text" name="payment_terms" value="{{ old('payment_terms', $quote->payment_terms) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Müşteri Notları (PDF'te görünür)</label>
            <input type="text" name="notes" value="{{ old('notes', $quote->notes) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div class="flex justify-between">
        <a href="{{ route('admin.quotes.index') }}" class="px-4 py-2 border border-[#E5E3DC] text-xs font-semibold rounded-sm">İptal</a>
        <button type="submit" class="px-6 py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Teklifi Kaydet</button>
    </div>
</form>

<script>
@php
    $initialItems = old('items', $quote->items);
    $initialItems = is_array($initialItems) && count($initialItems) ? array_values($initialItems) : [['product' => '', 'description' => '', 'qty' => 1, 'unit' => 'm²', 'unit_price' => 0]];
@endphp
function quoteCalculator() {
    return {
        items: @json($initialItems),
        customerMessage: "",
        async refreshCustomers() {
            this.customerMessage = "Yükleniyor...";
            try {
                const response = await fetch(@json(route("admin.quotes.create", ["customers"=>1])), {headers: {"Accept":"application/json"}});
                if (!response.ok) throw Error();
                const records = await response.json();
                const select = this.$refs.customerSelect, current = select.value;
                select.replaceChildren(new Option("Seçiniz...", ""));
                records.forEach(c => select.add(new Option(c.text,c.id)));
                select.value = current;
                this.customerMessage = "Müşteri listesi güncellendi."; 
            } catch(e) { this.customerMessage = "Liste yenilenemedi; tekrar deneyin."; }
        },
        labor: {{ (float) old('labor_cost', $quote->labor_cost ?? 0) }},
        installation: {{ (float) old('installation_cost', $quote->installation_cost ?? 0) }},
        shipping: {{ (float) old('shipping_cost', $quote->shipping_cost ?? 0) }},
        discountPercent: {{ (float) old('discount_percent', $quote->discount_percent ?? 0) }},
        fixedDiscount: {{ (float) old('discount_amount', (float) $quote->discount_percent > 0 ? 0 : ($quote->discount_amount ?? 0)) }},
        taxRate: {{ (float) old('tax_rate', $quote->tax_rate ?? 20) }},
        addItem() { this.items.push({product: '', description: '', qty: 1, unit: 'm²', unit_price: 0}); },
        removeItem(i) { this.items.splice(i, 1); },
        round(v) { return Math.round((v + Number.EPSILON) * 100) / 100; },
        subtotal() { return this.items.reduce((s, it) => s + this.round((Number(it.qty) || 0) * (Number(it.unit_price) || 0)), 0); },
        discountAmount() { return Math.min(this.subtotal(), this.round(Number(this.discountPercent) > 0 ? this.subtotal() * Number(this.discountPercent) / 100 : Number(this.fixedDiscount) || 0)); },
        taxable() { return Math.max(0, this.subtotal() - this.discountAmount()) + (Number(this.labor)||0) + (Number(this.installation)||0) + (Number(this.shipping)||0); },
        taxAmount() { return this.round(this.taxable() * ((Number(this.taxRate) || 0) / 100)); },
        grandTotal() { return this.round(this.taxable() + this.taxAmount()); }
    }
}
</script>
@endsection
