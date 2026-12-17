@extends('layouts.admin')

@section('title', 'Blog Yönetimi')
@section('page_title', 'Blog & Bilgi Bankası Yönetimi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form action="{{ route('admin.blog.categories.store') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="name" placeholder="Yeni blog kategorisi" required class="px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-xs">
            <button type="submit" class="px-3 py-2 bg-[#222222] text-white text-xs font-semibold rounded-sm">Kategori Ekle</button>
        </form>
        <a href="{{ route('admin.blog.create') }}" class="px-4 py-2 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm">+ Yeni Blog Yazısı</a>
    </div>

    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F5F4F0] text-xs uppercase text-[#666666]">
                <tr><th class="text-left p-3">Başlık</th><th class="text-left p-3">Kategori</th><th class="text-left p-3">Durum</th><th class="text-left p-3">Okunma</th><th class="text-right p-3">İşlemler</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @foreach($posts as $post)
                <tr>
                    <td class="p-3 font-bold">{{ $post->title }}</td>
                    <td class="p-3 text-xs">{{ $post->category?->name ?? '-' }}</td>
                    <td class="p-3 text-xs">
                        <span class="px-2 py-0.5 rounded-sm {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">{{ $post->status === 'published' ? 'Yayında' : ($post->status === 'draft' ? 'Taslak' : 'Arşiv') }}</span>
                    </td>
                    <td class="p-3 text-xs">{{ $post->view_count }}</td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.blog.edit', $post) }}" class="text-xs font-semibold text-[#C49A22] hover:underline">Düzenle</a>
                        <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Yazıyı silmek istediğinize emin misiniz?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Sil</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $posts->links() }}
</div>
@endsection
