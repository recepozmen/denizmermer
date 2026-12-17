@extends('layouts.admin')

@section('title', 'Hesabım ve 2FA Güvenlik')
@section('page_title', 'Hesabım ve İki Aşamalı Doğrulama (2FA)')

@section('content')
<div class="max-w-2xl bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-6">
    <div>
        <h2 class="text-base font-bold">{{ $user->name }}</h2>
        <p class="text-xs text-[#666666]">{{ $user->email }} • Rol: <strong class="text-[#C49A22]">{{ $user->getRoleLabel() }}</strong></p>
        <p class="text-xs text-[#666666] mt-1">Son Giriş: {{ $user->last_login_at?->format('d.m.Y H:i') ?? 'İlk giriş' }}</p>
    </div>

    <div class="pt-4 border-t border-[#E5E3DC] space-y-4">
        <h3 class="text-sm font-bold uppercase tracking-wider">İki Aşamalı Doğrulama (TOTP Authenticator)</h3>

        @if($user->two_factor_confirmed_at)
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-sm">
                İki aşamalı doğrulama hesabınızda <strong>AKTİF</strong> durumdadır.
            </div>
            <form action="{{ route('admin.security.2fa.disable') }}" method="POST" onsubmit="return confirm('2FA korumasını kapatmak istediğinize emin misiniz?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 text-white text-xs font-semibold rounded-sm">2FA Korumasını Devre Dışı Bırak</button>
            </form>
        @elseif($user->two_factor_secret)
            <div class="p-4 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm space-y-3 text-xs">
                <p>Google Authenticator veya Authy uygulamanızda <strong>"Kurulum Anahtarı Gir"</strong> seçeneğini kullanarak aşağıdaki gizli anahtarı ekleyin:</p>
                <p class="font-mono text-sm font-bold bg-white p-2.5 border border-[#E5E3DC] rounded-sm tracking-widest">{{ $user->two_factor_secret }}</p>
                <form action="{{ route('admin.security.2fa.confirm') }}" method="POST" class="flex gap-2 pt-2">
                    @csrf
                    <input type="text" name="code" maxlength="6" placeholder="6 haneli kod" required class="px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-sm">
                    <button type="submit" class="px-5 py-2 bg-[#C49A22] text-white font-semibold rounded-sm">Kodu Onayla ve Aktifleştir</button>
                </form>
            </div>
        @else
            <p class="text-xs text-[#666666]">Hesabınızı yetkisiz erişimlere karşı korumak için Authenticator tabanlı 2FA'yı etkinleştirebilirsiniz.</p>
            <form action="{{ route('admin.security.2fa.enable') }}" method="POST">
                @csrf
                <button type="submit" class="px-5 py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">2FA Kurulumunu Başlat</button>
            </form>
        @endif
    </div>
</div>
@endsection
