@extends('layouts.admin')

@section('title', 'Teklif Yönetimi')
@section('page_title', 'Fiyat Teklifleri Yönetimi')

@section('content')
<div class="space-y-4">
<form method="GET" class="flex flex-wrap gap-2"><input type="hidden" name="status" value="{{ request('status') }}"><input name="q" value="{{ request('q') }}" placeholder="Teklif no, müşteri adı veya telefon" aria-label="Teklif ara" class="flex-1 min-w-48 px-3 py-2 border border-[#E5E3DC] bg-white rounded-sm text-sm"><button class="px-4 py-2 bg-[#222222] text-white rounded-sm text-sm">Ara</button>@if(request('q'))<a class="px-3 py-2 text-sm underline" href="{{ route('admin.quotes.index', ['status'=>request('status')]) }}">Temizle</a>@endif</form>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.quotes.index', ['q'=>request('q')]) }}" class="px-3 py-1.5 text-xs rounded-sm border {{ !request('status') ? 'bg-[#222222] text-white' : 'bg-white border-[#E5E3DC]' }}">Tümü</a>
            <a href="{{ route('admin.quotes.index', ['status' => 'draft', 'q'=>request('q')]) }}" class="px-3 py-1.5 text-xs rounded-sm border {{ request('status')==='draft' ? 'bg-[#222222] text-white' : 'bg-white border-[#E5E3DC]' }}">Taslak</a>
            <a href="{{ route('admin.quotes.index', ['status' => 'sent', 'q'=>request('q')]) }}" class="px-3 py-1.5 text-xs rounded-sm border {{ request('status')==='sent' ? 'bg-[#222222] text-white' : 'bg-white border-[#E5E3DC]' }}">Gönderildi</a>
            @foreach(['approved'=>'Onaylandı','rejected'=>'Reddedildi'] as $statusKey=>$statusLabel)<a href="{{ route('admin.quotes.index', ['status'=>$statusKey,'q'=>request('q')]) }}" class="px-3 py-1.5 text-xs rounded-sm border {{ request('status')===$statusKey ? 'bg-[#222222] text-white' : 'bg-white border-[#E5E3DC]' }}">{{ $statusLabel }}</a>@endforeach
            <a href="{{ route('admin.quotes.index', ['status' => 'converted', 'q'=>request('q')]) }}" class="px-3 py-1.5 text-xs rounded-sm border {{ request('status')==='converted' ? 'bg-[#222222] text-white' : 'bg-white border-[#E5E3DC]' }}">Siparişe Dönüştü</a>
        </div>
        <a href="{{ route('admin.quotes.create') }}" class="px-4 py-2 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm">+ Yeni Teklif Hazırla</a>
    </div>

    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F5F4F0] text-xs uppercase text-[#666666]">
                <tr><th class="text-left p-3">Teklif No</th><th class="text-left p-3">Müşteri</th><th class="text-left p-3">Geçerlilik</th><th class="text-left p-3">Durum</th><th class="text-right p-3">Toplam</th><th class="text-right p-3">İşlemler</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @forelse($quotes as $q)
                <tr>
                    <td class="p-3 font-bold"><a href="{{ route('admin.quotes.show', $q) }}" class="text-[#C49A22] hover:underline">{{ $q->quote_number }}</a></td>
                    <td class="p-3 text-xs font-semibold">{{ $q->customer?->full_name }}</td>
                    <td class="p-3 text-xs">{{ $q->validity_date?->format('d.m.Y') ?? '-' }}</td>
                    <td class="p-3 text-xs"><span class="px-2 py-0.5 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm font-semibold">{{ $q->status_label }}</span></td>
                    <td class="p-3 text-right font-bold">{{ number_format($q->total, 2, ',', '.') }} ₺</td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.quotes.show', $q) }}" class="text-xs font-semibold text-[#C49A22] hover:underline">Detay</a>
                        <a href="{{ route('admin.quotes.pdf', $q) }}" class="text-xs text-[#222222] hover:underline">PDF</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-6 text-center text-sm text-[#666666]">Henüz teklif oluşturulmadı.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $quotes->links() }}
</div>
@endsection
