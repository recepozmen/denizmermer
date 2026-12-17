@extends('layouts.app')

@section('title', 'Mermer, Granit ve Mutfak Tezgâhı Rehberi | Dörtyol Mermer')
@section('meta_description', 'Mermer ve granit seçimi, mutfak tezgahı bakımı, mezar yapımı teknikleri hakkında uzman rehber yazıları.')

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> / <span class="text-[#222222] font-semibold">Blog</span>
        </nav>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-[#222222]">Bilgi Bankası & Blog</h1>
        <p class="text-[#666666] mt-3 max-w-2xl">Doğal taş seçimi, uygulama yöntemleri ve bakım önerileri hakkında ustalarımızdan pratik bilgiler.</p>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('blog.index') }}" class="px-4 py-2 text-xs font-semibold rounded-sm border {{ !request('kategori') ? 'bg-[#C49A22] text-white border-[#C49A22]' : 'bg-[#F5F4F0] text-[#222222] border-[#E5E3DC]' }}">Tümü</a>
            @foreach($categories as $cat)
                <a href="{{ route('blog.index', ['kategori' => $cat->slug]) }}" class="px-4 py-2 text-xs font-semibold rounded-sm border {{ request('kategori') === $cat->slug ? 'bg-[#C49A22] text-white border-[#C49A22]' : 'bg-[#F5F4F0] text-[#222222] border-[#E5E3DC]' }}">{{ $cat->name }}</a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($posts as $post)
            <article class="border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm overflow-hidden bg-white flex flex-col transition-smooth">
                <a href="{{ route('blog.show', $post->slug) }}" class="block aspect-[16/10] bg-[#F5F4F0] overflow-hidden">
                    <img src="{{ \App\Support\SiteImage::url($post->image ?: asset('images/demo/hero-marble.png')) }}" alt="{{ $post->title }}" class="w-full h-full object-cover hover:scale-105 transition-smooth" loading="lazy" decoding="async">
                </a>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 text-xs text-[#C49A22] font-semibold mb-2">
                            <span>{{ $post->category?->name ?? 'Rehber' }}</span>
                            <span>•</span>
                            <span>{{ $post->published_at?->format('d.m.Y') }}</span>
                        </div>
                        <a href="{{ route('blog.show', $post->slug) }}" class="block text-lg font-bold text-[#222222] hover:text-[#C49A22] leading-snug">{{ $post->title }}</a>
                        <p class="text-sm text-[#666666] mt-2 line-clamp-3">{{ $post->excerpt }}</p>
                    </div>
                    <a href="{{ route('blog.show', $post->slug) }}" class="mt-4 inline-block text-xs font-semibold text-[#C49A22] hover:underline">Devamını Oku &rarr;</a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-10">{{ $posts->links() }}</div>
    </div>
</section>
@endsection
