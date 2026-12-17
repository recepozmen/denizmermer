@extends('layouts.app')

@section('title', $product->meta_title ?: ($product->name . ' — Dörtyol Mermer Kataloğu'))
@section('meta_description', $product->meta_description ?: ($product->description ?? ''))
@section('og_image', $product->cover_image)
@section('whatsapp_message', 'Merhaba, "' . $product->name . '" (' . ($product->product_code ?? '') . ') ürünü hakkında bilgi ve fiyat teklifi almak istiyorum.' . "\n" . route('catalog.show', $product->slug))

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> /
            <a href="{{ route('catalog.index') }}" class="hover:text-[#C49A22]">Taş Kataloğu</a> /
            <span class="text-[#222222] font-semibold">{{ $product->name }}</span>
        </nav>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#C49A22]">{{ $product->product_code }} • {{ $product->category?->name ?? $product->stone_type }}</span>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#222222] mt-1">{{ $product->name }}</h1>
            </div>
            <span class="px-3 py-1.5 text-xs font-semibold rounded-sm {{ $product->stock_status === 'in_stock' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($product->stock_status === 'low_stock' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-red-50 text-red-700 border border-red-200') }}">
                {{ $product->stock_status === 'in_stock' ? 'Stokta Mevcut' : ($product->stock_status === 'low_stock' ? 'Sınırlı Stok' : 'Sipariş Üzerine') }}
            </span>
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10"
         x-data="{ activeImage: @js(\App\Support\SiteImage::url($product->cover_image)) }">
        <!-- Gallery -->
        <div class="lg:col-span-6 space-y-4">
@if(str_contains($product->cover_image ?? '', '/images/demo/'))<p class="text-xs text-[#666666]">Temsili taş görseli. Gerçek taşın tonu ve damarları farklılık gösterebilir.</p>@endif
            <div class="aspect-[4/3] bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm overflow-hidden">
                <img src="{{ \App\Support\SiteImage::url($product->cover_image) }}" :src="activeImage" alt="{{ $product->name }} — Dörtyol Mermer taş kataloğu" fetchpriority="high" class="w-full h-full object-cover">
            </div>
            @if($product->images && count($product->images) > 1)
            <div class="grid grid-cols-4 gap-3">
                @foreach($product->images as $img)
                <button type="button" @click="activeImage = @js(\App\Support\SiteImage::url($img))" class="aspect-square border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm overflow-hidden">
                    <img src="{{ \App\Support\SiteImage::url($img) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </button>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Specs & CTA -->
        <div class="lg:col-span-6 space-y-6">
            <p class="text-[#222222]/85 leading-relaxed">{{ $product->description }}</p>

            @if($product->is_price_visible && $product->price)
            <div class="p-4 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm">
                <span class="text-xs text-[#666666] block">Başlangıç Birim Fiyatı</span>
                <span class="text-2xl font-bold text-[#C49A22]">{{ number_format($product->price, 0, ',', '.') }} ₺ / {{ $product->price_unit }}</span>
            </div>
            @endif

            <div class="border border-[#E5E3DC] rounded-sm overflow-hidden">
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-[#E5E3DC]">
                        <tr class="bg-[#F5F4F0]/50"><th class="text-left px-4 py-2.5 text-[#666666] font-medium w-40">Taş Türü</th><td class="px-4 py-2.5 font-semibold">{{ $product->stone_type ?? '-' }}</td></tr>
                        <tr><th class="text-left px-4 py-2.5 text-[#666666] font-medium">Renk & Desen</th><td class="px-4 py-2.5 font-semibold">{{ $product->color ?? '-' }}</td></tr>
                        <tr class="bg-[#F5F4F0]/50"><th class="text-left px-4 py-2.5 text-[#666666] font-medium">Yüzey İşlemi</th><td class="px-4 py-2.5 font-semibold">{{ $product->surface ?? '-' }}</td></tr>
                        <tr><th class="text-left px-4 py-2.5 text-[#666666] font-medium">Kalınlık</th><td class="px-4 py-2.5 font-semibold">{{ $product->thickness ?? '-' }}</td></tr>
                        <tr class="bg-[#F5F4F0]/50"><th class="text-left px-4 py-2.5 text-[#666666] font-medium">Ölçüler</th><td class="px-4 py-2.5 font-semibold">{{ $product->dimensions ?? '-' }}</td></tr>
                        <tr><th class="text-left px-4 py-2.5 text-[#666666] font-medium">Menşei</th><td class="px-4 py-2.5 font-semibold">{{ $product->origin ?? '-' }}</td></tr>
                    </tbody>
                </table>
            </div>

            @if($product->usage_areas)
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#666666] mb-2">Kullanım Alanları</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($product->usage_areas as $area)
                        <span class="px-3 py-1 bg-[#F5F4F0] border border-[#E5E3DC] text-xs font-medium text-[#222222] rounded-sm">{{ $area }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            @php
                $waNumber = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '');
                $waText = urlencode('Merhaba, "' . $product->name . '" (' . ($product->product_code ?? '') . ') için fiyat teklifi almak istiyorum.' . "\n" . route('catalog.show', $product->slug));
            @endphp
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('ai-designer.index', ['urun' => $product->name]) }}" class="w-full text-center py-3.5 px-6 bg-[#222222] hover:bg-[#333333] text-white text-sm font-semibold rounded-sm transition-smooth">
                    Mutfağında Yapay Zekâ ile Dene
                </a>
                <a href="{{ route('quote.index', ['urun' => $product->name]) }}" class="flex-1 min-w-[200px] text-center py-3.5 px-6 bg-[#C49A22] hover:bg-[#A68118] text-white text-sm font-semibold rounded-sm transition-smooth">
                    Bu Ürün İçin Teklif Al
                </a>
                @if($waNumber)
                <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener" onclick="trackContactClick('whatsapp')" class="flex-1 min-w-[200px] text-center py-3.5 px-6 bg-[#25D366] hover:opacity-90 text-white text-sm font-semibold rounded-sm transition-smooth">
                    WhatsApp'tan Sor
                </a>
                @endif
            </div>
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-12 border-t border-[#E5E3DC]">
        <h2 class="font-display text-2xl font-bold text-[#222222] mb-6">Benzer Taş Çeşitleri</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $rel)
            <a href="{{ route('catalog.show', $rel->slug) }}" class="border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm overflow-hidden group">
                <div class="aspect-[4/3] bg-[#F5F4F0] overflow-hidden">
                    <img src="{{ \App\Support\SiteImage::url($rel->cover_image) }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-smooth">
                </div>
                <div class="p-4">
                    <p class="text-xs text-[#C49A22]">{{ $rel->stone_type }}</p>
                    <p class="text-sm font-bold text-[#222222] mt-0.5">{{ $rel->name }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</section>
@endsection
