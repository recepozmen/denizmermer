@extends('layouts.admin')

@section('title', 'Genel, İletişim & SEO Ayarları')
@section('page_title', 'Site, İletişim, Tasarım & SEO Ayarları')

@section('content')
<form action="{{ route('admin.cms.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    <input type="hidden" name="contact_form_submitted" value="1">
<nav class="flex flex-wrap gap-2 sticky top-16 z-10 bg-[#F5F4F0] py-2"><a href="#brand-settings" class="bg-white border px-3 py-2 text-xs font-semibold rounded-sm">Marka & logo</a><a href="#contact-settings" class="bg-white border px-3 py-2 text-xs font-semibold rounded-sm">İletişim & konum</a><a href="#seo-settings" class="bg-white border px-3 py-2 text-xs font-semibold rounded-sm">SEO & menü</a><button class="bg-[#C49A22] text-white px-3 py-2 rounded-sm text-xs font-semibold ml-auto" type="submit">Ayarları kaydet</button></nav>

    <!-- Marka & Tasarım -->
    <div id="brand-settings" class="scroll-mt-24 bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-4">
        <h2 class="text-base font-bold text-[#222222] border-b border-[#E5E3DC] pb-2">Kurumsal Marka, Logo ve Renk Ayarları</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">İşletme Adı</label>
                <input type="text" name="site_name" value="{{ $siteSettings['site_name'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Ana Marka Mesajı</label>
                <input type="text" name="tagline" value="{{ $siteSettings['tagline'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kuruluş Yılı</label>
                <input type="text" name="founded_year" value="{{ $siteSettings['founded_year'] ?? '1995' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">Ana Renk (Koyu Sarı)</label>
                <input type="color" name="primary_color" value="{{ $siteSettings['primary_color'] ?? '#C49A22' }}" class="h-10 w-full border border-[#E5E3DC] rounded-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Arka Plan</label>
                <input type="color" name="bg_color" value="{{ $siteSettings['bg_color'] ?? '#FFFFFF' }}" class="h-10 w-full border border-[#E5E3DC] rounded-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Yardımcı Arka Plan</label>
                <input type="color" name="surface_color" value="{{ $siteSettings['surface_color'] ?? '#F5F4F0' }}" class="h-10 w-full border border-[#E5E3DC] rounded-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Metin Rengi</label>
                <input type="color" name="text_color" value="{{ $siteSettings['text_color'] ?? '#222222' }}" class="h-10 w-full border border-[#E5E3DC] rounded-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
            <div>
                <label class="block text-xs font-bold mb-1">Kurumsal Logo Yükle</label>
                @if($brandLogo)<img src="{{ $brandLogo }}" alt="Mevcut kurumsal logo" class="max-h-20 max-w-[200px] object-contain mb-2 border border-[#E5E3DC] p-2 rounded-sm">@endif
                <input type="file" name="logo_file" accept="image/png,image/jpeg,image/webp,image/gif,image/bmp" class="text-xs">
                <p class="text-xs text-[#666666] mt-1">PNG, JPG, WEBP, GIF veya BMP; en fazla 2 MB. Şeffaf PNG önerilir.</p>
                @if(!empty($siteSettings['logo_path']) && !$brandLogo)<p class="text-xs text-red-700">Kayıtlı logo dosyası bulunamadı. Yeni logo yükleyin.</p>@endif
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Favicon Yükle</label>
                @if($brandFavicon)<img src="{{ $brandFavicon }}" alt="Mevcut favicon" class="h-10 w-10 object-contain mb-2 border border-[#E5E3DC] p-1 rounded-sm">@endif
                <input type="file" name="favicon_file" accept="image/png,image/jpeg,image/webp,image/gif,image/bmp" class="text-xs">
                <p class="text-xs text-[#666666] mt-1">En fazla 1 MB; ayrı favicon yoksa logo kullanılır.</p>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Footer Kısa Açıklama</label>
            <textarea name="footer_about" rows="2" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ $siteSettings['footer_about'] ?? '' }}</textarea>
        </div>
    </div>

    <!-- İletişim & Sabit Butonlar -->
    <div id="contact-settings" class="scroll-mt-24 bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-4">
        <h2 class="text-base font-bold text-[#222222] border-b border-[#E5E3DC] pb-2">İletişim Bilgileri ve Sabit WhatsApp / Telefon Butonları</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">Telefon Numarası</label>
                <input type="text" name="phone" value="{{ $siteSettings['phone'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">WhatsApp Numarası (905XXXXXXXXX)</label>
                <input type="text" name="whatsapp_number" value="{{ $siteSettings['whatsapp_number'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">E-posta Adresi</label>
                <input type="email" name="email" value="{{ $siteSettings['email'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Varsayılan WhatsApp Mesajı</label>
            <input type="text" name="whatsapp_default_message" value="{{ $siteSettings['whatsapp_default_message'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
            <div>
                <label class="block text-xs font-bold mb-1">WhatsApp Buton Rengi</label>
                <input type="color" name="whatsapp_color" value="{{ $siteSettings['whatsapp_color'] ?? '#25D366' }}" class="h-10 w-full border border-[#E5E3DC] rounded-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Telefon Buton Rengi</label>
                <input type="color" name="phone_color" value="{{ $siteSettings['phone_color'] ?? '#C49A22' }}" class="h-10 w-full border border-[#E5E3DC] rounded-sm">
            </div>
            <label class="flex items-center gap-2 text-xs font-semibold pt-4">
                <input type="checkbox" name="show_whatsapp_btn" value="1" @checked(($siteSettings['show_whatsapp_btn'] ?? '1') === '1') class="accent-[#C49A22]">
                WhatsApp Butonu Görünsün
            </label>
            <label class="flex items-center gap-2 text-xs font-semibold pt-4">
                <input type="checkbox" name="show_phone_btn" value="1" @checked(($siteSettings['show_phone_btn'] ?? '1') === '1') class="accent-[#C49A22]">
                Telefon Butonu Görünsün
            </label>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">Adres</label>
                <textarea name="address" rows="2" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ $siteSettings['address'] ?? '' }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Çalışma Saatleri</label>
                <input type="text" name="working_hours" value="{{ $siteSettings['working_hours'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Google Maps Linki</label>
                <input type="text" name="google_maps_url" value="{{ $siteSettings['google_maps_url'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Google Maps Embed URL</label>
                <input type="text" name="google_maps_embed" value="{{ $siteSettings['google_maps_embed'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div><label class="block text-xs font-bold mb-1">Enlem</label><input type="number" step="any" min="-90" max="90" name="location_latitude" value="{{ $siteSettings['location_latitude'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Boylam</label><input type="number" step="any" min="-180" max="180" name="location_longitude" value="{{ $siteSettings['location_longitude'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Posta kodu</label><input type="text" name="postal_code" value="{{ $siteSettings['postal_code'] ?? '' }}" maxlength="5" inputmode="numeric" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
            <div><label class="block text-xs font-bold mb-1">Plus Code</label><input type="text" name="location_plus_code" value="{{ $siteSettings['location_plus_code'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        </div>
        <div><label class="block text-xs font-bold mb-1">Yol Tarifi Açıklaması</label><textarea name="location_directions" rows="2" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ $siteSettings['location_directions'] ?? '' }}</textarea></div>
        <p class="text-xs text-[#666666]">Harita ve navigasyon bağlantıları koordinatlardan otomatik oluşturulur. Embed alanı isteğe bağlıdır.</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">Instagram URL</label>
                <input type="text" name="instagram_url" value="{{ $siteSettings['instagram_url'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Facebook URL</label>
                <input type="text" name="facebook_url" value="{{ $siteSettings['facebook_url'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">YouTube URL</label>
                <input type="text" name="youtube_url" value="{{ $siteSettings['youtube_url'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
        </div>
    </div>

    <!-- SEO & Entegrasyonlar & Menü & KVKK -->
    <div id="seo-settings" class="scroll-mt-24 bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-4">
        <h2 class="text-base font-bold text-[#222222] border-b border-[#E5E3DC] pb-2">SEO, Analitik Entegrasyonlar & KVKK</h2>
        <div class="flex flex-wrap items-center justify-between gap-3 bg-[#F5F4F0] border border-[#E5E3DC] p-3 rounded-sm text-xs">
            <div><strong>{{ \App\Support\Seo::indexable() ? 'Arama motoru indeksleme açık' : 'Test / önizleme: indeksleme kapalı' }}</strong><p class="mt-1 text-[#666666]">Gerçek alan adı yayına alındığında Search Console’a site haritasını gönderin.</p></div>
            <div class="flex gap-3"><a href="{{ route('sitemap') }}" target="_blank" rel="noopener" class="font-semibold text-[#987510]">Sitemap.xml</a><a href="{{ route('robots') }}" target="_blank" rel="noopener" class="font-semibold text-[#987510]">Robots.txt</a></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">Varsayılan SEO Başlığı</label>
                <input type="text" name="seo_title" value="{{ $siteSettings['seo_title'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Hedef Arama İfadeleri (İçerik Rehberi)</label>
                <input type="text" name="seo_keywords" value="{{ $siteSettings['seo_keywords'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <p class="text-xs text-[#666666] mt-1">Google sıralaması için meta anahtar kelime etiketi kullanılmaz; bu alan içerik planına yardımcı olur.</p>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Varsayılan Meta Açıklama</label>
            <textarea name="seo_description" rows="2" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ $siteSettings['seo_description'] ?? '' }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">Google Analytics 4 ID</label>
                <input type="text" name="google_analytics_id" value="{{ $siteSettings['google_analytics_id'] ?? '' }}" placeholder="G-XXXXXXXXXX" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Google Search Console Doğrulama Kodu</label>
                <input type="text" name="google_site_verification" value="{{ $siteSettings['google_site_verification'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Meta Pixel ID</label>
                <input type="text" name="meta_pixel_id" value="{{ $siteSettings['meta_pixel_id'] ?? '' }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
            </div>
        </div>
        <div>
            <div x-data="menuEditor(@js(array_values((array) json_decode(old('header_menu', $siteSettings['header_menu'] ?? '[]'), true))))" class="space-y-3">
<h3 class="font-bold text-sm">Üst menü düzenleyicisi</h3>
<input type="hidden" name="header_menu" :value="JSON.stringify(items)" value="{{ old('header_menu', $siteSettings['header_menu'] ?? '[]') }}">
<template x-for="(item,index) in items" :key="index"><div class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-3 border border-[#E5E3DC] rounded-sm" @dragover.prevent @drop.prevent="move(dragIndex,index)">
<label class="text-xs">Menü adı<input x-model="item.label" required placeholder="Menü adı" class="block w-full border p-2 text-sm"></label><label class="text-xs">Bağlantı<input x-model="item.url" required placeholder="/iletisim" class="block w-full border p-2 text-sm"></label>
<div class="flex gap-2"><button type="button" draggable="true" @dragstart="dragIndex=index; $event.dataTransfer.setData('text/plain',index)" class="cursor-grab border text-xs px-2 py-1">↕ Sürükle</button><button type="button" @click="move(index,index-1)" :disabled="index===0" class="border px-2 py-1 text-xs disabled:opacity-30">↑</button><button type="button" @click="move(index,index+1)" :disabled="index===items.length-1" class="border px-2 py-1 text-xs disabled:opacity-30">↓</button><button type="button" @click="items.splice(index,1)" class="text-red-700 text-xs px-2">Kaldır</button></div>
</div></template><button type="button" @click="items.push({label:'',url:'/'})" class="border px-3 py-2 text-xs font-bold">+ Menü ekle</button><p class="text-xs text-[#666666]">Sürükleyerek veya oklarla sıralayın. Değişiklikler tüm ayarları kaydettiğinizde yayınlanır.</p></div>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">KVKK Aydınlatma Metni</label>
            <textarea name="kvkk_text" rows="3" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ $siteSettings['kvkk_text'] ?? '' }}</textarea>
        </div>
    </div>

    <div class="text-right">
        <button type="submit" class="px-8 py-3 bg-[#C49A22] hover:bg-[#A68118] text-white font-semibold text-sm rounded-sm">Tüm Ayarları Kaydet</button>
    </div>
</form>
@endsection
