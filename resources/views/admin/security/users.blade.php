@extends('layouts.admin')

@section('title', 'Kullanıcı ve Yetki Yönetimi')
@section('page_title', 'Kullanıcılar ve Rol Yetkilendirme (Süper Admin)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.users.store') }}" method="POST" class="lg:col-span-4 bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-3 h-fit">
        @csrf
        <h2 class="text-sm font-bold uppercase tracking-wider">Yeni Kullanıcı Ekle</h2>
        <div><label class="block text-xs font-bold mb-1">Ad Soyad *</label><input type="text" name="name" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">E-posta *</label><input type="email" name="email" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Telefon</label><input type="text" name="phone" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <div>
            <label class="block text-xs font-bold mb-1">Yetki Rolü *</label>
            <select name="role" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="staff">Personel (CRM, Sipariş, Stok, Takvim)</option>
                <option value="owner">İşletme Sahibi (CMS + Finans + Tüm Operasyon)</option>
                <option value="super_admin">Süper Admin — BYNIES (Tam Yetki)</option>
            </select>
        </div>
        <div><label class="block text-xs font-bold mb-1">Şifre (En az 8 karakter) *</label><input type="password" name="password" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm"></div>
        <button type="submit" class="w-full py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kullanıcı Oluştur</button>
    </form>

    <div class="lg:col-span-8 bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-[#F5F4F0] uppercase text-[#666666]">
                <tr><th class="text-left p-3">Kullanıcı</th><th class="text-left p-3">Rol</th><th class="text-left p-3">2FA / Durum</th><th class="text-right p-3">İşlem</th></tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @foreach($users as $u)
                <tr>
                    <td class="p-3"><strong>{{ $u->name }}</strong><br><span class="text-[#666666]">{{ $u->email }}</span></td>
                    <td class="p-3 font-semibold text-[#C49A22]">{{ $u->getRoleLabel() }}</td>
                    <td class="p-3">
                        <span class="px-2 py-0.5 rounded-sm {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $u->is_active ? 'Aktif' : 'Pasif' }}</span>
                        <span class="ml-1 text-[11px] text-[#666666]">2FA: {{ $u->two_factor_confirmed_at ? 'Açık' : 'Kapalı' }}</span>
                    </td>
                    <td class="p-3 text-right">
                        @if($u->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Kullanıcıyı silmek istiyor musunuz?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Sil</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
