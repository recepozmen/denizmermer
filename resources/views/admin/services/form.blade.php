@extends('layouts.admin')

@section('title', $service->exists ? 'Hizmet Düzenle' : 'Yeni Hizmet')
@section('page_title', $service->exists ? 'Hizmet Düzenle: ' . $service->name : 'Yeni Hizmet Kategorisi Ekle')

@section('content')
<form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-5 max-w-4xl">
    @csrf
    @if($service->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Hizmet Adı *</label>
            <input type="text" name="name" value="{{ old('name', $service->name) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">URL Slug (Boş bırakılırsa otomatik üretilir)</label>
            <input type="text" name="slug" value="{{ old('slug', $service->slug) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold mb-1">Kısa Açıklama</label>
        <input type="text" name="short_description" value="{{ old('short_description', $service->short_description) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
    </div>

    <div>
        <label class="block text-xs font-bold mb-1">Detaylı Açıklama</label>
        <textarea name="description" rows="6" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ old('description', $service->description) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Ana Görsel URL</label>
            <input type="text" name="image" value="{{ old('image', $service->image) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Veya Yeni Görsel Yükle</label>
            <input type="file" name="image_file" accept="image/*" class="text-xs">
        </div>
    </div>

    @include('admin.partials.gallery-editor', ['urlField'=>'gallery_urls','fileField'=>'gallery_files','paths'=>$service->gallery ?? []])

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
        <div>
            <label class="block text-xs font-bold mb-1">Sıralama</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <label class="flex items-center gap-2 text-xs font-semibold pt-4"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active)) class="accent-[#C49A22]"> Yayında</label>
        <label class="flex items-center gap-2 text-xs font-semibold pt-4"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured)) class="accent-[#C49A22]"> Ana Sayfada Öne Çıkar</label>
    </div>

    <div class="pt-4 border-t border-[#E5E3DC] grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">SEO Başlığı</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $service->meta_title) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Meta Açıklaması</label>
            <input type="text" name="meta_description" value="{{ old('meta_description', $service->meta_description) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div class="flex justify-between pt-2">
        <a href="{{ route('admin.services.index') }}" class="px-4 py-2 border border-[#E5E3DC] text-xs font-semibold rounded-sm">İptal</a>
        <button type="submit" class="px-6 py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kaydet</button>
    </div>
</form>
@endsection
