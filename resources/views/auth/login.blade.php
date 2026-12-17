<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Yönetici Girişi — {{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}</title>
    @if($brandFavicon)<link rel="icon" href="{{ $brandFavicon }}">@endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F4F0] text-[#222222] min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-[#E5E3DC] rounded-sm p-8 shadow-sm">
        <div class="text-center mb-8">
            @if($brandLogo)
                <img src="{{ $brandLogo }}" alt="{{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}" class="h-16 max-w-[220px] w-auto object-contain mx-auto mb-4">
            @else
                <div class="w-14 h-14 mx-auto bg-[#222222] border-2 border-[#C49A22] flex items-center justify-center rounded-sm text-[#C49A22] font-bold text-xl mb-4">DM</div>
            @endif
            <h1 class="text-2xl font-bold text-[#222222]">{{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}</h1>
            <p class="text-xs uppercase tracking-[0.2em] text-[#C49A22] font-semibold mt-1">İşletme Yönetim Paneli</p>
        </div>

        @if(session('error'))
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-sm">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-sm">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#222222] mb-1.5">E-posta Adresi</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-3.5 py-2.5 border border-[#E5E3DC] focus:border-[#C49A22] focus:outline-none rounded-sm text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#222222] mb-1.5">Şifre</label>
                <input type="password" name="password" required
                       class="w-full px-3.5 py-2.5 border border-[#E5E3DC] focus:border-[#C49A22] focus:outline-none rounded-sm text-sm">
            </div>
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-[#666666]">
                    <input type="checkbox" name="remember" class="accent-[#C49A22]">
                    <span>Oturumu açık tut</span>
                </label>
                <a href="{{ route('home') }}" class="text-[#C49A22] hover:underline">Web Sitesine Dön</a>
            </div>
            <button type="submit" class="w-full py-3 bg-[#C49A22] hover:bg-[#A68118] text-white font-semibold text-sm rounded-sm transition-smooth">
                Güvenli Giriş Yap
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-[#E5E3DC] text-center text-[11px] text-[#666666]">
            Designed & Developed by BYNIES
        </div>
    </div>
</body>
</html>
