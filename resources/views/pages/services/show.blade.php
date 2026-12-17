@extends('layouts.app')

@section('title', $service->meta_title ?: ($service->name . ' — Dörtyol Mermer'))
@section('meta_description', $service->meta_description ?: ($service->short_description ?? ''))
@section('og_image', $service->image ?: '/images/demo/hero-marble.png')
@section('whatsapp_message', 'Merhaba, Dörtyol Mermer web sitesinden "' . $service->name . '" hizmetiniz hakkında bilgi ve fiyat teklifi almak istiyorum.' . "\n" . route('services.show', $service->slug))

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> /
            <a href="{{ route('services.index') }}" class="hover:text-[#C49A22]">Hizmetlerimiz</a> /
            <span class="text-[#222222] font-semibold">{{ $service->name }}</span>
        </nav>
        <h1 class="font-display text-3xl sm:text-5xl font-bold text-[#222222]">{{ $service->name }}</h1>
    </div>
</section>

<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8 space-y-8">
            <div class="aspect-[16/10] bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm overflow-hidden">
                <img src="{{ \App\Support\SiteImage::url($service->image ?: asset('images/demo/hero-marble.png')) }}" alt="{{ $service->name }} — mermer uygulama örneği" fetchpriority="high" class="w-full h-full object-cover">
            </div>

            @if($service->gallery && (count($service->gallery) > 1 || $service->gallery[0] !== $service->image))
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach($service->gallery as $img)
                    <div class="aspect-[4/3] bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm overflow-hidden">
                        <img src="{{ \App\Support\SiteImage::url($img) }}" alt="{{ $service->name }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                @endforeach
            </div>
            @endif

            <div class="space-y-4">
                <h2 class="text-xl font-bold text-[#222222]">Hizmet Kapsamı ve Uygulama Detayları</h2>
                <div class="gold-rule"></div>
                <div class="text-[#222222]/85 leading-relaxed whitespace-pre-line">{{ $service->description }}</div>
            </div>

            @if($usableProducts->isNotEmpty())
            <div class="pt-6 border-t border-[#E5E3DC]">
                <h3 class="text-lg font-bold text-[#222222] mb-4">Bu Uygulamada Kullanılabilecek Taş Çeşitleri</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($usableProducts as $prod)
                    <a href="{{ route('catalog.show', $prod->slug) }}" class="border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm p-3 flex items-center gap-3 transition-smooth">
                        <img src="{{ \App\Support\SiteImage::url($prod->cover_image) }}" alt="{{ $prod->name }}" class="w-14 h-14 object-cover rounded-sm shrink-0">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[#222222] truncate">{{ $prod->name }}</p>
                            <p class="text-[11px] text-[#C49A22]">{{ $prod->stone_type }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            @if($relatedProjects->isNotEmpty())
            <div class="pt-6 border-t border-[#E5E3DC]">
                <h3 class="text-lg font-bold text-[#222222] mb-4">İlgili Tamamlanan Projeler</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach($relatedProjects as $proj)
                    <a href="{{ route('projects.show', $proj->slug) }}" class="border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm overflow-hidden group">
                        <div class="aspect-[16/10] bg-[#F5F4F0] overflow-hidden">
                            <img src="{{ \App\Support\SiteImage::url($proj->main_image) }}" alt="{{ $proj->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-smooth">
                        </div>
                        <div class="p-4">
                            <p class="text-xs text-[#C49A22] font-semibold">{{ $proj->location }}</p>
                            <p class="text-sm font-bold text-[#222222] mt-1">{{ $proj->name }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar CTA -->
        <aside class="lg:col-span-4 space-y-6">
            @php
                $waNumber = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '');
                $waText = urlencode('Merhaba, "' . $service->name . '" hizmetiniz için keşif ve fiyat teklifi almak istiyorum.' . "\n" . route('services.show', $service->slug));
            @endphp
            <div class="bg-[#F5F4F0] border border-[#E5E3DC] p-6 rounded-sm space-y-4 sticky top-24">
                <p class="text-xs font-bold uppercase tracking-widest text-[#C49A22]">Ücretsiz Keşif & Fiyatlandırma</p>
                <h3 class="text-xl font-bold text-[#222222]">{{ $service->name }} İçin Teklif Alın</h3>
                <p class="text-sm text-[#666666] leading-relaxed">Yerinde ölçü alımı ve projenize özel taş seçimi için doğrudan ustalarımızla görüşün.</p>
                <a href="{{ route('quote.index', ['hizmet' => $service->name]) }}" class="block w-full text-center py-3 bg-[#C49A22] hover:bg-[#A68118] text-white text-sm font-semibold rounded-sm transition-smooth">
                    Online Teklif Formu
                </a>
                @if($waNumber)
                <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener" onclick="trackContactClick('whatsapp')" class="block w-full text-center py-3 bg-[#25D366] hover:opacity-90 text-white text-sm font-semibold rounded-sm transition-smooth">
                    WhatsApp'tan Bilgi Al
                </a>
                @endif
                <div class="pt-4 border-t border-[#E5E3DC]">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#666666] mb-3">Diğer Hizmetlerimiz</p>
                    <ul class="space-y-2 text-sm">
                        @foreach($otherServices as $other)
                        <li>
                            <a href="{{ route('services.show', $other->slug) }}" class="text-[#222222] hover:text-[#C49A22] transition-smooth">&rarr; {{ $other->name }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection
