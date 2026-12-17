@extends('layouts.admin')

@section('title', 'Medya Kütüphanesi')
@section('page_title', 'Medya Kütüphanesi')

@section('content')
<div class="space-y-6">
    <form action="{{ route('admin.cms.media.upload') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-[#E5E3DC] p-5 rounded-sm flex flex-wrap items-end gap-4">
        @csrf
        <div class="flex-1 min-w-[220px]">
            <label class="block text-xs font-bold mb-1">Dosya Seç (JPG, PNG, WEBP, SVG, PDF)</label>
            <input type="file" name="file" required class="w-full text-xs border border-[#E5E3DC] p-2 rounded-sm">
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-bold mb-1">Görsel ALT Metni (SEO)</label>
            <input type="text" name="alt_text" placeholder="Örn: Dörtyol siyah granit mutfak tezgahı" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <button type="submit" class="px-6 py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Yükle</button>
    </form>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($files as $file)
        <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-hidden flex flex-col justify-between">
            <div class="aspect-square bg-[#F5F4F0] flex items-center justify-center overflow-hidden">
                @if($file->type === 'image')
                    <img src="{{ $file->preview_url }}" alt="{{ $file->alt_text }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                @else
                    <span class="text-xs font-bold text-[#666666]">BELGE</span>
                @endif
            </div>
            <div class="p-2.5 text-xs space-y-1">
                <p class="font-semibold truncate" title="{{ $file->name }}">{{ $file->name }}</p>
                <p class="text-[10px] text-[#666666]">Orijinal: {{ $file->formatted_size }}</p>
                @if($file->optimized_size)
                    <p class="text-[10px] text-green-700 font-semibold">WebP: {{ $file->optimized_size }}</p>
                @endif
                <div class="flex items-center justify-between pt-1">
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $file->url }}'); alert('URL kopyalandı');" class="text-[11px] text-[#C49A22] font-semibold">URL Kopyala</button>
                    <form action="{{ route('admin.cms.media.delete', $file) }}" method="POST" onsubmit="return confirm('Dosyayı silmek istediğinize emin misiniz?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-[11px] text-red-600">Sil</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white border border-[#E5E3DC] p-10 text-center text-sm text-[#666666] rounded-sm">
            Henüz yüklenmiş medya dosyası bulunmuyor.
        </div>
        @endforelse
    </div>

    {{ $files->links() }}
</div>
@endsection
