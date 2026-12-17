@extends('layouts.admin')

@section('title', 'CRM Kanban Panosu')
@section('page_title', 'Sürükle-Bırak Müşteri Takip Panosu (Kanban)')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-[#666666]">Müşteri kartlarını sütunlar arasında sürükleyip bırakarak durumunu anında güncelleyebilirsiniz.</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.crm.index') }}" class="px-4 py-2 bg-white border border-[#E5E3DC] text-xs font-semibold rounded-sm">Liste Görünümü</a>
            <a href="{{ route('admin.crm.create') }}" class="px-4 py-2 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">+ Yeni Müşteri</a>
        </div>
    </div>

    <div class="flex gap-4 overflow-x-auto pb-4">
        @foreach($statuses as $statusKey => $statusLabel)
        <div class="w-72 shrink-0 bg-white border border-[#E5E3DC] rounded-sm flex flex-col">
            <div class="p-3 bg-[#F5F4F0] border-b border-[#E5E3DC] flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#222222]">{{ $statusLabel }}</h3>
                <span class="px-2 py-0.5 bg-white border border-[#E5E3DC] text-[11px] font-bold rounded-full">{{ $customersByStatus[$statusKey]->count() }}</span>
            </div>
            <div class="p-2.5 space-y-2.5 min-h-[380px] kanban-column" data-status="{{ $statusKey }}">
                @foreach($customersByStatus[$statusKey] as $cust)
                <div class="p-3 bg-[#F5F4F0]/70 border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm cursor-move" data-id="{{ $cust->id }}">
                    <a href="{{ route('admin.crm.show', $cust) }}" class="font-bold text-sm text-[#222222] hover:text-[#C49A22] block">{{ $cust->full_name }}</a>
                    <p class="text-xs text-[#666666] mt-0.5">{{ $cust->phone }}</p><div class="mt-2">@include('admin.partials.customer-contact', ['contactPhone' => $cust->phone])</div>
                    @if($cust->service_interest)
                        <p class="text-[11px] font-semibold text-[#C49A22] mt-1.5">{{ $cust->service_interest }}</p>
                    @endif
                    <div class="mt-2 pt-2 border-t border-[#E5E3DC] flex items-center justify-between text-[11px] text-[#666666]">
                        <span>{{ $cust->district ?? $cust->city }}</span>
                        <a href="{{ route('admin.crm.show', $cust) }}" class="underline text-[#222222]">Detay</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Sortable) return;
    document.querySelectorAll('.kanban-column').forEach(col => {
        new window.Sortable(col, {
            group: 'crm-kanban',
            animation: 150,
            onEnd: function (evt) {
                const customerId = evt.item.getAttribute('data-id');
                const newStatus = evt.to.getAttribute('data-status');
                fetch('{{ route('admin.crm.update-status') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ customer_id: customerId, status: newStatus })
                });
            }
        });
    });
});
</script>
@endpush
