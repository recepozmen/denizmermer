@extends('layouts.admin')

@section('title', 'Müşteri Yönetimi (CRM)')
@section('page_title', 'Müşteriler (CRM)')

@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Ad, telefon veya hizmet..." class="px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm">
            <select name="status" class="px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm">
                <option value="">Tüm Durumlar</option>
                @foreach($statuses as $k => $lbl)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-[#222222] text-white text-xs font-semibold rounded-sm">Filtrele</button>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('admin.crm.kanban') }}" class="px-4 py-2 bg-white border border-[#E5E3DC] hover:border-[#C49A22] text-xs font-semibold rounded-sm">Kanban Görünümü</a>
            <a href="{{ route('admin.crm.create') }}" class="px-4 py-2 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm">+ Yeni Müşteri</a>
        </div>
    </div>

    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F5F4F0] text-xs uppercase text-[#666666]">
                <tr>
                    <th class="text-left p-3">Müşteri</th>
                    <th class="text-left p-3">Telefon / Konum</th>
                    <th class="text-left p-3">Talep Edilen Hizmet</th>
                    <th class="text-left p-3">Durum</th>
                    <th class="text-right p-3">Satış / Kalan</th>
                    <th class="text-right p-3">İşlemler</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @forelse($customers as $cust)
                <tr>
                    <td class="p-3">
                        <a href="{{ route('admin.crm.show', $cust) }}" class="font-bold text-[#222222] hover:text-[#C49A22]">{{ $cust->full_name }}</a>
                        <p class="text-[11px] text-[#666666]">{{ $cust->source ?? 'Manuel' }}</p>
                    </td>
                    <td class="p-3 text-xs">{{ $cust->phone }}<br>@include('admin.partials.customer-contact', ['contactPhone' => $cust->phone])<br><span class="text-[#666666]">{{ $cust->district }} / {{ $cust->city }}</span></td>
                    <td class="p-3 text-xs">{{ $cust->service_interest ?? '-' }}</td>
                    <td class="p-3 text-xs">
                        <span class="px-2 py-0.5 bg-[#F5F4F0] border border-[#E5E3DC] font-semibold rounded-sm">{{ $cust->status_label }}</span>
                    </td>
                    <td class="p-3 text-xs text-right">
                        <span class="font-bold">{{ number_format($cust->total_sales, 0, ',', '.') }} ₺</span><br>
                        <span class="text-{{ $cust->balance > 0 ? 'amber-700' : 'emerald-700' }}">Kalan: {{ number_format($cust->balance, 0, ',', '.') }} ₺</span>
                    </td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.crm.show', $cust) }}" class="text-xs font-semibold text-[#C49A22] hover:underline">Kart</a>
                        <a href="{{ route('admin.quotes.create', ['customer_id' => $cust->id]) }}" class="text-xs text-[#222222] hover:underline">Teklif Hazırla</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-6 text-center text-sm text-[#666666]">Müşteri kaydı bulunamadı.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $customers->links() }}
</div>
@endsection
