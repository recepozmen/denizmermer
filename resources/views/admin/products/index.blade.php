@extends('layouts.admin')

@section('title', 'Taş ve Ürün Kataloğu')
@section('page_title', 'Taş ve Ürün Kataloğu Yönetimi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Ürün veya kod ara..." class="px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm">
            <button type="submit" class="px-4 py-2 bg-[#222222] text-white text-xs font-semibold rounded-sm">Ara</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm">+ Yeni Taş / Ürün Ekle</a>
    </div>

    <!-- Kategoriler Hızlı Ekle -->
    <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2 items-center">
            <span class="text-xs font-bold text-[#666666]">Kategoriler:</span>
            @foreach($categories as $cat)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-[#F5F4F0] border border-[#E5E3DC] text-xs rounded-sm">
                    {{ $cat->name }}
                    <form action="{{ route('admin.products.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Kategoriyi silmek istiyor musunuz?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 font-bold">&times;</button>
                    </form>
                </span>
            @endforeach
        </div>
        <form action="{{ route('admin.products.categories.store') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="name" placeholder="Yeni kategori adı" required class="px-3 py-1.5 border border-[#E5E3DC] rounded-sm text-xs">
            <button type="submit" class="px-3 py-1.5 bg-[#222222] text-white text-xs font-semibold rounded-sm">Kategori Ekle</button>
        </form>
    </div>

    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F5F4F0] text-xs uppercase text-[#666666]">
                <tr>
                    <th class="text-left p-3">Ürün</th>
                    <th class="text-left p-3">Kod / Tür</th>
                    <th class="text-left p-3">Renk / Kalınlık</th>
                    <th class="text-left p-3">Stok / Durum</th>
                    <th class="text-right p-3">İşlemler</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @foreach($products as $prod)
                <tr>
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $prod->cover_image }}" class="w-12 h-9 object-cover rounded-sm border border-[#E5E3DC]">
                            <div>
                                <p class="font-bold text-[#222222]">{{ $prod->name }}</p>
                                <p class="text-xs text-[#666666]">{{ $prod->category?->name ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-3 text-xs">
                        <p class="font-semibold">{{ $prod->product_code }}</p>
                        <p class="text-[#C49A22]">{{ $prod->stone_type }}</p>
                    </td>
                    <td class="p-3 text-xs">{{ $prod->color }}<br><span class="text-[#666666]">{{ $prod->thickness }}</span></td>
                    <td class="p-3 text-xs">
                        <span class="px-2 py-0.5 rounded-sm {{ $prod->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">{{ $prod->is_active ? 'Yayında' : 'Taslak' }}</span>
                    </td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.products.edit', $prod) }}" class="text-xs font-semibold text-[#C49A22] hover:underline">Düzenle</a>
                        <form action="{{ route('admin.products.destroy', $prod) }}" method="POST" class="inline" onsubmit="return confirm('Ürünü silmek istediğinize emin misiniz?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Sil</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection
