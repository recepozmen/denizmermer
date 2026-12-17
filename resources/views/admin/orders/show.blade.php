@extends('layouts.admin')

@section('title', $order->order_number)
@section('page_title', 'Sipariş & İş Emri Yönetimi: ' . $order->order_number)

@section('content')
<div class="space-y-6">
@if($order->isOverdue())<div class="bg-red-50 border border-red-200 text-red-800 p-4 text-sm font-bold rounded-sm">Teslim tarihi {{ $order->delivery_date->format('d.m.Y') }} geçti. Bu siparişi öncelikli olarak kontrol edin.</div>@endif
    <!-- Summary & Update Status -->
    <div class="bg-white border border-[#E5E3DC] p-6 rounded-sm grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 space-y-1.5">
            <span class="text-xs font-bold uppercase text-[#C49A22]">{{ $order->status_label }}</span>
            <h2 class="text-2xl font-bold">{{ $order->order_number }}</h2>
            <p class="text-sm">Müşteri: <a href="{{ route('admin.crm.show', $order->customer) }}" class="font-bold text-[#C49A22] hover:underline">{{ $order->customer?->full_name }}</a> ({{ $order->customer?->phone }})</p>
            <p class="text-xs text-[#666666]">Montaj Adresi: {{ $order->address ?? $order->customer?->address }}</p>
            <div class="grid grid-cols-3 gap-3 pt-3">
                <div class="p-3 bg-[#F5F4F0] rounded-sm text-xs"><span class="text-[#666666] block">Sipariş Tutarı</span><strong>{{ number_format($order->total_amount, 2, ',', '.') }} ₺</strong></div>
                <div class="p-3 bg-[#F5F4F0] rounded-sm text-xs"><span class="text-[#666666] block">Tahsil Edilen</span><strong class="text-emerald-700">{{ number_format($order->paid_amount, 2, ',', '.') }} ₺</strong></div>
                <div class="p-3 bg-[#F5F4F0] rounded-sm text-xs"><span class="text-[#666666] block">Kalan Alacak</span><strong class="text-amber-700">{{ number_format($order->remaining_amount, 2, ',', '.') }} ₺</strong></div>
            </div>
            @if(auth()->user()->isOwner())
            <div class="pt-2 text-xs text-[#666666]">
                Toplam Maliyet: <strong>{{ number_format($totalJobCost, 2, ',', '.') }} ₺</strong> |
                Tahmini İş Kârı: <strong class="text-emerald-700">{{ number_format($estimatedProfit, 2, ',', '.') }} ₺</strong>
            </div>
            @endif
        </div>

        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="lg:col-span-6 space-y-3 bg-[#F5F4F0] p-4 border border-[#E5E3DC] rounded-sm">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold mb-1">Sipariş Durumu</label>
                    <select name="status" class="w-full px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                        @foreach($statuses as $k => $lbl)
                            <option value="{{ $k }}" @selected($order->status === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Teslim Tarihi</label>
                    <input type="date" name="delivery_date" value="{{ $order->delivery_date?->format('Y-m-d') }}" class="w-full px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Montaj Adresi</label>
                <input type="text" name="address" value="{{ $order->address }}" class="w-full px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Sipariş Notu</label>
                <input type="text" name="notes" value="{{ $order->notes }}" class="w-full px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-xs">
            </div>
            <div class="text-right">
                <button type="submit" class="px-5 py-2 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Siparişi Güncelle</button>
            </div>
        </form>
    </div>

    <!-- Work Orders -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold">Üretim & İş Emirleri</h3>
            <form action="{{ route('admin.orders.work-order.store', $order) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-[#222222] text-white text-xs font-semibold rounded-sm">+ Yeni İş Emri Aç</button>
            </form>
        </div>

        @foreach($order->workOrders as $wo)
        <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E5E3DC] pb-3">
                <div>
                    <span class="text-xs font-bold text-[#C49A22]">{{ $wo->work_order_number }}</span>
                    <span class="ml-2 px-2.5 py-0.5 text-xs bg-[#F5F4F0] border border-[#E5E3DC] font-semibold rounded-sm">{{ $wo->status_label }}</span>
                </div>
                <span class="text-xs text-[#666666]">Maliyet: <strong>{{ number_format($wo->cost ?? 0, 2, ',', '.') }} ₺</strong></span>
            </div>

            <form action="{{ route('admin.orders.work-order.update', $wo) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-bold mb-1">Üretim Aşaması</label>
                    <select name="status" class="w-full px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                        @foreach($workOrderStatuses as $wk => $wlbl)
                            <option value="{{ $wk }}" @selected($wo->status === $wk)>{{ $wlbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Sorumlu Personel</label>
                    <select name="assigned_to" class="w-full px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                        @foreach($staff as $st)
                            <option value="{{ $st->id }}" @selected($wo->assigned_to == $st->id)>{{ $st->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Teslim Tarihi</label>
                    <input type="date" name="due_date" value="{{ $wo->due_date?->format('Y-m-d') }}" class="w-full px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">İşçilik / Ek Maliyet (₺)</label>
                    <input type="number" step="0.01" name="cost" value="{{ $wo->cost }}" class="w-full px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold mb-1">Ölçüler & Teknik Detay</label>
                    <input type="text" name="measurements_text" value="{{ $wo->measurements['detay'] ?? '' }}" placeholder="Örn: 320x65cm, 4cm alın, tezgah altı evye" class="w-full px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold mb-1">Teknik Notlar & Uygulama Fotoğrafı</label>
                    <div class="flex gap-2">
                        <input type="text" name="technical_notes" value="{{ $wo->technical_notes }}" class="flex-1 px-2.5 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                        <input type="file" name="photos[]" multiple accept="image/*" class="text-xs w-36">
                        <button type="submit" class="px-4 py-2 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kaydet</button>
                    </div>
                </div>
            </form>

            @if($wo->images)
            <div class="flex flex-wrap gap-2">
                @foreach($wo->images as $img)
                    <img src="{{ $img }}" class="w-20 h-16 object-cover border border-[#E5E3DC] rounded-sm">
                @endforeach
            </div>
            @endif

            <!-- Stoktan Malzeme Düşümü -->
            <form action="{{ route('admin.orders.work-order.deduct-stock', $wo) }}" method="POST" class="p-3 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm flex flex-wrap items-end gap-3">
                @csrf
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[11px] font-bold mb-1">Üretimde Kullanılan Stok Malzemesi</label>
                    <select name="stock_item_id" required class="w-full px-2.5 py-1.5 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                        <option value="">Seçiniz...</option>
                        @foreach($stockItems as $si)
                            <option value="{{ $si->id }}">{{ $si->name }} (Mevcut: {{ $si->available_sqm }} m²)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold mb-1">Kullanılan m²</label>
                    <input type="number" step="0.01" name="sqm" required class="w-28 px-2.5 py-1.5 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold mb-1">Plaka Adedi</label>
                    <input type="number" name="quantity" value="0" class="w-24 px-2.5 py-1.5 bg-white border border-[#E5E3DC] rounded-sm text-xs">
                </div>
                <button type="submit" class="px-4 py-1.5 bg-[#222222] text-white text-xs font-semibold rounded-sm">Stoktan Düş</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
