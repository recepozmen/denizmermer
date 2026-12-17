@extends('layouts.app')

@section('title', 'Mermer ve Granit Uygulama Projeleri | Dörtyol Mermer')
@section('meta_description', 'Dörtyol ve Hatay bölgesinde tamamladığımız mutfak tezgahı, granit, mermer basamak ve mezar yapımı uygulamaları.')

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> / <span class="text-[#222222] font-semibold">Projelerimiz</span>
        </nav>
        <h1 class="font-display text-4xl sm:text-5xl font-bold text-[#222222]">Projelerimiz</h1>
        <p class="text-[#666666] mt-3 max-w-2xl">Mermer, granit ve doğal taş saha uygulamalarımızı keşfedin.</p>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('projects.index') }}" class="px-4 py-2 text-xs font-semibold rounded-sm border {{ !request('hizmet') ? 'bg-[#C49A22] text-white border-[#C49A22]' : 'bg-[#F5F4F0] text-[#222222] border-[#E5E3DC]' }}">
                Tümü
            </a>
            @foreach($services->take(8) as $srv)
                <a href="{{ route('projects.index', ['hizmet' => $srv->slug]) }}" class="px-4 py-2 text-xs font-semibold rounded-sm border {{ request('hizmet') === $srv->slug ? 'bg-[#C49A22] text-white border-[#C49A22]' : 'bg-[#F5F4F0] text-[#222222] border-[#E5E3DC]' }}">
                    {{ $srv->name }}
                </a>
            @endforeach
        </div>

        @if($projects->isEmpty())<div class="border border-[#E5E3DC] bg-[#F5F4F0] text-center p-8 rounded-sm"><p class="font-semibold">Bu kategoride henüz yayınlanmış proje bulunmuyor.</p><a href="{{ route('services.index') }}" class="inline-block mt-3 text-sm font-bold text-[#A68118] underline">Hizmetlerimizi inceleyin</a></div>@endif
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($projects as $project)
            <a href="{{ route('projects.show', $project->slug) }}" class="group border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm overflow-hidden bg-white transition-smooth">
                <div class="aspect-[16/10] bg-[#F5F4F0] overflow-hidden">
                    <img src="{{ \App\Support\SiteImage::url($project->main_image) }}" alt="{{ $project->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-smooth" loading="lazy" decoding="async">
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between text-xs text-[#C49A22] font-semibold mb-1.5">
                        <span>{{ $project->service?->name ?? 'Uygulama' }}</span>
                        <span>{{ $project->year }}</span>
                    </div>
                    <h2 class="text-lg font-bold text-[#222222] group-hover:text-[#C49A22]">{{ $project->name }}</h2>
                    <p class="text-xs text-[#666666] mt-1">{{ $project->location }}</p>
                    <p class="text-sm text-[#666666] mt-2 line-clamp-2">{{ $project->description }}</p>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-10">{{ $projects->links() }}</div>
    </div>
</section>
@endsection
