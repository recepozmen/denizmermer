@extends('layouts.app')

@section('title', $post->meta_title ?: ($post->title . ' — Dörtyol Mermer'))
@section('meta_description', $post->meta_description ?: ($post->excerpt ?? ''))
@section('og_type', 'article')
@section('og_image', $post->image ?: '/images/demo/hero-marble.png')

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> /
            <a href="{{ route('blog.index') }}" class="hover:text-[#C49A22]">Blog</a> /
            <span class="text-[#222222] font-semibold">{{ $post->category?->name ?? 'Yazı' }}</span>
        </nav>
        <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#222222] leading-tight">{{ $post->title }}</h1>
        <p class="text-xs text-[#666666] mt-3">
            Yayınlanma: {{ $post->published_at?->format('d.m.Y') }} • {{ $post->author?->name ?? 'Dörtyol Mermer' }}
        </p>
    </div>
</section>

<article class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        @if($post->image)
        <div class="aspect-[16/9] bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm overflow-hidden">
            <img src="{{ \App\Support\SiteImage::url($post->image) }}" alt="{{ $post->title }}" fetchpriority="high" class="w-full h-full object-cover">
        </div>
        @endif

        <div class="prose max-w-none text-[#222222]/90 leading-relaxed whitespace-pre-line text-base">
            {{ $post->content }}
        </div>

        <div class="p-6 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-[#222222]">Projeniz İçin Uzman Görüşü Alın</h3>
                <p class="text-xs text-[#666666] mt-1">Doğru taş seçimi ve ücretsiz ölçü için hemen bizimle iletişime geçin.</p>
            </div>
            <a href="{{ route('quote.index') }}" class="px-6 py-3 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm shrink-0">Teklif Al</a>
        </div>
    </div>
</article>
@endsection
