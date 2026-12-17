@extends('layouts.admin')

@section('title', 'Müşteri Yorumları')
@section('page_title', 'Müşteri Yorumları Yönetimi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.cms.reviews.store') }}" method="POST" class="lg:col-span-4 bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-4 h-fit">
        @csrf
        <h2 class="text-sm font-bold uppercase tracking-wider text-[#222222]">Yeni Yorum Ekle</h2>
        <div>
            <label class="block text-xs font-bold mb-1">Müşteri Adı *</label>
            <input type="text" name="name" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold mb-1">Hizmet</label>
                <input type="text" name="service" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Konum</label>
                <input type="text" name="location" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Puan (1-5)</label>
            <input type="number" name="rating" value="5" min="1" max="5" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Yorum *</label>
            <textarea name="content" rows="3" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></textarea>
        </div>
        <div class="flex gap-4 text-xs">
            <label class="flex items-center gap-1.5"><input type="checkbox" name="is_approved" value="1" checked class="accent-[#C49A22]"> Onaylı (Yayında)</label>
            <label class="flex items-center gap-1.5"><input type="checkbox" name="is_featured" value="1" class="accent-[#C49A22]"> Öne Çıkan</label>
        </div>
        <button type="submit" class="w-full py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kaydet</button>
    </form>

    <div class="lg:col-span-8 space-y-3">
        @foreach($reviews as $rev)
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="font-bold text-sm text-[#222222]">{{ $rev->name }} <span class="text-xs font-normal text-[#C49A22]">({{ $rev->rating }}/5)</span></p>
                <p class="text-xs text-[#666666] mt-1">{{ $rev->content }}</p>
                <span class="inline-block mt-2 text-[11px] px-2 py-0.5 rounded-sm {{ $rev->is_approved ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">{{ $rev->is_approved ? 'Yayında' : 'Taslak' }}</span>
            </div>
            <form action="{{ route('admin.cms.reviews.delete', $rev) }}" method="POST" onsubmit="return confirm('Yorumu silmek istediğinize emin misiniz?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-3 py-1.5 text-xs text-red-600 border border-red-200 rounded-sm">Sil</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
