@extends('layouts.app')

@section('title', 'Dörtyol Mermer Fiyat Teklifi ve Ücretsiz Keşif | Hatay')
@section('meta_description', 'Dörtyol’da mutfak tezgâhı, granit, mezar yapımı, mermer basamak ve özel kesim projeleriniz için ölçü, ücretsiz keşif ve fiyat teklifi talep edin.')

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> / <span class="text-[#222222] font-semibold">Teklif Al</span>
        </nav>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-[#222222]">Ücretsiz Keşif & Teklif Al</h1>
        <p class="text-[#666666] mt-3 max-w-2xl">Projenizle ilgili temel bilgileri paylaşın, ustalarımız yerinde keşif ve ölçü randevusu için sizinle iletişime geçsin.</p>
    </div>
</section>

<section class="py-14 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 p-5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-sm">
                <p class="font-bold">Talebiniz Başarıyla Alındı</p>
                <p class="text-sm mt-1">{{ session('success') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('quote.store') }}" method="POST" class="bg-[#F5F4F0] border border-[#E5E3DC] p-6 sm:p-10 rounded-sm space-y-6">
            @csrf
            @if($designInquiry)
                <input type="hidden" name="design_code" value="{{ $designInquiry->code }}">
                <div class="p-4 bg-white border border-[#C49A22] rounded-sm text-sm">
                    <p class="font-semibold">Tasarımınız teklif talebine eklendi.</p>
                    <p class="text-[#666666] mt-1">{{ $designInquiry->product_name }} · Tasarım kodu: <strong>{{ $designInquiry->code }}</strong></p>
                </div>
            @endif
            <!-- Honeypot spam protection -->
            <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-2">Ad Soyad *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-3 bg-white border border-[#E5E3DC] focus:border-[#C49A22] focus:outline-none rounded-sm text-sm" placeholder="Örn: Ahmet Yılmaz">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-2">Telefon Numarası *</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required
                           class="w-full px-4 py-3 bg-white border border-[#E5E3DC] focus:border-[#C49A22] focus:outline-none rounded-sm text-sm" placeholder="05XX XXX XX XX">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-2">E-posta (Opsiyonel)</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full px-4 py-3 bg-white border border-[#E5E3DC] focus:border-[#C49A22] focus:outline-none rounded-sm text-sm" placeholder="ornek@mail.com">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-2">İlçe / Konum</label>
                    <input type="text" name="city" value="{{ old('city', 'Dörtyol / Hatay') }}"
                           class="w-full px-4 py-3 bg-white border border-[#E5E3DC] focus:border-[#C49A22] focus:outline-none rounded-sm text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-2">Talep Edilen Hizmet veya Ürün</label>
                <select name="service" class="w-full px-4 py-3 bg-white border border-[#E5E3DC] focus:border-[#C49A22] focus:outline-none rounded-sm text-sm">
                    <option value="">Seçiniz...</option>
                    @foreach($services as $srv)
                        <option value="{{ $srv->name }}" @selected(old('service', $selectedService) === $srv->name)>{{ $srv->name }}</option>
                    @endforeach
                    @foreach($products as $prod)
                        <option value="Ürün: {{ $prod->name }}" @selected(old('service', $selectedProduct ? 'Ürün: '.$selectedProduct : '') === 'Ürün: '.$prod->name || $selectedProduct === $prod->name)>Ürün: {{ $prod->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#222222] mb-2">Ölçü, Taş Tercihi ve Proje Detayları</label>
                <textarea name="message" rows="5" class="w-full px-4 py-3 bg-white border border-[#E5E3DC] focus:border-[#C49A22] focus:outline-none rounded-sm text-sm"
                          placeholder="Varsa tahmini metre/adet bilgisi, tercih ettiğiniz taş türü veya keşif için uygun olduğunuz zamanı yazabilirsiniz.">{{ old('message', $selectedProduct ? 'İlgilendiğim taş: ' . $selectedProduct : '') }}</textarea>
            </div>

            <div class="flex items-start gap-3">
                <input type="checkbox" name="kvkk_accepted" id="kvkk_quote" value="1" required class="mt-1 accent-[#C49A22]">
                <label for="kvkk_quote" class="text-xs text-[#666666] leading-relaxed">
                    <button type="button" @click="kvkkModal = true" class="text-[#C49A22] font-semibold underline">KVKK Aydınlatma Metni</button>'ni okudum, teklif ve keşif amacıyla iletişim bilgilerimin işlenmesini onaylıyorum.
                </label>
            </div>

            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-[#C49A22] hover:bg-[#A68118] text-white font-semibold text-sm rounded-sm transition-smooth">
                Teklif Talebini Gönder
            </button>
        </form>
    </div>
</section>
@endsection
