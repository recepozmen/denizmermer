@extends('layouts.app')

@section('title', $project->meta_title ?: ($project->name . ' — Dörtyol Mermer'))
@section('meta_description', $project->meta_description ?: ($project->description ?? ''))
@section('og_image', $project->main_image ?: '/images/demo/hero-marble.png')

@section('content')
@if(str_ends_with($project->slug, '-demo'))<div class="bg-amber-50 text-amber-900 px-4 py-3 text-center text-sm">Temsili proje örneği — tamamlanmış bir müşteri işi değildir.</div>@endif
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> /
            <a href="{{ route('projects.index') }}" class="hover:text-[#C49A22]">Projelerimiz</a> /
            <span class="text-[#222222] font-semibold">{{ $project->name }}</span>
        </nav>
        <h1 class="font-display text-3xl sm:text-5xl font-bold text-[#222222]">{{ $project->name }}</h1>
        <div class="flex flex-wrap gap-4 mt-3 text-xs font-semibold text-[#C49A22]">
            @if($project->service)<span>{{ $project->service->name }}</span>@endif
            @if($project->location)<span>• {{ $project->location }}</span>@endif
            @if($project->year)<span>• {{ $project->year }}</span>@endif
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="aspect-[16/10] bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm overflow-hidden">
            <img src="{{ \App\Support\SiteImage::url($project->main_image) }}" alt="{{ $project->name }}" fetchpriority="high" class="w-full h-full object-cover">
        </div>

        @if($project->images && (count($project->images) > 1 || $project->images[0] !== $project->main_image))
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            @foreach($project->images as $img)
            <div class="aspect-[4/3] border border-[#E5E3DC] rounded-sm overflow-hidden">
                    <img src="{{ \App\Support\SiteImage::url($img) }}" alt="{{ $project->name }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
            </div>
            @endforeach
        </div>
        @endif

        <div class="bg-[#F5F4F0] border border-[#E5E3DC] p-6 rounded-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <p class="text-[#222222] leading-relaxed">{{ $project->description }}</p>
            <a href="{{ route('quote.index', ['hizmet' => $project->service?->name]) }}" class="shrink-0 px-6 py-3 bg-[#C49A22] hover:bg-[#A68118] text-white text-sm font-semibold rounded-sm">
                Benzer Proje İçin Teklif Al
            </a>
        </div>
    </div>
</section>
@endsection
