@extends('layouts.admin')

@section('title', $post->exists ? 'Yazı Düzenle' : 'Yeni Blog Yazısı')
@section('page_title', $post->exists ? 'Blog Yazısı Düzenle' : 'Yeni Blog Yazısı Oluştur')

@section('content')
<form action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-4 max-w-4xl">
    @csrf
    @if($post->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Yazı Başlığı *</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Kategori</label>
            <select name="category_id" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="">Seçiniz</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $post->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold mb-1">Özet (Excerpt)</label>
        <textarea name="excerpt" rows="2" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-bold mb-1">İçerik</label>
        <textarea name="content" rows="10" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ old('content', $post->content) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Yayın Durumu</label>
            <select name="status" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="draft" @selected(old('status', $post->status) === 'draft')>Taslak</option>
                <option value="published" @selected(old('status', $post->status) === 'published')>Yayında</option>
                <option value="archived" @selected(old('status', $post->status) === 'archived')>Arşiv</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Kapak Görsel URL</label>
            <input type="text" name="image" value="{{ old('image', $post->image) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Veya Görsel Yükle</label>
            <input type="file" name="image_file" accept="image/*" class="text-xs">
        </div>
    </div>

    <div class="pt-4 border-t border-[#E5E3DC] grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">SEO Başlığı</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Meta Açıklaması</label>
            <input type="text" name="meta_description" value="{{ old('meta_description', $post->meta_description) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div class="flex justify-between pt-3">
        <a href="{{ route('admin.blog.index') }}" class="px-4 py-2 border border-[#E5E3DC] text-xs font-semibold rounded-sm">İptal</a>
        <button type="submit" class="px-6 py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kaydet</button>
    </div>
</form>
@endsection
