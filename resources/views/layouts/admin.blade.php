<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Yönetim Paneli') — {{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}</title>
    @if($brandFavicon)<link rel="icon" href="{{ $brandFavicon }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="admin-shell bg-[#F5F4F0] text-[#222222] antialiased" x-data="{ sidebarOpen: false, notifOpen: false }">
    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 z-30 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="{ 'is-open': sidebarOpen }" @keydown.escape.window="sidebarOpen = false"
               class="fixed lg:static inset-y-0 left-0 z-40 w-68 bg-white border-r border-[#E5E3DC] flex flex-col admin-sidebar shrink-0">
            <!-- Brand Header -->
            <div class="h-16 px-5 border-b border-[#E5E3DC] flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    @if($brandLogo)
                        <img src="{{ $brandLogo }}" alt="{{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}" class="h-10 max-w-[105px] w-auto object-contain shrink-0">
                    @else
                        <div class="w-9 h-9 bg-[#222222] border border-[#C49A22] flex items-center justify-center rounded-sm text-[#C49A22] font-bold text-sm">DM</div>
                    @endif
                    <div>
                        <span class="block text-sm font-bold text-[#222222] leading-tight">{{ $siteSettings['site_name'] ?? 'Dörtyol Mermer' }}</span>
                        <span class="block text-[10px] uppercase tracking-widest text-[#C49A22] font-semibold">Yönetim Sistemi</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-[#666666]">&times;</button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6 text-sm">
                <!-- Genel -->
                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#666666]">Genel</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-sm {{ request()->routeIs('admin.dashboard') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                        <span>Genel Bakış (Dashboard)</span>
                    </a>
                </div>

                <!-- Operasyon: CRM, Teklif, Sipariş, Stok, Takvim -->
                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#666666]">Müşteri & Üretim</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.crm.index') }}" class="flex items-center justify-between px-3 py-2 rounded-sm {{ request()->routeIs('admin.crm.index','admin.crm.show','admin.crm.create','admin.crm.edit') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            <span>Müşteriler (CRM)</span>
                        </a>
                        <a href="{{ route('admin.crm.kanban') }}" class="flex items-center justify-between px-3 py-2 rounded-sm {{ request()->routeIs('admin.crm.kanban') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            <span>Kanban Takip Panosu</span>
                        </a>
                        <a href="{{ route('admin.crm.requests') }}" class="flex items-center justify-between px-3 py-2 rounded-sm {{ request()->routeIs('admin.crm.requests','admin.crm.messages') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            <span>Web Talepleri & Mesajlar</span>
                        </a>
                        <a href="{{ route('admin.quotes.index') }}" class="flex items-center justify-between px-3 py-2 rounded-sm {{ request()->routeIs('admin.quotes.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            <span>Teklif Yönetimi</span>
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-3 py-2 rounded-sm {{ request()->routeIs('admin.orders.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            <span>Sipariş & İş Emirleri</span>
                        </a>
                        <a href="{{ route('admin.stock.index') }}" class="flex items-center justify-between px-3 py-2 rounded-sm {{ request()->routeIs('admin.stock.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            <span>Stok Yönetimi</span>
                            @if(($adminLowStockCount ?? 0) > 0)
                                <span class="px-1.5 py-0.5 text-[10px] font-bold bg-red-600 text-white rounded-full">{{ $adminLowStockCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.calendar.index') }}" class="flex items-center justify-between px-3 py-2 rounded-sm {{ request()->routeIs('admin.calendar.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            <span>İş Takvimi</span>
                        </a>
                    </div>
                </div>

                @if(auth()->user()->isOwner())
                <!-- Finans & Raporlar -->
                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#666666]">Finans & Analitik</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.finance.index') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.finance.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Gelir, Gider & Ön Muhasebe
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.reports.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Raporlar & Web Analitiği
                        </a>
                        <a href="{{ route('admin.design-inquiries.index') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.design-inquiries.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">Akıllı Tasarım Teklifleri</a>
                        <a href="{{ route('admin.ai.index') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.ai.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Yapay Zekâ Yönetimi
                        </a>
                    </div>
                </div>

                <!-- CMS -->
                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#666666]">Web Sitesi (CMS)</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.cms.sections') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.cms.sections') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Ana Sayfa & Kurumsal Bölümler
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.services.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Hizmet Kategorileri
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.products.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Taş & Ürün Kataloğu
                        </a>
                        <a href="{{ route('admin.projects.index') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.projects.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Projeler
                        </a>
                        <a href="{{ route('admin.blog.index') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.blog.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Blog Yazıları
                        </a>
                        <a href="{{ route('admin.cms.reviews') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.cms.reviews') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Müşteri Yorumları
                        </a>
                        <a href="{{ route('admin.cms.faqs') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.cms.faqs') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Sıkça Sorulan Sorular
                        </a>
                        <a href="{{ route('admin.cms.certificates') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.cms.certificates') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Belgeler & Sertifikalar
                        </a>
                        <a href="{{ route('admin.cms.media') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.cms.media') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Medya Kütüphanesi
                        </a>
                        <a href="{{ route('admin.cms.settings') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.cms.settings') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Genel, İletişim & SEO Ayarları
                        </a>
                    </div>
                </div>
                @endif

                <!-- Güvenlik & Kullanıcılar -->
                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#666666]">Güvenlik & Sistem</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.security.profile') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.security.profile') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Hesabım & 2FA Güvenlik
                        </a>
                        @if(auth()->user()->isOwner())
                        <a href="{{ route('admin.security.logs') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.security.logs') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            İşlem Kayıtları & Yedekleme
                        </a>
                        @endif
                        @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-sm {{ request()->routeIs('admin.users.*') ? 'bg-[#C49A22] text-white font-semibold' : 'text-[#222222] hover:bg-[#F5F4F0]' }}">
                            Kullanıcı & Rol Yönetimi
                        </a>
                        @endif
                    </div>
                </div>
            </nav>

            <!-- User Footer -->
            <div class="p-4 border-t border-[#E5E3DC] bg-[#F5F4F0]/60">
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-[#222222] truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-[#C49A22] font-semibold">{{ auth()->user()->getRoleLabel() }}</p>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2.5 py-1.5 text-xs bg-white border border-[#E5E3DC] hover:border-red-400 hover:text-red-600 rounded-sm transition-smooth">
                            Çıkış
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Header -->
            <header class="h-16 bg-white border-b border-[#E5E3DC] px-4 sm:px-6 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3 min-w-0">
                    <button aria-label="Yönetim menüsünü aç" @click="sidebarOpen = true" class="lg:hidden p-2 border border-[#E5E3DC] rounded-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-[#222222] truncate">@yield('page_title', 'Yönetim Paneli')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-[#E5E3DC] hover:border-[#C49A22] rounded-sm transition-smooth">
                        <span>Siteyi Görüntüle</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>

                    <!-- Bildirimler -->
                    <div class="relative">
                        <button @click="notifOpen = !notifOpen" class="relative p-2 border border-[#E5E3DC] rounded-sm hover:border-[#C49A22]">
                            <svg class="w-5 h-5 text-[#222222]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            @if(($adminNotifications?->count() ?? 0) + ($adminLowStockCount ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 w-4 h-4 bg-[#C49A22] text-white text-[10px] font-bold rounded-full flex items-center justify-center">
                                    {{ ($adminNotifications?->count() ?? 0) + ($adminLowStockCount ?? 0) }}
                                </span>
                            @endif
                        </button>
                        <div x-show="notifOpen" x-cloak @click.outside="notifOpen = false" class="absolute right-0 mt-2 w-[min(20rem,90vw)] bg-white border border-[#E5E3DC] shadow-lg rounded-sm p-3 z-50">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#666666] mb-2">Yaklaşan & Kritik Bildirimler</p>
                            @if(($adminLowStockCount ?? 0) > 0)
                                <a href="{{ route('admin.stock.index', ['filter' => 'low']) }}" class="block p-2 mb-2 bg-red-50 border border-red-200 rounded-sm text-xs text-red-700">
                                    <strong>{{ $adminLowStockCount }}</strong> malzeme kritik stok seviyesinin altında!
                                </a>
                            @endif
                            @forelse($adminNotifications ?? [] as $notif)
                                <a href="{{ route('admin.calendar.index') }}" class="block p-2 border-b border-[#E5E3DC] last:border-0 hover:bg-[#F5F4F0] text-xs">
                                    <span class="font-semibold {{ $notif->isOverdue() ? 'text-red-600' : 'text-[#222222]' }}">{{ $notif->title }}</span>
                                    <span class="block text-[11px] text-[#666666]">{{ $notif->start_at->format('d.m.Y H:i') }} {{ $notif->isOverdue() ? '(Gecikti!)' : '' }}</span>
                                </a>
                            @empty
                                <p class="text-xs text-[#666666] py-2">Yaklaşan randevu bulunmuyor.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-4 sm:px-6 pt-4">
                @if(session('success'))
                    <div class="mb-4 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-sm flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3.5 bg-red-50 border border-red-200 text-red-800 text-sm rounded-sm">
                        {{ session('error') }}
                    </div>
                @endif
                @if(session('info'))
                    <div class="mb-4 p-3.5 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-sm">
                        {{ session('info') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 p-3.5 bg-red-50 border border-red-200 text-red-800 text-sm rounded-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Main Content -->
            <main class="flex-1 p-4 sm:p-6">
                @yield('content')
            </main>

            <footer class="px-6 py-3 border-t border-[#E5E3DC] bg-white text-xs text-[#666666] flex items-center justify-between">
                <span>Dörtyol Mermer Dijital İşletme Yönetim Sistemi</span>
                <span>BYNIES Medya & Dijital Pazarlama</span>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
