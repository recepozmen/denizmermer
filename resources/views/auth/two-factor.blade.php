<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>İki Aşamalı Doğrulama — {{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}</title>
    @if($brandFavicon)<link rel="icon" href="{{ $brandFavicon }}">@endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F4F0] text-[#222222] min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-[#E5E3DC] rounded-sm p-8 shadow-sm">
        <div class="text-center mb-6">
            @if($brandLogo)<img src="{{ $brandLogo }}" alt="{{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}" class="h-14 max-w-[180px] w-auto object-contain mx-auto mb-4">@endif
            <h1 class="text-xl font-bold text-[#222222]">İki Aşamalı Doğrulama (2FA)</h1>
            <p class="text-sm text-[#666666] mt-1">Authenticator uygulamanızdaki 6 haneli doğrulama kodunu giriniz.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-sm">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.2fa.verify') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <input type="text" name="code" maxlength="6" pattern="\d{6}" inputmode="numeric" autofocus required
                       placeholder="000000"
                       class="w-full text-center tracking-[0.5em] text-xl font-bold px-4 py-3 border border-[#E5E3DC] focus:border-[#C49A22] focus:outline-none rounded-sm">
            </div>
            <button type="submit" class="w-full py-3 bg-[#C49A22] hover:bg-[#A68118] text-white font-semibold text-sm rounded-sm">
                Doğrula ve Devam Et
            </button>
        </form>

        <form action="{{ route('admin.logout') }}" method="POST" class="mt-4 text-center">
            @csrf
            <button type="submit" class="text-xs text-[#666666] hover:text-[#222222] underline">Farklı hesapla giriş yap</button>
        </form>
    </div>
</body>
</html>
