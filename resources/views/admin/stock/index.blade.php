@extends('layouts.admin')

@section('title', 'Stok Yönetimi')
@section('page_title', 'Malzeme, Plaka ve Artık Parça Stok Yönetimi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.stock.index') }}" class="px-3 py-1.5 text-xs rounded-sm border {{ !request('filter') ? 'bg-[#222222] text-white' : 'bg-white border-[#E5E3DC]' }}">Tümü</a>
            <a href="{{ route('admin.stock.index', ['filter' => 'low']) }}" class="px-3 py-1.5 text-xs rounded-sm border {{ request('filter')==='low' ? 'bg-red-600 text-white' : 'bg-white border-[#E5E3DC] text-red-700' }}">Kritik Stok ({{ $lowStockCount }})</a>
            <a href="{{ route('admin.stock.index', ['filter' => 'remnant']) }}" class="px-3 py-1.5 text-xs rounded-sm border {{ request('filter')==='remnant' ? 'bg-[#C49A22] text-white' : 'bg-white border-[#E5E3DC]' }}">Kesimden Kalan Parçalar ({{ $remnantCount }})</a>
        </div>
        <a href="{{ route('admin.stock.create') }}" class="px-4 py-2 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">+ Yeni Stok Kalemi</a>
    </div>

    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-[#F5F4F0] uppercase text-[#666666]">
                <tr><th class="text-left p-3">Malzeme</th><th class="text-left p-3">Tür / Ölçü</th><th class="text-left p-3">Konum / Tedarikçi</th><th class="text-right p-3">Mevcut m² / Adet</th><th class="text-right p-3">Hızlı Hareket</th><th class="text-right p-3">İşlem</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @foreach($items as $st)
                <tr class="{{ $st->isLowStock() ? 'bg-red-50/60' : '' }}">
                    <td class="p-3">
                        <p class="font-bold text-sm text-[#222222]">{{ $st->name }}</p>
                        @if($st->is_remnant)<span class="px-1.5 py-0.5 bg-amber-50 text-[#C49A22] text-[10px] rounded-sm font-semibold">Kesim Artığı Parça</span>@endif
                        @if($st->isLowStock())<span class="px-1.5 py-0.5 bg-red-100 text-red-700 text-[10px] rounded-sm font-semibold">Kritik Stok!</span>@endif
                    </td>
                    <td class="p-3">{{ $st->stone_type }} • {{ $st->thickness }}<br>{{ $st->width }} x {{ $st->height }} cm</td>
                    <td class="p-3">{{ $st->location ?? '-' }}<br><span class="text-[#666666]">{{ $st->supplier ?? '-' }}</span></td>
                    <td class="p-3 text-right font-bold">{{ $st->available_sqm }} m²<br><span class="font-normal text-[#666666]">{{ $st->quantity }} plaka</span></td>
                    <td class="p-3 text-right">
                        <form action="{{ route('admin.stock.movement', $st) }}" method="POST" class="inline-flex gap-1">
                            @csrf
                            <select name="type" class="px-1.5 py-1 border border-[#E5E3DC] rounded-sm">
                                <option value="in">+ Giriş</option>
                                <option value="out">- Çıkış</option>
                                <option value="waste">Fire</option>
                            </select>
                            <input type="number" step="0.01" name="sqm" placeholder="m²" required class="w-16 px-1.5 py-1 border border-[#E5E3DC] rounded-sm">
                            <input type="hidden" name="quantity" value="0">
                            <button type="submit" class="px-2 py-1 bg-[#222222] text-white rounded-sm">Uygula</button>
                        </form>
                    </td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.stock.edit', $st) }}" class="text-[#C49A22] font-semibold">Düzenle</a>
                        <form action="{{ route('admin.stock.destroy', $st) }}" method="POST" class="inline" onsubmit="return confirm('Stok kalemini silmek istiyor musunuz?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600">Sil</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $items->links() }}

    <!-- Recent Movements -->
    <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
        <h3 class="text-xs font-bold uppercase tracking-wider mb-3">Son Stok Giriş & Çıkış Hareketleri</h3>
        <div class="space-y-2 text-xs">
            @foreach($recentMovements as $mv)
            <div class="flex items-center justify-between p-2.5 bg-[#F5F4F0] rounded-sm">
                <span><strong>{{ $mv->stockItem?->name }}</strong> — {{ $mv->type_label }} ({{ $mv->sqm }} m²) • {{ $mv->reason }}</span>
                <span class="text-[#666666]">{{ $mv->created_at->format('d.m.Y H:i') }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
