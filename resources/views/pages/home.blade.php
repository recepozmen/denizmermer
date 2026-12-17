@extends('layouts.app')

@section('title', $siteSettings['seo_title'] ?? \App\Support\LocalSeoDefaults::TITLE)
@section('meta_description', $siteSettings['seo_description'] ?? \App\Support\LocalSeoDefaults::DESCRIPTION)
@section('og_image', $sections['hero']->image ?? '/images/demo/hero-marble.png')

@section('content')
@foreach($orderedKeys as $key)
    @php $sec = $sections[$key]; @endphp

    @if($key === 'hero')
    <!-- HERO SECTION -->
    <section class="relative bg-[#FFFFFF] overflow-hidden border-b border-[#E5E3DC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm">
                        <span class="w-2 h-2 rounded-full bg-[#C49A22]"></span>
                        <span class="text-xs font-semibold uppercase tracking-[0.15em] text-[#222222]">
                            {{ $sec->settings['badge'] ?? 'Kuruluş 1995 • Belgeli Ustalık' }}
                        </span>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22]">{{ $sec->subtitle }}</p>
                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-[#222222] leading-[1.08] tracking-tight">
                        {{ $sec->title }}
                    </h1>
                    <p class="text-base sm:text-lg text-[#666666] leading-relaxed max-w-xl">
                        {{ $sec->content }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
@if(filter_var($siteSettings['ai_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN))<a href="{{ route('ai-designer.index') }}" class="inline-flex items-center px-5 py-3.5 bg-[#C49A22] hover:bg-[#A68118] text-white text-sm font-bold rounded-sm">Mutfağında Yapay Zekâ ile Dene →</a>@endif
                        <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 bg-[#222222] hover:bg-[#333333] text-white text-sm font-semibold rounded-sm transition-smooth">
                            <span>{{ $sec->settings['cta_primary'] ?? 'Hizmetlerimizi Keşfedin' }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="{{ route('quote.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 bg-[#C49A22] hover:bg-[#A68118] text-white text-sm font-semibold rounded-sm transition-smooth">
                            <span>{{ $sec->settings['cta_secondary'] ?? 'Teklif Al' }}</span>
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="relative rounded-sm overflow-hidden border border-[#E5E3DC] bg-[#F5F4F0] aspect-[4/3]">
                        <img src="{{ \App\Support\SiteImage::url($sec->image ?: asset('images/demo/hero-marble.png')) }}"
                             alt="Dörtyol Mermer ve granit mutfak tezgâhı uygulama örneği" fetchpriority="high" loading="eager" width="1200" height="900"
                             class="w-full h-full object-cover">
                        <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-sm border border-[#E5E3DC] p-4 rounded-sm flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-[#C49A22]">1995 — {{ date('Y') }}</p>
                                <p class="text-sm font-bold text-[#222222]">Doğrudan Atölyeden Üretim & Montaj</p>
                            </div>
                            <span class="px-3 py-1 bg-[#F5F4F0] text-xs font-semibold text-[#222222] rounded-sm">Dörtyol / Hatay</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @elseif($key === 'heritage')
    <!-- HERITAGE / 1995 & TRUST HIGHLIGHTS -->
    <section class="bg-[#F5F4F0] py-16 border-b border-[#E5E3DC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-5">
                    <div class="rounded-sm overflow-hidden border border-[#E5E3DC] aspect-[4/3] bg-white">
                        <img src="{{ \App\Support\SiteImage::url($sec->image ?: asset('images/demo/about-workshop.png')) }}" alt="{{ $sec->title }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-6">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22]">{{ $sec->subtitle }}</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#222222] leading-tight">{{ $sec->title }}</h2>
                    <div class="gold-rule"></div>
                    <p class="text-[#666666] leading-relaxed">{{ $sec->content }}</p>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2">
                        @foreach($sec->settings['items'] ?? [] as $stat)
                        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
                            <p class="text-xl font-bold text-[#C49A22]">{{ $stat['value'] }}</p>
                            <p class="text-xs text-[#222222] font-medium mt-1">{{ $stat['label'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    @elseif($key === 'services')
    <!-- SERVICE CATEGORIES -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22] mb-2">{{ $sec->subtitle }}</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#222222]">{{ $sec->title }}</h2>
                    <p class="text-[#666666] mt-2 max-w-2xl">{{ $sec->content }}</p>
                </div>
                <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#C49A22] hover:text-[#A68118] shrink-0">
                    <span>Tüm Hizmetlerimiz ({{ $allServices->count() }})</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredServices as $service)
                <a href="{{ route('services.show', $service->slug) }}" class="group bg-white border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm overflow-hidden transition-smooth flex flex-col">
                    <div class="aspect-[4/3] bg-[#F5F4F0] overflow-hidden">
                        <img src="{{ \App\Support\SiteImage::url($service->image ?: asset('images/demo/hero-marble.png')) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-smooth" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-base font-bold text-[#222222] group-hover:text-[#C49A22] transition-smooth">{{ $service->name }}</h3>
                            <p class="text-xs text-[#666666] mt-2 line-clamp-2 leading-relaxed">{{ $service->short_description }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#C49A22] mt-4">
                            Detayları İncele &rarr;
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    @elseif($key === 'featured_stones')
    <!-- FEATURED STONES / CATALOG -->
    <section class="py-20 bg-[#F5F4F0] border-y border-[#E5E3DC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22] mb-2">{{ $sec->subtitle }}</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#222222]">{{ $sec->title }}</h2>
                    <p class="text-[#666666] mt-2 max-w-2xl">{{ $sec->content }}</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-[#E5E3DC] hover:border-[#C49A22] text-sm font-semibold text-[#222222] rounded-sm transition-smooth shrink-0">
                    Kataloğun Tamamını Gör
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredProducts as $product)
                <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-hidden group hover:border-[#C49A22] transition-smooth">
                    <a href="{{ route('catalog.show', $product->slug) }}" class="block aspect-[4/3] bg-[#F5F4F0] overflow-hidden relative">
                        <img src="{{ \App\Support\SiteImage::url($product->cover_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-smooth" loading="lazy" decoding="async">
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-white/95 text-[11px] font-semibold text-[#222222] border border-[#E5E3DC] rounded-sm">
                            {{ $product->stone_type }}
                        </span>
                        @if(str_contains($product->cover_image ?? '', '/images/demo/'))<span class="absolute bottom-2 right-2 bg-white/95 text-xs px-2 py-1 rounded-sm">Temsili görsel</span>@endif
                    </a>
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2 text-xs text-[#666666] mb-1">
                            <span>{{ $product->product_code }}</span>
                            <span>{{ $product->color }}</span>
                        </div>
                        <a href="{{ route('catalog.show', $product->slug) }}" class="block text-lg font-bold text-[#222222] group-hover:text-[#C49A22] transition-smooth">{{ $product->name }}</a>
                        <p class="text-xs text-[#666666] mt-2 line-clamp-2">{{ $product->description }}</p>
                        <div class="mt-4 pt-3 border-t border-[#E5E3DC] flex items-center justify-between">
                            <a href="{{ route('catalog.show', $product->slug) }}" class="text-xs font-semibold text-[#222222] hover:text-[#C49A22]">Özellikleri Gör</a>
                            <a href="{{ route('quote.index', ['urun' => $product->name]) }}" class="text-xs font-semibold text-[#C49A22] hover:underline">Teklif Al</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    @elseif($key === 'projects' && $featuredProjects->isNotEmpty())
    <!-- COMPLETED PROJECTS -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22] mb-2">{{ \Illuminate\Support\Str::contains(strtolower($sec->subtitle ?? ''), 'demo') ? 'Referans uygulamalar' : $sec->subtitle }}</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#222222]">{{ $sec->title }}</h2>
                    <p class="text-[#666666] mt-2 max-w-2xl">{{ $sec->content }}</p>
                </div>
                <a href="{{ route('projects.index') }}" class="text-sm font-semibold text-[#C49A22] hover:underline shrink-0">Tüm Projeler &rarr;</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredProjects as $project)
                <a href="{{ route('projects.show', $project->slug) }}" class="group border border-[#E5E3DC] rounded-sm overflow-hidden bg-white hover:border-[#C49A22] transition-smooth">
                    <div class="aspect-[16/10] bg-[#F5F4F0] overflow-hidden">
                        <img src="{{ \App\Support\SiteImage::url($project->main_image) }}" alt="{{ $project->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-smooth" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5">
                        <div class="flex items-center gap-2 text-xs text-[#C49A22] font-semibold mb-1">
                            <span>{{ $project->service?->name ?? 'Uygulama' }}</span>
                            <span>•</span>
                            <span>{{ $project->location }}</span>
                        </div>
                        <h3 class="text-base font-bold text-[#222222] group-hover:text-[#C49A22] transition-smooth">{{ $project->name }}</h3>
                        <p class="text-xs text-[#666666] mt-2 line-clamp-2">{{ $project->description }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    @elseif($key === 'why_us')
    <!-- WHY DÖRTYOL MERMER -->
    <section class="py-20 bg-[#222222] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22] mb-2">{{ $sec->subtitle }}</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-white">{{ $sec->title }}</h2>
                <p class="text-white/70 mt-3">{{ $sec->content }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($sec->settings['reasons'] ?? [] as $index => $reason)
                <div class="p-6 border border-white/10 bg-white/5 rounded-sm">
                    <span class="text-2xl font-display font-bold text-[#C49A22]">0{{ $index + 1 }}</span>
                    <h3 class="text-base font-bold text-white mt-3 mb-2">{{ $reason['title'] }}</h3>
                    <p class="text-sm text-white/70 leading-relaxed">{{ $reason['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    @elseif($key === 'certificates' && $certificates->isNotEmpty())
    <!-- CERTIFICATES -->
    <section class="py-20 bg-[#F5F4F0] border-b border-[#E5E3DC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22] mb-2">{{ $sec->subtitle }}</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#222222]">{{ $sec->title }}</h2>
                <p class="text-sm text-[#666666] mt-2">{{ $sec->content }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                @foreach($certificates as $cert)
                <div class="bg-white border border-[#E5E3DC] p-6 rounded-sm flex flex-col sm:flex-row gap-5 items-center">
                    @if($cert->image)
                    <img src="{{ \App\Support\SiteImage::url($cert->image) }}" alt="{{ $cert->title }}" class="w-36 h-28 object-cover border border-[#E5E3DC] rounded-sm shrink-0" loading="lazy" decoding="async">
                    @endif
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#C49A22]">{{ $cert->issued_by }}</span>
                        <h3 class="text-base font-bold text-[#222222] mt-1">{{ $cert->title }}</h3>
                        <p class="text-xs text-[#666666] mt-2 leading-relaxed">{{ $cert->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    @elseif($key === 'reviews' && $reviews->isNotEmpty())
    <!-- CUSTOMER REVIEWS -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22] mb-2">{{ $sec->subtitle }}</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#222222]">{{ $sec->title }}</h2>
                <p class="text-xs text-[#666666] mt-2">{{ \Illuminate\Support\Str::contains(strtolower($sec->content ?? ''), ['demo', 'admin']) ? 'Müşterilerimizin deneyimleri ve geri bildirimleri.' : $sec->content }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($reviews as $rev)
                <div class="p-6 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-[#C49A22] mb-3">
                            @for($s = 1; $s <= $rev->rating; $s++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-sm text-[#222222] leading-relaxed">"{{ $rev->content }}"</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-[#E5E3DC] flex items-center justify-between text-xs">
                        <span class="font-bold text-[#222222]">{{ $rev->name }}</span>
                        <span class="text-[#666666]">{{ $rev->service }} {{ $rev->location ? '• '.$rev->location : '' }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    @elseif($key === 'faqs' && $faqs->isNotEmpty())
    <!-- FAQS -->
    <section class="py-20 bg-[#F5F4F0] border-t border-[#E5E3DC]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22] mb-2">{{ $sec->subtitle }}</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#222222]">{{ $sec->title }}</h2>
                <p class="text-sm text-[#666666] mt-2">{{ $sec->content }}</p>
            </div>
            <div class="space-y-3" x-data="{ openId: {{ $faqs->first()?->id ?? 'null' }} }">
                @foreach($faqs as $faq)
                <div class="bg-white border border-[#E5E3DC] rounded-sm">
                    <button @click="openId = openId === {{ $faq->id }} ? null : {{ $faq->id }}" type="button"
                            class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-semibold text-sm sm:text-base text-[#222222]">
                        <span>{{ $faq->question }}</span>
                        <span class="text-[#C49A22] text-xl font-normal" x-text="openId === {{ $faq->id }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openId === {{ $faq->id }}" x-collapse class="px-5 pb-4 text-sm text-[#666666] leading-relaxed border-t border-[#E5E3DC]/60 pt-3">
                        {{ $faq->answer }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    @elseif($key === 'cta_quote')
    <!-- QUOTE CTA SECTION -->
    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#222222] text-white p-8 sm:p-12 rounded-sm border border-[#C49A22]/40 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="space-y-3 max-w-xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22]">{{ $sec->subtitle }}</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold">{{ $sec->title }}</h2>
                    <p class="text-sm text-white/75 leading-relaxed">{{ $sec->content }}</p>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ route('quote.index') }}" class="px-6 py-3.5 bg-[#C49A22] hover:bg-[#A68118] text-white text-sm font-semibold rounded-sm transition-smooth">
                        Hemen Teklif Al
                    </a>
                    <a href="{{ route('contact.index') }}" class="px-6 py-3.5 border border-white/25 hover:border-[#C49A22] text-white text-sm font-semibold rounded-sm transition-smooth">
                        İletişime Geç
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif
@endforeach
@if(!empty($siteSettings['address']))
<section class="border-t border-[#E5E3DC] bg-[#F5F4F0] py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="space-y-2">
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#222222]">Dörtyol Mermer işletmemizi ziyaret edin</h2>
            <p class="text-sm text-[#666666]">{{ $siteSettings['address'] }}</p>
            @if(!empty($siteSettings['location_directions']))<p class="text-sm text-[#666666]">{{ $siteSettings['location_directions'] }}</p>@endif
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            @if($map = \App\Support\Seo::mapUrl($siteSettings, true))<a href="{{ $map }}" target="_blank" rel="noopener" class="px-5 py-3 bg-[#C49A22] text-white text-sm font-semibold rounded-sm">Yol Tarifi Al</a>@endif
            <a href="{{ route('contact.index') }}" class="px-5 py-3 bg-white border border-[#E5E3DC] text-sm font-semibold rounded-sm">İletişim Bilgileri</a>
        </div>
    </div>
</section>
@endif
@endsection
