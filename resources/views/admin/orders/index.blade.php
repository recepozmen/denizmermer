@extends('layouts.admin')

@section('title', 'Siparişler ve İş Emirleri')
@section('page_title', 'Sipariş ve Üretim Yönetimi')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 text-xs rounded-sm border {{ !request('status') && !request('overdue') ? 'bg-[#222222] text-white' : 'bg-white border-[#E5E3DC]' }}">Tümü</a>
        <a href="{{ route('admin.orders.index', ['overdue'=>1]) }}" class="px-3 py-1.5 text-xs rounded-sm border font-bold {{ request('overdue') ? 'bg-red-600 text-white' : 'bg-red-50 text-red-700 border-red-200' }}">Gecikenler</a>
        @foreach($statuses as $k => $lbl)
            <a href="{{ route('admin.orders.index', ['status' => $k]) }}" class="px-3 py-1.5 text-xs rounded-sm border {{ request('status')===$k ? 'bg-[#222222] text-white' : 'bg-white border-[#E5E3DC]' }}">{{ $lbl }}</a>
        @endforeach
    </div>

    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F5F4F0] text-xs uppercase text-[#666666]">
                <tr><th class="text-left p-3">Sipariş No</th><th class="text-left p-3">Müşteri</th><th class="text-left p-3">Durum</th><th class="text-left p-3">Teslim Tarihi</th><th class="text-right p-3">Toplam / Kalan</th><th class="text-right p-3">İşlem</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @forelse($orders as $ord)
                <tr>
                    <td class="p-3 font-bold"><a href="{{ route('admin.orders.show', $ord) }}" class="text-[#C49A22] hover:underline">{{ $ord->order_number }}</a></td>
                    <td class="p-3 text-xs font-semibold">{{ $ord->customer?->full_name }}</td>
                    <td class="p-3 text-xs"><span class="px-2 py-0.5 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm font-semibold">{{ $ord->status_label }}</span></td>
                    <td class="p-3 text-xs">{{ $ord->delivery_date?->format('d.m.Y') ?? '-' }} @if($ord->isOverdue())<span class="block font-bold text-red-700">Gecikti</span>@endif</td>
                    <td class="p-3 text-xs text-right">
                        <strong>{{ number_format($ord->total_amount, 0, ',', '.') }} ₺</strong><br>
                        <span class="text-{{ $ord->remaining_amount > 0 ? 'amber-700' : 'emerald-700' }}">Kalan: {{ number_format($ord->remaining_amount, 0, ',', '.') }} ₺</span>
                    </td>
                    <td class="p-3 text-right">
                        <a href="{{ route('admin.orders.show', $ord) }}" class="text-xs font-semibold text-[#C49A22] hover:underline">İş Emirleri & Detay</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-6 text-center text-sm text-[#666666]">Sipariş bulunamadı.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
