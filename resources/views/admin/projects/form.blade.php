@extends('layouts.admin')

@section('title', $project->exists ? 'Proje Düzenle' : 'Yeni Proje')
@section('page_title', $project->exists ? 'Proje Düzenle' : 'Yeni Proje Ekle')

@section('content')
<form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-4 max-w-4xl">
    @csrf
    @if($project->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Proje Başlığı *</label>
            <input type="text" name="name" value="{{ old('name', $project->name) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">İlgili Hizmet</label>
            <select name="service_id" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="">Seçiniz</option>
                @foreach($services as $srv)
                    <option value="{{ $srv->id }}" @selected(old('service_id', $project->service_id) == $srv->id)>{{ $srv->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Konum</label>
            <input type="text" name="location" value="{{ old('location', $project->location) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Yıl</label>
            <input type="number" name="year" value="{{ old('year', $project->year) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Müşteri / Referans</label>
            <input type="text" name="client" value="{{ old('client', $project->client) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold mb-1">Açıklama</label>
        <textarea name="description" rows="4" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ old('description', $project->description) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Kapak Görsel URL</label>
            <input type="text" name="cover_image" value="{{ old('cover_image', $project->cover_image) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Kapak Dosyası Yükle</label>
            <input type="file" name="cover_file" accept="image/*" class="text-xs">
        </div>
    </div>

    @include('admin.partials.gallery-editor', ['urlField'=>'gallery_urls','fileField'=>'gallery_files','paths'=>$project->images ?? []])

    <div class="flex gap-6 text-xs">
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $project->is_active)) class="accent-[#C49A22]"> Yayında</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) class="accent-[#C49A22]"> Ana Sayfada Göster</label>
    </div>

    <div class="flex justify-between pt-3">
        <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 border border-[#E5E3DC] text-xs font-semibold rounded-sm">İptal</a>
        <button type="submit" class="px-6 py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kaydet</button>
    </div>
</form>
@endsection
