@extends('layouts.admin')
@section('title', 'Akıllı Tasarım Teklifleri')
@section('page_title', 'Akıllı Tasarım Teklifleri')
@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.design-inquiries.index') }}" class="bg-white border border-[#E5E3DC] p-5 rounded-sm flex flex-wrap gap-3 items-center">
        <label for="q" class="sr-only">Tasarım kodu veya taş adı</label>
        <input id="q" name="q" value="{{ $search }}" placeholder="DM-… tasarım kodu veya taş adı" class="flex-1 min-w-[220px] border border-[#E5E3DC] px-4 py-2.5 rounded-sm text-sm">
        <button class="bg-[#C49A22] text-white px-5 py-2.5 rounded-sm text-sm font-semibold">Ara</button>
        @if($search !== '')<a href="{{ route('admin.design-inquiries.index') }}" class="text-sm text-[#666666]">Temizle</a>@endif
    </form>
    <p class="text-sm text-[#666666]">WhatsApp mesajındaki tasarım kodunu aratın. Mesajın hazırlanması, müşterinin mesajı gönderdiği anlamına gelmez.</p>
    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-[#F5F4F0] border-b border-[#E5E3DC] text-xs text-[#666666]"><tr><th class="p-4">Tasarım kodu</th><th class="p-4">Seçilen taş</th><th class="p-4">Kayıt / durum</th><th class="p-4">Görsel</th><th class="p-4">Müşteri</th><th class="p-4"></th></tr></thead>
            <tbody>
                @forelse($inquiries as $inquiry)
                <tr class="border-b border-[#E5E3DC] last:border-0">
                    <td class="p-4 font-mono font-bold">{{ $inquiry->code }}</td>
                    <td class="p-4">{{ $inquiry->product_name }}<div class="text-xs text-[#666666]">{{ $inquiry->product_code }}</div></td>
                    <td class="p-4">{{ $inquiry->contacted_at ? 'Görüşüldü' : ($inquiry->form_submitted_at ? 'Form gönderildi' : ($inquiry->whatsapp_prepared_at ? 'WhatsApp hazırlandı' : 'Form hazırlandı')) }}<div class="text-xs text-[#666666]">{{ $inquiry->created_at->format('d.m.Y H:i') }}</div></td>
                    <td class="p-4 {{ $inquiry->hasImage() ? 'text-emerald-700' : 'text-[#666666]' }}">{{ $inquiry->hasImage() ? 'Mevcut' : 'Süresi doldu / yok' }}</td>
                    <td class="p-4">{{ $inquiry->customer?->full_name ?? 'Eşleştirilmedi' }}</td>
                    <td class="p-4"><a class="font-semibold text-[#987510] hover:underline" href="{{ route('admin.design-inquiries.show', $inquiry) }}">İncele →</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-8 text-center text-[#666666]">{{ $search ? 'Aramanıza uygun kayıt bulunamadı.' : 'Henüz akıllı tasarım teklifi oluşturulmadı.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $inquiries->links() }}
</div>
@endsection
