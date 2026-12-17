@extends('layouts.admin')

@section('title', 'Belgeler & Sertifikalar')
@section('page_title', 'Ustalık Belgeleri & Sertifikalar')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.cms.certificates.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-4 bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-4 h-fit">
        @csrf
        <h2 class="text-sm font-bold uppercase tracking-wider">Yeni Belge Ekle</h2>
        <div>
            <label class="block text-xs font-bold mb-1">Belge Adı *</label>
            <input type="text" name="title" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Veren Kurum</label>
            <input type="text" name="issued_by" placeholder="T.C. Milli Eğitim Bakanlığı" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Belge Tarihi</label>
            <input type="date" name="issued_at" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Açıklama</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></textarea>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Belge Görseli</label>
            <input type="file" name="image_file" accept="image/*" class="text-xs">
        </div>
        <button type="submit" class="w-full py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kaydet</button>
    </form>

    <div class="lg:col-span-8 space-y-4">
        @foreach($certificates as $cert)
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if($cert->image)<img src="{{ $cert->image }}" class="w-24 h-16 object-cover border border-[#E5E3DC] rounded-sm">@endif
                <div>
                    <p class="font-bold text-sm text-[#222222]">{{ $cert->title }}</p>
                    <p class="text-xs text-[#C49A22]">{{ $cert->issued_by }}</p>
                    <p class="text-xs text-[#666666] mt-1">{{ $cert->description }}</p>
                </div>
            </div>
            <form action="{{ route('admin.cms.certificates.delete', $cert) }}" method="POST" onsubmit="return confirm('Belgeyi silmek istediğinize emin misiniz?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-3 py-1.5 text-xs text-red-600 border border-red-200 rounded-sm">Sil</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
