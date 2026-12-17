@extends('layouts.admin')

@section('title', 'Yapay Zekâ Yönetimi')
@section('page_title', 'Yapay Zekâ ile Tasarla — Modül & API Yönetimi')

@section('content')
<div class="space-y-6">
    @if($latestGeneration)<div class="bg-white border border-[#E5E3DC] p-4 rounded-sm flex flex-wrap items-center justify-between gap-2"><div class="text-sm"><strong>En son üretim:</strong> {{ $latestGeneration->created_at->format('d.m.Y H:i') }} · {{ $latestGeneration->product_name }}</div><span class="text-sm font-bold {{ $latestGeneration->status==='success' ? 'text-emerald-700' : ( $latestGeneration->status==='failed' ? 'text-red-700' : 'text-amber-700') }}">{{ $latestGeneration->status==='success' ? 'Başarılı' : ($latestGeneration->status==='failed' ? 'Başarısız' : 'İşleniyor') }}</span></div>@endif
    <!-- API Bağlantı Durumu -->
    <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm flex flex-wrap items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full {{ $apiConfigured ? 'bg-emerald-600' : 'bg-red-600' }}"></span>
                <h2 class="text-sm font-bold text-[#222222]">
                    Google Gemini API Durumu: {{ $apiConfigured ? 'Yapılandırıldı (.env)' : 'API Anahtarı Eksik!' }}
                </h2>
            </div>
            <p class="text-xs text-[#666666]">
                Aktif Görsel Modeli: <strong class="font-mono text-[#C49A22]">{{ $activeModel }}</strong>
                <span class="ml-2">(.env varsayılanı: {{ $envModel }})</span>
            </p>
            @if(!$apiConfigured)
                <p class="text-xs text-red-700 bg-red-50 border border-red-200 px-3 py-2 rounded-sm mt-2">
                    <strong>Kurulum Bilgisi:</strong> Sunucudaki <code>.env</code> dosyasına <code>GEMINI_API_KEY=...</code> değerini ekleyiniz. Güvenlik nedeniyle API anahtarı veritabanında veya tarayıcıda tutulmaz; yalnızca sunucu tarafında <code>.env</code> dosyasından okunur.
                </p>
            @endif
        </div>
        <div class="flex flex-wrap gap-2">
            <form action="{{ route('admin.ai.test') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-[#222222] hover:bg-[#333333] text-white text-xs font-semibold rounded-sm">
                    API Bağlantısını Test Et
                </button>
            </form>
            <a href="{{ route('ai-designer.index') }}" target="_blank" class="px-4 py-2 border border-[#E5E3DC] hover:border-[#C49A22] text-xs font-semibold rounded-sm">
                Müşteri Sayfasını Aç
            </a>
        </div>
    </div>

    <!-- İstatistik Kartları -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Toplam API İsteği</p>
            <p class="text-2xl font-bold text-[#222222] mt-1">{{ $totalRequests }}</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Başarılı / Başarısız</p>
            <p class="text-xl font-bold text-emerald-700 mt-1">{{ $successCount }} <span class="text-sm text-red-600 font-semibold">/ {{ $failedCount }}</span></p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Bugünkü Üretim</p>
            <p class="text-xl font-bold text-[#C49A22] mt-1">{{ $todayCount }} / {{ $settings['ai_daily_limit'] }}</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Aylık Üretim Limiti</p>
            <p class="text-xl font-bold text-[#222222] mt-1">{{ $monthCount }} / {{ $settings['ai_monthly_limit'] }}</p>
        </div>
        <div class="bg-white border border-[#E5E3DC] p-4 rounded-sm">
            <p class="text-[11px] font-bold uppercase text-[#666666]">Tahmini API Maliyeti</p>
            <p class="text-xl font-bold text-[#222222] mt-1">${{ number_format($estimatedCostUsd, 2) }}</p>
            <p class="text-[10px] text-[#666666]">Bu ay: ${{ number_format($monthCostUsd, 2) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Ayarlar Formu -->
        <form action="{{ route('admin.ai.settings') }}" method="POST" class="lg:col-span-7 bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-4">
            @csrf
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#222222] border-b border-[#E5E3DC] pb-2">Modül, Limit ve Model Ayarları</h3>

            <label class="flex items-center gap-3 p-3 bg-[#F5F4F0] border border-[#E5E3DC] rounded-sm cursor-pointer">
                <input type="checkbox" name="ai_enabled" value="1" @checked($settings['ai_enabled']) class="accent-[#C49A22] w-4 h-4">
                <div>
                    <span class="block text-sm font-bold text-[#222222]">Yapay Zekâ ile Tasarla Modülü Aktif</span>
                    <span class="block text-xs text-[#666666]">İşaret kaldırıldığında müşteriler yeni görsel üretemez, bakım mesajı gösterilir.</span>
                </div>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Kullanıcı Günlük Limiti</label>
                    <input type="number" name="ai_user_daily_limit" min="1" max="100" value="{{ $settings['ai_user_daily_limit'] }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Site Günlük Limiti</label>
                    <input type="number" name="ai_daily_limit" min="1" max="10000" value="{{ $settings['ai_daily_limit'] }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Site Aylık Limiti</label>
                    <input type="number" name="ai_monthly_limit" min="1" max="100000" value="{{ $settings['ai_monthly_limit'] }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Geçici Fotoğraf Saklama Süresi (Saat)</label>
                    <input type="number" name="ai_retention_hours" min="1" max="720" value="{{ $settings['ai_retention_hours'] }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Görsel Başına Tahmini Maliyet (USD)</label>
                    <input type="number" step="0.0001" name="ai_estimated_cost_usd" min="0" max="10" value="{{ $settings['ai_estimated_cost_usd'] }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Özel Gemini Model Adı (Opsiyonel)</label>
                <input type="text" name="ai_model_override" value="{{ $settings['ai_model_override'] }}" placeholder="Boş bırakılırsa .env (gemini-3.1-flash-lite-image) kullanılır" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm font-mono">
            </div>

            <div class="text-right pt-2">
                <button type="submit" class="px-6 py-2.5 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm">Ayarları Kaydet</button>
            </div>
        </form>

        <!-- En Çok Denenen Taşlar & Geçici Dosya Temizliği -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#222222] mb-3">En Çok Denenen Taş Modelleri</h3>
                <ul class="space-y-2 text-xs">
                    @forelse($topStones as $st)
                        <li class="flex justify-between p-2.5 bg-[#F5F4F0] rounded-sm">
                            <span class="font-semibold">{{ $st->product_name }}</span>
                            <strong class="text-[#C49A22]">{{ $st->total }} deneme</strong>
                        </li>
                    @empty
                        <li class="text-[#666666]">Henüz deneme kaydı bulunmuyor.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#222222]">Geçici Görsel Temizliği</h3>
                <p class="text-xs text-[#666666]">Saklama süresi dolmayı bekleyen temizlenmemiş kayıt: <strong>{{ $pendingCleanupCount }}</strong>. Otomatik temizlik saatlik olarak çalışır.</p>
                <div class="flex flex-wrap gap-2">
                    <form action="{{ route('admin.ai.cleanup') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-[#222222] text-white text-xs font-semibold rounded-sm">Süresi Dolanları Temizle</button>
                    </form>
                    <form action="{{ route('admin.ai.cleanup') }}" method="POST" onsubmit="return confirm('Tüm geçici yapay zekâ fotoğraflarını silmek istediğinize emin misiniz?')">
                        @csrf
                        <input type="hidden" name="force" value="1">
                        <button type="submit" class="px-4 py-2 border border-red-200 text-red-600 text-xs font-semibold rounded-sm">Tüm Geçici Görselleri Temizle</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2">@foreach([''=>'Tüm kayıtlar','success'=>'Başarılı','failed'=>'Başarısız','pending'=>'İşleniyor'] as $key=>$label)<a href="{{ route('admin.ai.index', $key ? ['status'=>$key] : []) }}" class="border px-3 py-2 rounded-sm text-xs {{ request('status', '')===$key ? 'bg-[#222222] text-white' : 'bg-white' }}">{{ $label }}</a>@endforeach</div>
    <!-- Son İşlem Kayıtları -->
    <div class="bg-white border border-[#E5E3DC] rounded-sm overflow-x-auto">
        <div class="p-4 border-b border-[#E5E3DC]">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#222222]">Son Yapay Zekâ Üretim Kayıtları</h3>
        </div>
        <table class="w-full text-xs">
            <thead class="bg-[#F5F4F0] text-[#666666] uppercase">
                <tr>
                    <th class="text-left p-3">Tarih</th>
                    <th class="text-left p-3">Seçilen Taş</th>
                    <th class="text-left p-3">Model</th>
                    <th class="text-left p-3">Süre / Maske</th>
                    <th class="text-left p-3">Durum</th>
                    <th class="text-left p-3">Hata / Not</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E3DC]">
                @forelse($recentGenerations as $gen)
                <tr>
                    <td class="p-3">{{ $gen->created_at->format('d.m.Y H:i') }}</td>
                    <td class="p-3 font-semibold">{{ $gen->product_name }}</td>
                    <td class="p-3 font-mono text-[11px]">{{ $gen->model_used }}</td>
                    <td class="p-3">{{ $gen->duration_ms ? number_format($gen->duration_ms / 1000, 1, ',', '.') . ' sn' : '-' }} {{ $gen->has_mask ? '• Maskeli' : '' }}</td>
                    <td class="p-3">
                        <span class="px-2 py-0.5 rounded-sm font-semibold {{ $gen->status === 'success' ? 'bg-emerald-50 text-emerald-700' : ($gen->status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                            {{ $gen->status === 'success' ? 'Başarılı' : ($gen->status === 'failed' ? 'Başarısız' : 'İşleniyor') }}
                        </span>
                    </td>
                    <td class="p-3 text-[#666666] max-w-xs" title="{{ $gen->error_message }}">{{ $gen->error_message ?? ($gen->cleaned_at ? 'Geçici görseller temizlendi' : '-') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-6 text-center text-[#666666]">Henüz yapay zekâ görsel üretim kaydı bulunmuyor.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $recentGenerations->links() }}
</div>
@endsection
