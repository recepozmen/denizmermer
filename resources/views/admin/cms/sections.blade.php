@extends('layouts.admin')

@section('title', 'Sayfa Bölümleri Yönetimi')
@section('page_title', 'Ana Sayfa ve Kurumsal Sayfa Yönetimi')

@section('content')
<div class="space-y-8">
    <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
        <h2 class="text-base font-bold text-[#222222] mb-1">Ana Sayfa Bölümleri (Sıralama, Gizleme ve Düzenleme)</h2>
        <p class="text-xs text-[#666666] mb-5">Ana sayfadaki tüm bölümleri yukarı/aşağı taşıyabilir, yayından kaldırıp tekrar etkinleştirebilir ve içeriklerini güncelleyebilirsiniz.</p>

        <div class="space-y-4">
            @foreach($homeSections as $sec)
            <div class="border border-[#E5E3DC] rounded-sm p-4 {{ $sec->is_visible ? 'bg-white' : 'bg-[#F5F4F0]/70 opacity-80' }}" x-data="{ editing: false }">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="px-2 py-1 bg-[#F5F4F0] text-xs font-bold text-[#C49A22] rounded-sm">#{{ $sec->sort_order }}</span>
                        <div>
                            <p class="font-bold text-sm text-[#222222]">{{ $sec->title }} <span class="text-xs font-normal text-[#666666]">({{ $sec->section_key }})</span></p>
                            <p class="text-xs text-[#666666]">{{ $sec->subtitle }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.cms.sections.move', $sec) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="direction" value="up">
                            <button type="submit" class="px-2.5 py-1.5 text-xs border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm">&uarr;</button>
                        </form>
                        <form action="{{ route('admin.cms.sections.move', $sec) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="direction" value="down">
                            <button type="submit" class="px-2.5 py-1.5 text-xs border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm">&darr;</button>
                        </form>
                        <form action="{{ route('admin.cms.sections.toggle', $sec) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-sm {{ $sec->is_visible ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-300' }}">
                                {{ $sec->is_visible ? 'Yayında' : 'Gizli' }}
                            </button>
                        </form>
                        <button @click="editing = !editing" type="button" class="px-3 py-1.5 text-xs font-semibold bg-[#C49A22] text-white rounded-sm">Düzenle</button>
                    </div>
                </div>

                <form x-show="editing" x-cloak action="{{ route('admin.cms.sections.update', $sec) }}" method="POST" enctype="multipart/form-data" class="mt-4 pt-4 border-t border-[#E5E3DC] space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">Başlık</label>
                            <input type="text" name="title" value="{{ $sec->title }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Alt Başlık / Etiket</label>
                            <input type="text" name="subtitle" value="{{ $sec->subtitle }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">İçerik / Açıklama</label>
                        <textarea name="content" rows="3" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ $sec->content }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">Görsel URL</label>
                            <input type="text" name="image" value="{{ $sec->image }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Veya Yeni Görsel Yükle</label>
                            <input type="file" name="image_file" accept="image/*" class="w-full text-xs">
                        </div>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="px-5 py-2 bg-[#222222] text-white text-xs font-semibold rounded-sm">Değişiklikleri Kaydet</button>
                    </div>
                </form>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Kurumsal Sayfa Bölümleri -->
    <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
        <h2 class="text-base font-bold text-[#222222] mb-4">Kurumsal Sayfa İçerikleri (/kurumsal)</h2>
        <div class="space-y-4">
            @foreach($aboutSections as $sec)
            <form action="{{ route('admin.cms.sections.update', $sec) }}" method="POST" enctype="multipart/form-data" class="border border-[#E5E3DC] p-4 rounded-sm space-y-3">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Başlık ({{ $sec->section_key }})</label>
                        <input type="text" name="title" value="{{ $sec->title }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Alt Başlık</label>
                        <input type="text" name="subtitle" value="{{ $sec->subtitle }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Metin İçeriği</label>
                    <textarea name="content" rows="4" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ $sec->content }}</textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                    <input type="file" name="image_file" accept="image/*" class="text-xs">
                    <div class="text-right">
                        <button type="submit" class="px-5 py-2 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Güncelle</button>
                    </div>
                </div>
            </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
