@extends('layouts.admin')
@section('title', 'Tasarım Teklifi · ' . $inquiry->code)
@section('page_title', 'Tasarım Teklifi · ' . $inquiry->code)
@section('content')
<div class="space-y-5">
    <a href="{{ route('admin.design-inquiries.index') }}" class="text-sm font-semibold text-[#987510]">← Akıllı tasarım teklifleri</a>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-4">
            <h2 class="font-bold text-lg">{{ $inquiry->product_name }}</h2>
            @if($inquiry->hasImage())
                <img src="{{ route('admin.design-inquiries.image', $inquiry) }}" alt="Müşterinin yapay zekâ ile oluşturduğu tasarım" class="block w-full max-h-[700px] object-contain bg-[#F5F4F0] rounded-sm">
                <p class="text-xs text-[#666666]">Görsel {{ $inquiry->expires_at->format('d.m.Y H:i') }} tarihine kadar yetkililere açıktır.</p>
            @else
                <div class="p-10 bg-[#F5F4F0] text-center text-sm text-[#666666]">Görsel mevcut değil veya saklama süresi doldu.</div>
            @endif
        </div>
        <div class="space-y-5">
            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-3 text-sm">
                <h2 class="font-bold">Talep bilgileri</h2>
                <p>Tasarım kodu: <strong class="font-mono">{{ $inquiry->code }}</strong></p>
                <p>Taş kodu: {{ $inquiry->product_code ?? '—' }}</p>
                <p>Paylaşım onayı: {{ $inquiry->consented_at->format('d.m.Y H:i') }}</p>
                <p>WhatsApp: {{ $inquiry->whatsapp_prepared_at ? 'Mesaj hazırlandı' : 'Hazırlanmadı' }}</p>
                <p>Teklif formu: {{ $inquiry->form_submitted_at ? 'Gönderildi' : 'Gönderilmedi' }}</p>
                <p>Görüşme: {{ $inquiry->contacted_at ? $inquiry->contacted_at->format('d.m.Y H:i') : 'Henüz işaretlenmedi' }}</p>
                <p>CRM müşterisi: <strong>{{ $inquiry->customer?->full_name ?? 'Eşleştirilmedi' }}</strong></p>
            </div>
            <form action="{{ route('admin.design-inquiries.update', $inquiry) }}" method="POST" class="bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-3 text-sm">
                @csrf @method('PUT')
                <h2 class="font-bold">Müşteri takibi</h2>
                @if(session('success'))<p class="text-emerald-700">{{ session('success') }}</p>@endif
                @foreach($errors->all() as $error)<p class="text-red-700">{{ $error }}</p>@endforeach
                <label for="customer_phone" class="block text-xs font-semibold">Mevcut CRM müşterisinin telefonu</label>
                <input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone', $inquiry->customer?->phone) }}" placeholder="Müşteri kartındaki telefon" class="w-full border border-[#E5E3DC] p-2 rounded-sm">
                <label class="flex items-center gap-2"><input type="checkbox" name="contacted" value="1" @checked($inquiry->contacted_at)> Müşteriyle görüşüldü</label>
                <button class="w-full bg-[#C49A22] text-white p-2.5 rounded-sm font-semibold">Kaydet</button>
            </form>
        </div>
    </div>
</div>
@endsection
