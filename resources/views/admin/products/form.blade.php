@extends('layouts.admin')

@section('title', $product->exists ? 'Ürün Düzenle' : 'Yeni Ürün Ekle')
@section('page_title', $product->exists ? 'Ürün Düzenle: ' . $product->name : 'Yeni Taş / Ürün Ekle')

@section('content')
<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-5 max-w-5xl">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Ürün Adı *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Ürün Kodu</label>
            <input type="text" name="product_code" value="{{ old('product_code', $product->product_code) }}" placeholder="DM-MRM-001" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Kategori</label>
            <select name="category_id" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="">Seçiniz</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Taş Türü</label>
            <input type="text" name="stone_type" value="{{ old('stone_type', $product->stone_type) }}" placeholder="Mermer, Granit, Kuvars..." class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Renk & Desen</label>
            <input type="text" name="color" value="{{ old('color', $product->color) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Yüzey İşlemi</label>
            <input type="text" name="surface" value="{{ old('surface', $product->surface) }}" placeholder="Cilalı, Honlu, Yakmalı" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Menşei</label>
            <input type="text" name="origin" value="{{ old('origin', $product->origin) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Kalınlık</label>
            <input type="text" name="thickness" value="{{ old('thickness', $product->thickness) }}" placeholder="2 cm / 3 cm" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Ölçüler</label>
            <input type="text" name="dimensions" value="{{ old('dimensions', $product->dimensions) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Kullanım Alanları (virgülle ayırın)</label>
            <input type="text" name="usage_areas_text" value="{{ old('usage_areas_text', implode(', ', $product->usage_areas ?? [])) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold mb-1">Açıklama</label>
        <textarea name="description" rows="4" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
        <div>
            <label class="block text-xs font-bold mb-1">Fiyat (İsteğe Bağlı)</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Fiyat Birimi</label>
            <input type="text" name="price_unit" value="{{ old('price_unit', $product->price_unit ?? 'm²') }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Stok Durumu</label>
            <select name="stock_status" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="in_stock" @selected(old('stock_status', $product->stock_status) === 'in_stock')>Stokta Mevcut</option>
                <option value="low_stock" @selected(old('stock_status', $product->stock_status) === 'low_stock')>Sınırlı Stok</option>
                <option value="out_of_stock" @selected(old('stock_status', $product->stock_status) === 'out_of_stock')>Sipariş Üzerine</option>
            </select>
        </div>
        <div class="pt-4 space-y-1 text-xs">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_price_visible" value="1" @checked(old('is_price_visible', $product->is_price_visible)) class="accent-[#C49A22]"> Fiyatı Sitede Göster</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="accent-[#C49A22]"> Yayında</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="accent-[#C49A22]"> Öne Çıkar</label>
        </div>
    </div>

    @include('admin.partials.gallery-editor', ['urlField'=>'image_urls','fileField'=>'image_files','paths'=>$product->images ?? []])

    <div class="border border-[#E5E3DC] p-4 rounded-sm bg-[#F5F4F0] space-y-2">
        <label for="ai_reference_file" class="block text-sm font-bold">Yapay zekâ taş dokusu (isteğe bağlı)</label>
        <p class="text-xs text-[#666666]">Yalnızca taşın gerçek yüzeyini gösteren, düz ve yakın çekim bir plaka fotoğrafı yükleyin. Mutfak, mobilya, yazı veya ürün dekorasyonu içermemelidir. Katalog kapak fotoğrafından bağımsızdır.</p>
        <input id="ai_reference_file" type="file" name="ai_reference_file" accept="image/jpeg,image/png,image/webp" class="text-xs">
        @error('ai_reference_file') <p class="text-xs text-red-700">{{ $message }}</p> @enderror
        @if($product->ai_reference_image)
            <p class="text-xs font-semibold text-[#256D42]">Taş dokusu yüklü. Yeni dosya seçerek değiştirebilirsiniz.</p>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="remove_ai_reference" value="1"> Mevcut AI dokusunu kaldır</label>
        @else
            <p class="text-xs text-[#666666]">Doku yüklenmezse yalnızca taş adı, rengi ve yüzey bilgisine göre temsili önizleme oluşturulur.</p>
        @endif
    </div>

    <div>
        <label class="block text-xs font-bold mb-2">İlişkili Hizmetler</label>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs">
            @php $selectedSrv = $product->exists ? $product->services->pluck('id')->toArray() : []; @endphp
            @foreach($services as $srv)
                <label class="flex items-center gap-1.5">
                    <input type="checkbox" name="service_ids[]" value="{{ $srv->id }}" @checked(in_array($srv->id, $selectedSrv)) class="accent-[#C49A22]">
                    <span>{{ $srv->name }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="pt-4 border-t border-[#E5E3DC] grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">SEO Başlığı</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Meta Açıklaması</label>
            <input type="text" name="meta_description" value="{{ old('meta_description', $product->meta_description) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div class="flex justify-between pt-2">
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border border-[#E5E3DC] text-xs font-semibold rounded-sm">İptal</a>
        <button type="submit" class="px-6 py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kaydet</button>
    </div>
</form>
@endsection
