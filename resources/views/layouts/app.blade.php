<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $seoMeta = \App\Support\Seo::metadata($siteSettings, $__env->yieldContent('title', $siteSettings['seo_title'] ?? \App\Support\LocalSeoDefaults::TITLE), $__env->yieldContent('meta_description', $siteSettings['seo_description'] ?? ''), $__env->yieldContent('og_image', '/images/demo/hero-marble.png'), $__env->yieldContent('og_type', 'website'));
        $locationMap = \App\Support\Seo::mapUrl($siteSettings);
        $locationDirections = \App\Support\Seo::mapUrl($siteSettings, true);
        $schemaGraph = \App\Support\Seo::graph($siteSettings, $seoMeta, $brandLogo, ['service' => $service ?? null, 'product' => $product ?? null, 'project' => $project ?? null, 'post' => $post ?? null]);
    @endphp
    <title>{{ $seoMeta['title'] }}</title>
    <meta name="description" content="{{ $seoMeta['description'] }}">
    <link rel="canonical" href="{{ $seoMeta['canonical'] }}">
    <meta name="robots" content="{{ $seoMeta['robots'] }}">

    <!-- Open Graph -->
    <meta property="og:type" content="{{ $seoMeta['type'] }}">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:site_name" content="{{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}">
    <meta property="og:title" content="{{ $seoMeta['title'] }}">
    <meta property="og:description" content="{{ $seoMeta['description'] }}">
    <meta property="og:url" content="{{ $seoMeta['canonical'] }}">
    <meta property="og:image" content="{{ $seoMeta['image'] }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoMeta['title'] }}">
    <meta name="twitter:description" content="{{ $seoMeta['description'] }}">
    <meta name="twitter:image" content="{{ $seoMeta['image'] }}">

    @if($brandFavicon)
    <link rel="icon" href="{{ $brandFavicon }}">
    @endif

    @if(!empty($siteSettings['google_site_verification']))
    <meta name="google-site-verification" content="{{ $siteSettings['google_site_verification'] }}">
    @endif

    <!-- Fonts with safe system fallback -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --site-primary-color: {{ $siteSettings['primary_color'] ?? '#C49A22' }};
            --site-bg-color: {{ $siteSettings['bg_color'] ?? '#FFFFFF' }};
            --site-surface-color: {{ $siteSettings['surface_color'] ?? '#F5F4F0' }};
            --site-text-color: {{ $siteSettings['text_color'] ?? '#222222' }};
        }
    </style>

    <script type="application/ld+json">{!! json_encode($schemaGraph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
    @stack('head')

    @if(!empty($siteSettings['google_analytics_id']))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings['google_analytics_id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $siteSettings['google_analytics_id'] }}');
    </script>
    @endif

    @if(!empty($siteSettings['meta_pixel_id']))
    <script>
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
        n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
        document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ $siteSettings['meta_pixel_id'] }}');
        fbq('track', 'PageView');
    </script>
    @endif
