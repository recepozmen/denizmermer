@extends('layouts.app')

@section('title', 'Dörtyol Mermer İletişim ve Konum | Hatay Dörtyol')
@section('meta_description', 'Dörtyol Mermer işletme adresi: ' . ($siteSettings['address'] ?? \App\Support\LocalSeoDefaults::ADDRESS) . '. Harita, telefon, WhatsApp ve yol tarifi.')

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> / <span class="text-[#222222] font-semibold">İletişim</span>
        </nav>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-[#222222]">Dörtyol Mermer İletişim ve Konum</h1>
        <p class="text-[#666666] mt-3 max-w-2xl">Atölyemizi ziyaret edebilir, telefon veya WhatsApp üzerinden doğrudan ustalarımızla görüşebilirsiniz.</p>
    </div>
</section>

<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Info -->
        <div class="lg:col-span-5 space-y-6">
            <div class="p-6 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm space-y-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C49A22]">Adres</p>
                    <p class="text-sm font-medium text-[#222222] mt-1">{{ $siteSettings['address'] ?? '' }}</p>
                    @if(!empty($siteSettings['location_directions']))<p class="text-sm text-[#666666] mt-2">{{ $siteSettings['location_directions'] }}</p>@endif
                    @if(!empty($siteSettings['location_plus_code']))<p class="text-xs text-[#666666] mt-2">Plus Code: <strong>{{ $siteSettings['location_plus_code'] }}</strong></p>@endif
                    <div class="flex flex-wrap gap-2 mt-4">
                        @if($maps = \App\Support\Seo::mapUrl($siteSettings))<a href="{{ $maps }}" target="_blank" rel="noopener" class="px-4 py-2 bg-white border border-[#E5E3DC] rounded-sm text-xs font-semibold">Haritada Gör</a>@endif
                        @if($directions = \App\Support\Seo::mapUrl($siteSettings, true))<a href="{{ $directions }}" target="_blank" rel="noopener" class="px-4 py-2 bg-[#C49A22] text-white rounded-sm text-xs font-semibold">Yol Tarifi Al</a>@endif
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C49A22]">Telefon & WhatsApp</p>
                    <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone'] ?? '') }}" onclick="trackContactClick('phone')" class="block text-lg font-bold text-[#222222] mt-1 hover:text-[#C49A22]">{{ $siteSettings['phone'] ?? '' }}</a>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C49A22]">E-posta</p>
                    <p class="text-sm text-[#222222] mt-1">{{ $siteSettings['email'] ?? '' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C49A22]">Çalışma Saatleri</p>
                    <p class="text-sm text-[#222222] mt-1">{{ $siteSettings['working_hours'] ?? '' }}</p>
                </div>
            </div>

            @if(!empty($siteSettings['google_maps_embed']))
            <div x-data="{mapOpen: false}" class="border border-[#E5E3DC] rounded-sm overflow-hidden bg-[#F5F4F0]">
                <button x-show="!mapOpen" @click="mapOpen = true" type="button" class="w-full p-5 font-semibold text-sm">Haritayı yükle</button>
                <template x-if="mapOpen"><iframe src="{{ $siteSettings['google_maps_embed'] }}" title="Dörtyol Mermer işletme konumu" class="w-full aspect-[4/3] border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></template>
            </div>
            @endif
        </div>

        <!-- Form -->
        <div class="lg:col-span-7">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-sm">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-sm">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="bg-[#F5F4F0] border border-[#E5E3DC] p-6 sm:p-8 rounded-sm space-y-5">
                @csrf
                <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">
                <h2 class="text-xl font-bold text-[#222222]">Bize Mesaj Gönderin</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-1.5">Ad Soyad *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 bg-white border border-[#E5E3DC] rounded-sm text-sm focus:border-[#C49A22] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-1.5">Telefon *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required class="w-full px-3.5 py-2.5 bg-white border border-[#E5E3DC] rounded-sm text-sm focus:border-[#C49A22] focus:outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-1.5">E-posta</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full px-3.5 py-2.5 bg-white border border-[#E5E3DC] rounded-sm text-sm focus:border-[#C49A22] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-1.5">Konu</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" class="w-full px-3.5 py-2.5 bg-white border border-[#E5E3DC] rounded-sm text-sm focus:border-[#C49A22] focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-1.5">Mesajınız *</label>
                    <textarea name="message" rows="5" required class="w-full px-3.5 py-2.5 bg-white border border-[#E5E3DC] rounded-sm text-sm focus:border-[#C49A22] focus:outline-none">{{ old('message') }}</textarea>
                </div>
                <div class="flex items-start gap-2.5">
                    <input type="checkbox" name="kvkk_accepted" id="kvkk_contact" value="1" required class="mt-1 accent-[#C49A22]">
                    <label for="kvkk_contact" class="text-xs text-[#666666]">
                        <button type="button" @click="kvkkModal = true" class="text-[#C49A22] underline font-semibold">KVKK Aydınlatma Metni</button>'ni okudum ve kabul ediyorum.
                    </label>
                </div>
                <button type="submit" class="px-7 py-3 bg-[#C49A22] hover:bg-[#A68118] text-white text-sm font-semibold rounded-sm transition-smooth">
                    Mesajı Gönder
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
