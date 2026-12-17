@extends('layouts.admin')

@section('title', 'Sıkça Sorulan Sorular')
@section('page_title', 'Sıkça Sorulan Sorular (SSS)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.cms.faqs.store') }}" method="POST" class="lg:col-span-4 bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-4 h-fit">
        @csrf
        <h2 class="text-sm font-bold uppercase tracking-wider">Yeni Soru Ekle</h2>
        <div>
            <label class="block text-xs font-bold mb-1">Soru *</label>
            <input type="text" name="question" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Cevap *</label>
            <textarea name="answer" rows="4" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></textarea>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold mb-1">Kategori</label>
                <input type="text" name="category" value="Genel" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Sıra</label>
                <input type="number" name="sort_order" value="{{ $faqs->count() + 1 }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
        </div>
        <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" checked class="accent-[#C49A22]"> Yayında</label>
        <button type="submit" class="w-full py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Ekle</button>
    </form>

    <div class="lg:col-span-8 space-y-3">
        @foreach($faqs as $faq)
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm flex items-start justify-between gap-4">
            <div>
                <p class="font-bold text-sm text-[#222222]">#{{ $faq->sort_order }} — {{ $faq->question }}</p>
                <p class="text-xs text-[#666666] mt-1">{{ $faq->answer }}</p>
            </div>
            <form action="{{ route('admin.cms.faqs.delete', $faq) }}" method="POST" onsubmit="return confirm('Bu soruyu silmek istediğinize emin misiniz?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-3 py-1.5 text-xs text-red-600 border border-red-200 rounded-sm">Sil</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
