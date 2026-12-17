@extends('layouts.app')

@section('title', 'Dörtyol Mermer, Granit ve Kuvars Taş Kataloğu | Hatay')
@section('meta_description', 'Hatay Dörtyol’da mermer, granit, kuvars ve traverten taş modellerini keşfedin. Renk ve taş türüne göre seçin, mutfağınızda deneyin ve teklif isteyin.')

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> / <span class="text-[#222222] font-semibold">Taş ve Ürün Kataloğu</span>
        </nav>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-[#222222]">Taş ve Ürün Kataloğu</h1>
        <p class="text-[#666666] mt-3 max-w-2xl">Doğal mermer, granit, kuvars ve traverten stoklarımızı inceleyin. Sepet veya standart satış yerine projenize özel ölçüde teklif alabilirsiniz.</p>
    </div>
</section>

<section class="py-6 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Filters -->
        <form method="GET" action="{{ route('catalog.index') }}" class="bg-[#F5F4F0] border border-[#E5E3DC] p-4 rounded-sm mb-5 space-y-3">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#666666] mb-1">Arama</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Taş adı veya kodu..." class="w-full px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm focus:border-[#C49A22] focus:outline-none">
            </div>
            <details @if(request()->filled('kategori') || request()->filled('tas_turu') || request()->filled('renk')) open @endif><summary class="cursor-pointer text-sm font-semibold">Kategori, taş türü ve renk filtreleri</summary><div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-3">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#666666] mb-1">Kategori</label>
                <select name="kategori" class="w-full px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm focus:border-[#C49A22] focus:outline-none">
                    <option value="">Tümü</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected(request('kategori') === $cat->slug)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#666666] mb-1">Taş Türü</label>
                <select name="tas_turu" class="w-full px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm focus:border-[#C49A22] focus:outline-none">
                    <option value="">Tümü</option>
                    @foreach($stoneTypes as $st)
                        <option value="{{ $st }}" @selected(request('tas_turu') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#666666] mb-1">Renk</label>
                <select name="renk" class="w-full px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm focus:border-[#C49A22] focus:outline-none">
                    <option value="">Tümü</option>
                    @foreach($colors as $col)
                        <option value="{{ $col }}" @selected(request('renk') === $col)>{{ $col }}</option>
                    @endforeach
                </select>
            </div>
</div></details>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-4 bg-[#C49A22] hover:bg-[#A68118] text-white text-sm font-semibold rounded-sm transition-smooth">Filtrele</button>
                @if(request()->hasAny(['q','kategori','tas_turu','renk']))
                    <a href="{{ route('catalog.index') }}" class="py-2 px-3 bg-white border border-[#E5E3DC] text-xs font-semibold rounded-sm">Sıfırla</a>
                @endif
            </div>
        </form>

        <p class="text-sm text-[#666666] mb-4">{{ $products->total() }} taş modeli</p>
        <!-- Product Grid -->
        @if($products->isEmpty())
            <div class="text-center py-16 border border-[#E5E3DC] bg-[#F5F4F0] rounded-sm">
                <p class="text-[#222222] font-semibold">Aradığınız kriterlere uygun taş bulunamadı.</p>
                <a href="{{ route('catalog.index') }}" class="inline-block mt-3 text-sm text-[#C49A22] hover:underline">Tüm ürünleri göster</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($products as $product)
                <div class="border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm overflow-hidden bg-white group flex flex-col justify-between transition-smooth">
                    <div>
                        <a href="{{ route('catalog.show', $product->slug) }}" class="block aspect-[4/3] bg-[#F5F4F0] overflow-hidden relative">
                            <img src="{{ \App\Support\SiteImage::url($product->cover_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-smooth" loading="lazy" decoding="async">
                            <span class="absolute top-3 left-3 px-2.5 py-1 bg-white/95 text-[11px] font-semibold text-[#222222] border border-[#E5E3DC] rounded-sm">
                                {{ $product->stone_type }}
                            </span>
                            @if(str_contains($product->cover_image ?? '', '/images/demo/'))<span class="absolute bottom-2 right-2 bg-white/95 text-xs px-2 py-1 rounded-sm">Temsili görsel</span>@endif
                        </a>
                        <div class="p-5">
                            <div class="flex items-center justify-between text-xs text-[#666666] mb-1">
                                <span>{{ $product->product_code }}</span>
                                <span>{{ $product->color }}</span>
                            </div>
                            <a href="{{ route('catalog.show', $product->slug) }}" class="block text-lg font-bold text-[#222222] group-hover:text-[#C49A22]">{{ $product->name }}</a>
                            <p class="text-xs text-[#666666] mt-2 line-clamp-2">{{ $product->description }}</p>
                        </div>
                    </div>
                    <div class="px-5 pb-5 pt-3 border-t border-[#E5E3DC] flex items-center justify-between">
                        @if($product->is_price_visible && $product->price)
                            <span class="text-sm font-bold text-[#222222]">{{ number_format($product->price, 0, ',', '.') }} ₺ / {{ $product->price_unit }}</span>
                        @else
                            <span class="text-xs text-[#666666]">Ölçüye Göre Fiyat</span>
                        @endif
                        <a href="{{ route('catalog.show', $product->slug) }}" class="text-xs font-semibold text-[#C49A22] hover:underline">İncele & Teklif Al &rarr;</a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
