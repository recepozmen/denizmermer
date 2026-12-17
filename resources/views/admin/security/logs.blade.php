@extends('layouts.admin')

@section('title', 'İşlem Kayıtları ve Yedekleme')
@section('page_title', 'Güvenlik İşlem Kayıtları (Audit Log) & Veri Yedekleme')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-[#222222]">Veritabanı Yedekleme</h2>
            <p class="text-xs text-[#666666] mt-0.5">Tüm web sitesi içerikleri, CRM müşterileri, teklifler ve finansal kayıtların anlık yedeğini indirin.</p>
        </div>
        <a href="{{ route('admin.security.backup') }}" class="px-5 py-2.5 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm">Tam Veritabanı Yedeği İndir</a>
    </div>

    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-[#F5F4F0] uppercase text-[#666666]">
                <tr><th class="text-left p-3">Tarih</th><th class="text-left p-3">Kullanıcı</th><th class="text-left p-3">İşlem</th><th class="text-left p-3">Model / ID</th><th class="text-left p-3">IP Adresi</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @foreach($logs as $log)
                <tr>
                    <td class="p-3">{{ $log->created_at->format('d.m.Y H:i:s') }}</td>
                    <td class="p-3 font-semibold">{{ $log->user?->name ?? 'Sistem' }}</td>
                    <td class="p-3 font-mono text-[#C49A22]">{{ $log->action }}</td>
                    <td class="p-3">{{ $log->model_type ? class_basename($log->model_type) . ' #' . $log->model_id : '-' }}</td>
                    <td class="p-3 text-[#666666]">{{ $log->ip }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
</div>
@endsection
