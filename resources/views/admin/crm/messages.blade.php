@extends('layouts.admin')

@section('title', 'İletişim Mesajları')
@section('page_title', 'İletişim Formundan Gelen Mesajlar')

@section('content')
<div class="space-y-4">
    <div class="flex gap-2">
        <a href="{{ route('admin.crm.requests') }}" class="px-4 py-2 bg-white border border-[#E5E3DC] text-xs font-semibold rounded-sm">Teklif Talepleri</a>
        <a href="{{ route('admin.crm.messages') }}" class="px-4 py-2 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">İletişim Mesajları</a>
    </div>

    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F5F4F0] text-xs uppercase text-[#666666]">
                <tr><th class="text-left p-3">Gönderen</th><th class="text-left p-3">Telefon / E-posta</th><th class="text-left p-3">Konu & Mesaj</th><th class="text-left p-3">Tarih</th><th class="text-right p-3">İşlem</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @forelse($messages as $msg)
                <tr class="{{ !$msg->is_read ? 'bg-amber-50/40' : '' }}">
                    <td class="p-3 font-bold">{{ $msg->name }}</td>
                    <td class="p-3 text-xs">{{ $msg->phone }}<br>{{ $msg->email }}</td>
                    <td class="p-3 text-xs"><strong>{{ $msg->subject }}</strong><br>{{ $msg->message }}</td>
                    <td class="p-3 text-xs">{{ $msg->created_at->format('d.m.Y H:i') }}</td>
                    <td class="p-3 text-right space-x-2">
                        @if($msg->customer_id)
                            <a href="{{ route('admin.crm.show', $msg->customer_id) }}" class="text-xs font-semibold text-[#C49A22] hover:underline">CRM Kartı</a>
                        @endif
                        @if(!$msg->is_read)
                        <form action="{{ route('admin.crm.messages.read', $msg) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs underline">Okundu</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-6 text-center text-sm text-[#666666]">Mesaj yok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $messages->links() }}
</div>
@endsection
