@extends('layouts.admin')

@section('title', $customer->full_name)
@section('page_title', 'Müşteri Kartı: ' . $customer->full_name)

@section('content')
<div class="space-y-6">
    <!-- Top Summary Card -->
    <div class="bg-white border border-[#E5E3DC] p-6 rounded-sm flex flex-wrap items-start justify-between gap-4">
        <div class="space-y-1">
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-bold text-[#222222]">{{ $customer->full_name }}</h2>
                <span class="px-2.5 py-0.5 text-xs font-semibold bg-[#F5F4F0] border border-[#E5E3DC] text-[#C49A22] rounded-sm">{{ $customer->status_label }}</span>
            </div>
            <p class="text-sm text-[#666666]">{{ $customer->phone }} {{ $customer->email ? '• '.$customer->email : '' }}</p>
            <p class="text-xs text-[#666666]">{{ $customer->address }} ({{ $customer->district }} / {{ $customer->city }})</p>
            <p class="text-xs font-semibold text-[#222222] pt-1">Talep: {{ $customer->service_interest ?? '-' }} | Kaynak: {{ $customer->source ?? '-' }}</p>
        </div>
        <div class="flex flex-wrap gap-2">@include('admin.partials.customer-contact', ['contactPhone' => $customer->phone])
            <a href="{{ route('admin.quotes.create', ['customer_id' => $customer->id]) }}" class="px-4 py-2 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">+ Teklif Oluştur</a>
            <a href="{{ route('admin.crm.edit', $customer) }}" class="px-4 py-2 bg-[#222222] text-white text-xs font-semibold rounded-sm">Düzenle</a>
            <form action="{{ route('admin.crm.destroy', $customer) }}" method="POST" onsubmit="return confirm('Müşteri kartını silmek istediğinize emin misiniz?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 border border-red-200 text-red-600 text-xs font-semibold rounded-sm">Sil</button>
            </form>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-xs text-[#666666]">Toplam Onaylı Satış</p>
            <p class="text-xl font-bold text-[#222222] mt-1">{{ number_format($customer->total_sales, 2, ',', '.') }} ₺</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-xs text-[#666666]">Toplam Tahsilat</p>
            <p class="text-xl font-bold text-emerald-700 mt-1">{{ number_format($customer->total_paid, 2, ',', '.') }} ₺</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-xs text-[#666666]">Kalan Bakiye / Borç</p>
            <p class="text-xl font-bold text-amber-700 mt-1">{{ number_format($customer->balance, 2, ',', '.') }} ₺</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Notes & Measurements & Files -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-3">
                <h3 class="text-sm font-bold uppercase tracking-wider">Ölçü, Keşif ve Özel Notlar</h3>
                <p class="text-sm text-[#222222] bg-[#F5F4F0] p-3 rounded-sm">{{ $customer->measurement_notes ?: 'Henüz ölçü bilgisi girilmedi.' }}</p>
                @if($customer->notes)
                    <p class="text-xs text-[#666666]">{{ $customer->notes }}</p>
                @endif
            </div>

            <!-- Add Note -->
            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider">Görüşme Geçmişi</h3>
                <form action="{{ route('admin.crm.note.store', $customer) }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="flex gap-2">
                        <select name="type" class="px-3 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                            <option value="note">Genel Not</option>
                            <option value="call">Telefon Görüşmesi</option>
                            <option value="visit">Yerinde Keşif</option>
                            <option value="whatsapp">WhatsApp</option>
                        </select>
                        <input type="text" name="content" required placeholder="Görüşme notu ekleyin..." class="flex-1 px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                        <button type="submit" class="px-4 py-2 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Ekle</button>
                    </div>
                </form>
                <div class="space-y-2.5 max-h-72 overflow-y-auto">
                    @foreach($customer->notes_history as $note)
                        <div class="p-3 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm text-xs">
                            <div class="flex justify-between text-[#666666] mb-1">
                                <span class="font-bold text-[#C49A22]">{{ $note->type_label }}</span>
                                <span>{{ $note->created_at->format('d.m.Y H:i') }} • {{ $note->user?->name ?? 'Sistem' }}</span>
                            </div>
                            <p class="text-[#222222]">{{ $note->content }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Files -->
            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider">Fotoğraf ve Belge Ekleri</h3>
                <form action="{{ route('admin.crm.file.store', $customer) }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap gap-2">
                    @csrf
                    <input type="file" name="file" required class="text-xs border border-[#E5E3DC] p-1.5 rounded-sm">
                    <input type="text" name="description" placeholder="Açıklama (Ölçü krokisi vb.)" class="flex-1 px-3 py-1.5 border border-[#E5E3DC] rounded-sm text-xs">
                    <button type="submit" class="px-3 py-1.5 bg-[#222222] text-white text-xs font-semibold rounded-sm">Yükle</button>
                </form>
                <div class="space-y-2">
                    @foreach($customer->files as $file)
                        <div class="flex items-center justify-between p-2.5 bg-[#F5F4F0] rounded-sm text-xs">
                            <a href="{{ asset('storage/' . $file->path) }}" target="_blank" class="font-semibold text-[#C49A22] hover:underline">{{ $file->name }} {{ $file->description ? '('.$file->description.')' : '' }}</a>
                            <form action="{{ route('admin.crm.file.destroy', $file) }}" method="POST" onsubmit="return confirm('Dosyayı silmek istiyor musunuz?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600">Sil</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right: Quotes & Orders -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
                <h3 class="text-sm font-bold uppercase tracking-wider mb-3">Verilen Teklifler</h3>
                <div class="space-y-2">
                    @forelse($customer->quotes as $q)
                        <a href="{{ route('admin.quotes.show', $q) }}" class="flex items-center justify-between p-3 bg-[#F5F4F0] hover:border-[#C49A22] border border-[#E5E3DC] rounded-sm text-xs">
                            <div>
                                <span class="font-bold text-[#222222]">{{ $q->quote_number }}</span>
                                <span class="text-[#666666] ml-2">{{ $q->created_at->format('d.m.Y') }}</span>
                            </div>
                            <span class="font-bold text-[#C49A22]">{{ number_format($q->total, 2, ',', '.') }} ₺ ({{ $q->status_label }})</span>
                        </a>
                    @empty
                        <p class="text-xs text-[#666666]">Henüz teklif hazırlanmadı.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
                <h3 class="text-sm font-bold uppercase tracking-wider mb-3">Sipariş Geçmişi</h3>
                <div class="space-y-2">
                    @forelse($customer->orders as $ord)
                        <a href="{{ route('admin.orders.show', $ord) }}" class="flex items-center justify-between p-3 bg-[#F5F4F0] hover:border-[#C49A22] border border-[#E5E3DC] rounded-sm text-xs">
                            <div>
                                <span class="font-bold text-[#222222]">{{ $ord->order_number }}</span>
                                <span class="text-[#666666] ml-2">{{ $ord->status_label }}</span>
                            </div>
                            <span class="font-bold">{{ number_format($ord->total_amount, 2, ',', '.') }} ₺</span>
                        </a>
                    @empty
                        <p class="text-xs text-[#666666]">Henüz sipariş bulunmuyor.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