</head>
<body class="bg-[var(--site-bg-color)] text-[var(--site-text-color)] antialiased selection:bg-[#C49A22]/20" x-data="{ mobileMenu: false, kvkkModal: false }">
    <!-- Top Info Bar -->
    <div class="hidden xl:block bg-[#222222] text-[#F5F4F0] text-xs py-2 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <span class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C49A22]"></span>
                    <span>{{ $siteSettings['tagline'] ?? "1995'ten Bugüne Gelen Ustalık." }}</span>
                </span>
                <span class="text-white/60">|</span>
                <span>{{ $siteSettings['working_hours'] ?? 'Pazartesi - Cumartesi: 08:30 - 18:30' }}</span>
            </div>
            <div class="flex items-center gap-5">
                @if(!empty($siteSettings['phone']))
                <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone']) }}" onclick="trackContactClick('phone')" class="hover:text-[#C49A22] transition-smooth font-medium">
                    {{ $siteSettings['phone'] }}
                </a>
                @endif
                @if(!empty($siteSettings['email']))
                <a href="mailto:{{ $siteSettings['email'] }}" class="hover:text-[#C49A22] transition-smooth">
                    {{ $siteSettings['email'] }}
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-[#E5E3DC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group min-w-0 shrink-0">
                    @if($brandLogo)
                        <img src="{{ $brandLogo }}" alt="{{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}" class="h-11 max-w-[130px] sm:max-w-[160px] w-auto object-contain">
                    @else
                        <div class="w-11 h-11 bg-[#222222] border border-[#C49A22] flex items-center justify-center rounded-sm transition-smooth group-hover:bg-[#C49A22]">
                            <svg class="w-6 h-6 text-[#C49A22] group-hover:text-white transition-smooth" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M4 20h16M6 20V7l6-3 6 3v13M9 12h6M9 16h6"/>
                            </svg>
                        </div>
                    @endif
                    <div @class(['min-w-0', 'hidden sm:block' => $brandLogo])>
                        <span class="block text-lg font-bold tracking-tight text-[#222222] leading-tight">{{ $siteSettings['site_name'] ?? 'DÖRTYOL MERMER' }}</span>
                        <span class="block text-[11px] uppercase tracking-[0.16em] text-[#C49A22] font-semibold">Kuruluş {{ $siteSettings['founded_year'] ?? '1995' }}</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                @php
                    $configuredMenu = json_decode($siteSettings['header_menu'] ?? '[]', true);
                    $menuItems = is_array($configuredMenu) ? array_values(array_filter($configuredMenu, fn ($item) => is_array($item) && is_string($item['label'] ?? null) && is_string($item['url'] ?? null) && (str_starts_with($item['url'], '/') && !str_starts_with($item['url'], '//') || preg_match('~^https?://~i', $item['url'])))) : [];
                    $menuItems = $menuItems ?: [
                        ['label' => 'Ana Sayfa', 'url' => '/'],
                        ['label' => 'Kurumsal', 'url' => '/kurumsal'],
                        ['label' => 'Hizmetlerimiz', 'url' => '/hizmetlerimiz'],
                        ['label' => 'Taş Kataloğu', 'url' => '/katalog'],
                        ['label' => 'Yapay Zekâ ile Tasarla', 'url' => '/yapay-zeka-ile-tasarla'],
                        ['label' => 'Projelerimiz', 'url' => '/projelerimiz'],
                        ['label' => 'Blog', 'url' => '/blog'],
                        ['label' => 'İletişim', 'url' => '/iletisim'],
                    ];
                @endphp
                <nav class="hidden xl:flex items-center gap-3 2xl:gap-4" aria-label="Ana Menü">
                    @foreach($menuItems as $item)
                        @php
                            $itemUrl = $item['url'] ?? '/';
                            $isCurrent = $itemUrl === '/' ? request()->is('/') : request()->is(ltrim($itemUrl, '/') . '*');
                        @endphp
                        <a href="{{ url($itemUrl) }}" class="text-sm font-medium transition-smooth py-1 border-b-2 {{ $isCurrent ? 'text-[#C49A22] border-[#C49A22]' : 'text-[#222222] border-transparent hover:text-[#C49A22]' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- CTA & Mobile Toggle -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('quote.index') }}" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 bg-[#C49A22] hover:bg-[#A68118] text-white text-sm font-semibold rounded-sm transition-smooth">
                        <span>Teklif Al</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <button @click="mobileMenu = !mobileMenu" type="button" class="xl:hidden p-2 rounded-sm border border-[#E5E3DC] text-[#222222]" aria-label="Menüyü Aç" :aria-expanded="mobileMenu.toString()">
                        <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div x-show="mobileMenu" x-cloak x-transition class="xl:hidden bg-white border-t border-[#E5E3DC] max-h-[65vh] overflow-y-auto">
            <div class="px-4 py-4 space-y-2">
                @foreach($menuItems as $item)
                    <a href="{{ url($item['url']) }}" class="block px-3 py-2.5 text-sm font-medium text-[#222222] hover:bg-[#F5F4F0] hover:text-[#C49A22] rounded-sm">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('quote.index') }}" class="block text-center mt-3 px-4 py-3 bg-[#C49A22] text-white text-sm font-semibold rounded-sm">
                    Ücretsiz Teklif Al
                </a>
            </div>
        </div>
    <!-- Contact actions -->
    @php
        $waMessage = View::hasSection('whatsapp_message')
            ? html_entity_decode(trim(View::getSection('whatsapp_message')), ENT_QUOTES, 'UTF-8')
            : ($siteSettings['whatsapp_default_message'] ?? 'Merhaba, Dörtyol Mermer hakkında bilgi almak istiyorum.');
        $waNumber = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '');
        $waLink = $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . urlencode($waMessage) : '#';
        $phoneNumber = preg_replace('/\s+/', '', $siteSettings['phone'] ?? '');
    @endphp
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pb-2 flex justify-end flex-wrap gap-2 items-center">
        @if(($siteSettings['show_phone_btn'] ?? '1') === '1' && !empty($phoneNumber))
        <a href="tel:{{ $phoneNumber }}"
           onclick="trackContactClick('phone')"
           style="background-color: {{ $siteSettings['phone_color'] ?? '#C49A22' }};"
           class="group flex items-center gap-2.5 text-white px-3 py-2 rounded-sm hover:opacity-90 transition-smooth"
           aria-label="Hemen Ara">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <span class="inline text-xs font-semibold tracking-wide">Hemen Ara</span>
        </a>
        @endif

        @if(($siteSettings['show_whatsapp_btn'] ?? '1') === '1' && !empty($waNumber))
        <a href="{{ $waLink }}"
           target="_blank"
           rel="noopener"
           onclick="trackContactClick('whatsapp')"
           style="background-color: {{ $siteSettings['whatsapp_color'] ?? '#25D366' }};"
           class="group flex items-center gap-2.5 text-white px-3 py-2 rounded-sm hover:opacity-90 transition-smooth"
           aria-label="WhatsApp ile İletişime Geç">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            <span class="inline text-xs font-semibold tracking-wide">WhatsApp</span>
        </a>
        @endif
    </div>

    </header>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Corporate Footer -->
    <footer class="bg-[#222222] text-[#F5F4F0] mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        @if($brandLogo)
                            <div class="bg-white rounded-sm p-1.5 shrink-0"><img src="{{ $brandLogo }}" alt="{{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}" class="h-10 max-w-[110px] w-auto object-contain"></div>
                        @else
                            <div class="w-10 h-10 bg-[#C49A22] flex items-center justify-center rounded-sm text-white font-bold shrink-0">DM</div>
                        @endif
                        <div>
                            <h3 class="font-bold text-white tracking-tight">{{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}</h3>
                            <p class="text-[11px] uppercase tracking-widest text-[#C49A22]">{{ $siteSettings['tagline'] ?? "1995'ten Bugüne Gelen Ustalık." }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-white/70 leading-relaxed mb-5">
                        {{ $siteSettings['footer_about'] ?? '' }}
                    </p>
                    <div class="flex items-center gap-3">
                        @if(!empty($siteSettings['instagram_url']) && trim((string) parse_url($siteSettings['instagram_url'], PHP_URL_PATH), '/') !== '')
                        <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-sm border border-white/15 flex items-center justify-center hover:border-[#C49A22] hover:text-[#C49A22] transition-smooth" aria-label="Instagram">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        @endif
                        @if(!empty($siteSettings['facebook_url']) && trim((string) parse_url($siteSettings['facebook_url'], PHP_URL_PATH), '/') !== '')
                        <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-sm border border-white/15 flex items-center justify-center hover:border-[#C49A22] hover:text-[#C49A22] transition-smooth" aria-label="Facebook">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Kurumsal Bağlantılar</h4>
                    <ul class="space-y-2.5 text-sm text-white/75">
                        <li><a href="{{ route('about') }}" class="hover:text-[#C49A22] transition-smooth">Kurumsal & Hikayemiz</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-[#C49A22] transition-smooth">Hizmetlerimiz</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-[#C49A22] transition-smooth">Taş ve Ürün Kataloğu</a></li>
                        <li><a href="{{ route('ai-designer.index') }}" class="hover:text-[#C49A22] transition-smooth">Yapay Zekâ ile Tasarla</a></li>
                        <li><a href="{{ route('projects.index') }}" class="hover:text-[#C49A22] transition-smooth">Tamamlanan Projeler</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-[#C49A22] transition-smooth">Bilgi Bankası / Blog</a></li>
                        <li><a href="{{ route('quote.index') }}" class="hover:text-[#C49A22] transition-smooth">Ücretsiz Teklif Al</a></li>
                    </ul>
                </div>

                <!-- Popular Services -->
                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Başlıca Uygulamalar</h4>
                    <ul class="space-y-2.5 text-sm text-white/75">
                        @foreach($footerServices as $footerService)
                            <li><a href="{{ route('services.show', $footerService->slug) }}" class="hover:text-[#C49A22] transition-smooth">{{ $footerService->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">İletişim Bilgileri</h4>
                    <ul class="space-y-3 text-sm text-white/75">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#C49A22] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            @if($locationMap)<a href="{{ $locationMap }}" target="_blank" rel="noopener" class="hover:text-[#C49A22]">{{ $siteSettings['address'] ?? 'Dörtyol / Hatay' }}</a>@else<span>{{ $siteSettings['address'] ?? 'Dörtyol / Hatay' }}</span>@endif
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#C49A22] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone'] ?? '') }}" onclick="trackContactClick('phone')" class="hover:text-[#C49A22]">{{ $siteSettings['phone'] ?? '' }}</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#C49A22] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $siteSettings['working_hours'] ?? '' }}</span>
                        </li>
                        <li>
                            <button @click="kvkkModal = true" type="button" class="text-xs underline text-white/60 hover:text-[#C49A22]">
                                KVKK Aydınlatma Metni
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/60">
                <p>© {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}. Tüm hakları saklıdır.</p>
                <p class="tracking-wide text-white/75 font-medium">{{ $siteSettings['footer_credit'] ?? 'Designed & Developed by BYNIES' }}</p>
            </div>
        </div>
    </footer>

    <!-- KVKK Modal -->
    <div x-show="kvkkModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @click.self="kvkkModal = false">
        <div class="bg-white max-w-lg w-full p-6 rounded-sm border border-[#E5E3DC] shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-[#222222]">KVKK Aydınlatma Metni</h3>
                <button @click="kvkkModal = false" class="text-[#666666] hover:text-[#222222]">&times;</button>
            </div>
            <p class="text-sm text-[#222222]/80 leading-relaxed whitespace-pre-line">{{ $siteSettings['kvkk_text'] ?? '' }}</p>
            <div class="mt-6 text-right">
                <button @click="kvkkModal = false" class="px-4 py-2 bg-[#222222] text-white text-xs font-semibold rounded-sm">Kapat</button>
            </div>
        </div>
    </div>

    <script>
        function trackContactClick(type) {
            try {
                fetch('{{ route('contact.track') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        type: type,
                        page: window.location.pathname
                    }),
                    keepalive: true
                });
            } catch (e) {}
        }
    </script>
    @stack('scripts')
</body>
</html>
