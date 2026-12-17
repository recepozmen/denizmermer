@extends('layouts.app')

@section('title', 'Dörtyol Mermer Atölyesi ve Hakkımızda | Hatay')
@section('meta_description', "1995'ten bugüne Dörtyol Mermer'in hikayesi, ustalık belgeleri, atölye üretim gücü ve kurumsal değerleri.")

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> / <span class="text-[#222222] font-semibold">Kurumsal</span>
        </nav>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-[#222222]">Kurumsal</h1>
        <p class="text-sm text-[#C49A22] font-semibold uppercase tracking-widest mt-2">{{ $siteSettings['tagline'] ?? "1995'ten Bugüne Gelen Ustalık." }}</p>
    </div>
</section>

@php $story = $sections['story'] ?? null; $values = $sections['values'] ?? null; @endphp

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 space-y-5">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22]">{{ $story?->subtitle ?? 'HİKAYEMİZ' }}</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#222222]">{{ $story?->title ?? "1995'ten Bugüne Mermer Zanaatı" }}</h2>
            <div class="gold-rule"></div>
            <div class="text-[#666666] leading-relaxed whitespace-pre-line">{{ $story?->content }}</div>
        </div>
        <div class="lg:col-span-6">
            <div class="aspect-[4/3] rounded-sm overflow-hidden border border-[#E5E3DC] bg-[#F5F4F0]">
                        <img src="{{ \App\Support\SiteImage::url($story?->image ?: asset('images/demo/about-workshop.png')) }}" alt="Mermer atölyesi ve taş işleme uygulaması" fetchpriority="high" class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</section>

@if($values)
<section class="py-16 bg-[#F5F4F0] border-y border-[#E5E3DC]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22]">{{ $values->subtitle }}</p>
        <h2 class="font-display text-3xl font-bold text-[#222222]">{{ $values->title }}</h2>
        <p class="text-[#666666] leading-relaxed">{{ $values->content }}</p>
    </div>
</section>
@endif

@if($certificates->isNotEmpty())
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C49A22]">RESMİ BELGELER</p>
            <h2 class="font-display text-3xl font-bold text-[#222222] mt-1">Ustalık ve Usta Öğreticilik Belgelerimiz</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            @foreach($certificates as $cert)
            <div class="border border-[#E5E3DC] bg-[#F5F4F0] p-6 rounded-sm flex flex-col sm:flex-row gap-5 items-center">
                @if($cert->image)
                    <img src="{{ \App\Support\SiteImage::url($cert->image) }}" alt="{{ $cert->title }}" class="w-40 h-28 object-cover border border-[#E5E3DC] rounded-sm shrink-0">
                @endif
                <div>
                    <p class="text-xs font-bold text-[#C49A22]">{{ $cert->issued_by }}</p>
                    <h3 class="text-base font-bold text-[#222222] mt-1">{{ $cert->title }}</h3>
                    <p class="text-xs text-[#666666] mt-2">{{ $cert->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
