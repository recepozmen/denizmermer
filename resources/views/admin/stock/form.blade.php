@extends('layouts.admin')

@section('title', $item->exists ? 'Stok Düzenle' : 'Yeni Stok Kalemi')
@section('page_title', $item->exists ? 'Stok Kalemi Düzenle' : 'Yeni Malzeme / Parça Stok Girişi')

@section('content')
<form action="{{ $item->exists ? route('admin.stock.update', $item) : route('admin.stock.store') }}" method="POST" class="bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-4 max-w-4xl">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Malzeme Adı *</label>
            <input type="text" name="name" value="{{ old('name', $item->name) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Taş Türü</label>
            <input type="text" name="stone_type" value="{{ old('stone_type', $item->stone_type) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Kalınlık</label>
            <input type="text" name="thickness" value="{{ old('thickness', $item->thickness) }}" placeholder="2 cm / 3 cm" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div><label class="block text-xs font-bold mb-1">En (cm)</label><input type="number" step="0.01" name="width" value="{{ old('width', $item->width) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Boy (cm)</label><input type="number" step="0.01" name="height" value="{{ old('height', $item->height) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Toplam m² *</label><input type="number" step="0.01" name="total_sqm" value="{{ old('total_sqm', $item->total_sqm ?? 0) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Mevcut m² *</label><input type="number" step="0.01" name="available_sqm" value="{{ old('available_sqm', $item->available_sqm ?? 0) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Plaka Adedi *</label><input type="number" name="quantity" value="{{ old('quantity', $item->quantity ?? 1) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div><label class="block text-xs font-bold mb-1">Alış Maliyeti (₺/m²)</label><input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $item->cost_price) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Satış Fiyatı (₺/m²)</label><input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $item->sale_price) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Tedarikçi</label><input type="text" name="supplier" value="{{ old('supplier', $item->supplier) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Depo Konumu</label><input type="text" name="location" value="{{ old('location', $item->location) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
        <div><label class="block text-xs font-bold mb-1">Kritik Stok Seviyesi (m²)</label><input type="number" step="0.01" name="min_quantity" value="{{ old('min_quantity', $item->min_quantity ?? 5) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <label class="flex items-center gap-2 text-xs font-semibold pt-4"><input type="checkbox" name="is_remnant" value="1" @checked(old('is_remnant', $item->is_remnant)) class="accent-[#C49A22]"> Kesimden Kalan Kullanılabilir Parça</label>
        <label class="flex items-center gap-2 text-xs font-semibold pt-4"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active)) class="accent-[#C49A22]"> Aktif</label>
    </div>

    <div class="flex justify-between pt-2">
        <a href="{{ route('admin.stock.index') }}" class="px-4 py-2 border border-[#E5E3DC] text-xs font-semibold rounded-sm">İptal</a>
        <button type="submit" class="px-6 py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kaydet</button>
    </div>
</form>
@endsection
