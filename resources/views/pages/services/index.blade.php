@extends('layouts.app')

@section('title', 'Dörtyol Mermer Hizmetleri | Tezgâh, Mezar, Basamak ve Kesim')
@section('meta_description', 'Dörtyol ve Hatay’da mutfak tezgâhı, granit, kuvars, mezar yapımı, mermer basamak, denizlik ve özel kesim hizmetleri. Ölçü ve teklif alın.')

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> / <span class="text-[#222222] font-semibold">Hizmetlerimiz</span>
        </nav>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-[#222222]">Hizmetlerimiz</h1>
        <p class="text-[#666666] mt-3 max-w-2xl">1995'ten bu yana bizzat kendi atölyemizde ürettiğimiz ve monte ettiğimiz tüm mermer ve granit uygulama alanlarımız.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($services as $service)
            <a href="{{ route('services.show', $service->slug) }}" class="group border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm overflow-hidden bg-white flex flex-col transition-smooth">
                <div class="aspect-[16/10] bg-[#F5F4F0] overflow-hidden">
                    <img src="{{ \App\Support\SiteImage::url($service->image ?: asset('images/demo/hero-marble.png')) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-smooth" loading="lazy" decoding="async">
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-[#222222] group-hover:text-[#C49A22] transition-smooth">{{ $service->name }}</h2>
                        <p class="text-sm text-[#666666] mt-2 leading-relaxed">{{ $service->short_description }}</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-[#E5E3DC] flex items-center justify-between text-xs font-semibold text-[#C49A22]">
                        <span>Hizmet Detayları</span>
                        <span>&rarr;</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
