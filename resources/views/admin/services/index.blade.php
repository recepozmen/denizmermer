@extends('layouts.admin')

@section('title', 'Hizmet Kategorileri')
@section('page_title', 'Hizmet Kategorileri Yönetimi')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <p class="text-xs text-[#666666]">Toplam {{ $services->count() }} hizmet kategorisi listeleniyor.</p>
        <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm">+ Yeni Hizmet Ekle</a>
    </div>

    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F5F4F0] text-xs uppercase text-[#666666]">
                <tr>
                    <th class="text-left p-3">Sıra</th>
                    <th class="text-left p-3">Hizmet Adı</th>
                    <th class="text-left p-3">Durum</th>
                    <th class="text-right p-3">İşlemler</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @foreach($services as $srv)
                <tr>
                    <td class="p-3 text-xs font-bold">{{ $srv->sort_order }}</td>
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            @if($srv->image)<img src="{{ $srv->image }}" class="w-12 h-9 object-cover rounded-sm border border-[#E5E3DC]">@endif
                            <div>
                                <p class="font-bold text-[#222222]">{{ $srv->name }}</p>
                                <p class="text-xs text-[#666666]">/{{ $srv->slug }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-3">
                        <span class="px-2 py-0.5 text-xs rounded-sm {{ $srv->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">{{ $srv->is_active ? 'Yayında' : 'Taslak' }}</span>
                        @if($srv->is_featured)<span class="ml-1 px-2 py-0.5 text-xs bg-amber-50 text-[#C49A22] rounded-sm">Öne Çıkan</span>@endif
                    </td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('services.show', $srv->slug) }}" target="_blank" class="text-xs text-[#666666] hover:underline">Önizle</a>
                        <a href="{{ route('admin.services.edit', $srv) }}" class="text-xs font-semibold text-[#C49A22] hover:underline">Düzenle</a>
                        <form action="{{ route('admin.services.destroy', $srv) }}" method="POST" class="inline" onsubmit="return confirm('Bu hizmeti silmek istediğinize emin misiniz?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Sil</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
