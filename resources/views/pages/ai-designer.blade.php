@extends('layouts.app')

@section('title', 'Mutfak Tezgâhını Yapay Zekâ ile Tasarla | Dörtyol Mermer')
@section('meta_description', 'Mutfak tezgâhınızın fotoğrafını yükleyin, Dörtyol Mermer kataloğundaki mermer, granit ve kuvars taşlarını kendi mutfağınızda yapay zekâ ile anında deneyimleyin.')

@section('content')
<section class="bg-[#F5F4F0] border-b border-[#E5E3DC] py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-[#666666] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#C49A22]">Ana Sayfa</a> /
            <span class="text-[#222222] font-semibold">Yapay Zekâ ile Tasarla</span>
        </nav>
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 bg-white border border-[#E5E3DC] rounded-sm text-[11px] font-bold uppercase tracking-[0.15em] text-[#C49A22] mb-2">
                    Mutfak Tezgâhı Görselleştirme Stüdyosu
                </span>
                <h1 class="font-display text-3xl sm:text-5xl font-bold text-[#222222]">Yapay Zekâ ile Tasarla</h1>
                <p class="text-sm sm:text-base text-[#666666] mt-2 max-w-2xl">
                    Mutfağınızın fotoğrafını yükleyin, kataloğumuzdaki mermer ve granit taşlarının kendi tezgâhınızda nasıl görüneceğini saniyeler içinde inceleyin.
                </p>
            </div>
            @if($isAvailable)
            <div class="bg-white border border-[#E5E3DC] px-4 py-3 rounded-sm text-xs shrink-0">
                <span class="text-[#666666] block">Bugünkü Ücretsiz Deneme Hakkınız</span>
                <strong class="text-base text-[#C49A22]" id="remaining-badge">{{ $limits['user_remaining'] }} / {{ $limits['user_daily_limit'] }}</strong>
            </div>
            @endif
        </div>
    </div>
</section>

<section class="py-10 sm:py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(!$isAvailable)
        <!-- Güvenli Devre Dışı Durumu -->
        <div class="max-w-2xl mx-auto bg-[#F5F4F0] border border-[#E5E3DC] p-8 rounded-sm text-center space-y-4">
            <div class="w-12 h-12 mx-auto bg-[#222222] text-[#C49A22] rounded-sm flex items-center justify-center font-bold text-lg">AI</div>
            <h2 class="font-display text-2xl font-bold text-[#222222]">Yapay Zekâ Tasarım Stüdyosu Şu Anda Aktif Değil</h2>
            <p class="text-sm text-[#666666] leading-relaxed">
                @if(!$aiEnabled)
                    Bu modül şu anda işletme yöneticisi tarafından geçici olarak bakıma alınmıştır.
                @else
                    Yapay zekâ görselleştirme servisi henüz yapılandırılmamıştır.
                @endif
                Taş kataloğumuzu inceleyerek doğrudan ücretsiz keşif ve fiyat teklifi alabilirsiniz.
            </p>
            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <a href="{{ route('catalog.index') }}" class="px-6 py-3 bg-[#222222] text-white text-xs font-semibold rounded-sm">Taş Kataloğunu İncele</a>
                <a href="{{ route('quote.index') }}" class="px-6 py-3 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Ücretsiz Teklif Al</a>
            </div>
        </div>
        @else

        <div x-data="aiKitchenStudio()" class="space-y-8">
            <!-- Hata / Uyarı Kutusu -->
            <div x-show="errorMsg" x-cloak class="p-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-sm flex items-center justify-between gap-4">
                <span x-text="errorMsg"></span>
                <button @click="errorMsg = ''" type="button" class="font-bold text-lg leading-none">&times;</button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- SOL: Fotoğraf Yükleme, Yüzey İşaretleme & Önce/Sonra Sonucu -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Adım 1: Fotoğraf Yükleme -->
                    <div class="bg-[#F5F4F0] border border-[#E5E3DC] p-5 sm:p-6 rounded-sm space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="text-base font-bold text-[#222222]">1. Mutfak Tezgâhı Fotoğrafı Yükleyin</h2>
                            <span class="text-[11px] text-[#666666]">JPG, PNG, WEBP • Maks. 8 MB</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="cursor-pointer flex items-center justify-center gap-2 px-4 py-3 bg-[#222222] hover:bg-[#333333] text-white text-xs font-semibold rounded-sm transition-smooth">
                                <svg class="w-4 h-4 text-[#C49A22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Kamera ile Fotoğraf Çek</span>
                                <input type="file" accept="image/*" capture="environment" @change="handleFileSelect($event)" class="hidden">
                            </label>

                            <label class="cursor-pointer flex items-center justify-center gap-2 px-4 py-3 bg-white border border-[#E5E3DC] hover:border-[#C49A22] text-[#222222] text-xs font-semibold rounded-sm transition-smooth">
                                <svg class="w-4 h-4 text-[#C49A22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Galeriden Fotoğraf Seç</span>
                                <input type="file" accept="image/jpeg,image/png,image/webp" @change="handleFileSelect($event)" class="hidden">
                            </label>
                        </div>

                        <!-- Önizleme + Opsiyonel Yüzey İşaretleme Canvas -->
                        <div x-show="previewUrl && !generatedUrl" x-cloak class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 bg-white border border-[#E5E3DC] p-3 rounded-sm">
                                <label class="flex items-center gap-2 text-xs font-semibold text-[#222222] cursor-pointer">
                                    <input type="checkbox" x-model="maskMode" class="accent-[#C49A22]">
                                    <span>Değiştirilecek Tezgâh Yüzeyini İşaretle (Opsiyonel)</span>
                                </label>
                                <div class="flex items-center gap-3" x-show="maskMode">
                                    <div class="flex items-center gap-1.5 text-[11px] text-[#666666]">
                                        <span>Fırça:</span>
                                        <input type="range" min="10" max="60" x-model.number="brushSize" class="w-20 accent-[#C49A22]">
                                    </div>
                                    <button type="button" @click="clearMask()" class="px-2.5 py-1 bg-[#F5F4F0] border border-[#E5E3DC] text-[11px] font-semibold rounded-sm hover:border-[#C49A22]">
                                        İşareti Temizle
                                    </button>
                                </div>
                            </div>

                            <div class="relative bg-white border border-[#E5E3DC] rounded-sm overflow-hidden select-none">
                                <img :src="previewUrl" x-ref="sourceImg" @load="initCanvas()" alt="Yüklenen mutfak fotoğrafı" class="w-full h-auto block max-h-[520px] object-contain mx-auto">
                                <canvas x-ref="maskCanvas"
                                        x-show="maskMode"
                                        @pointerdown="startDraw($event)"
                                        @pointermove="draw($event)"
                                        @pointerup="endDraw()"
                                        @pointerleave="endDraw()"
                                        style="touch-action: none;"
                                        class="absolute inset-0 w-full h-full cursor-crosshair"></canvas>
                            </div>
                            <p x-show="maskMode" class="text-[11px] text-[#666666]">
                                Parmağınızla veya farenizle yalnızca değişmesini istediğiniz tezgâh yüzeyini boyayın. İşaretleme yapmazsanız yapay zekâ tezgâhı otomatik algılar.
                            </p>
                        </div>

                        <!-- Henüz fotoğraf yoksa rehber kutu -->
                        <div x-show="!previewUrl && !generatedUrl" class="border-2 border-dashed border-[#CFCBC0] bg-white rounded-sm p-10 text-center space-y-2">
                            <p class="text-sm font-semibold text-[#222222]">Mutfağınızın aydınlık ve karşıdan çekilmiş bir fotoğrafını yükleyin</p>
                            <p class="text-xs text-[#666666]">Tezgâh yüzeyi ne kadar net görünürse yapay zekâ sonucu o kadar gerçekçi olur.</p>
                        </div>
                    </div>

                    <!-- Adım 4: Önce / Sonra Karşılaştırma Alanı -->
                    <div x-show="generatedUrl" x-cloak class="bg-[#F5F4F0] border border-[#C49A22] p-5 sm:p-6 rounded-sm space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-[#C49A22]">ÖNİZLEME HAZIR</span>
                                <h2 class="text-lg font-bold text-[#222222]" x-text="resultProduct?.name + ' Uygulaması (Temsili)'"></h2>
                                <p x-show="resultProduct && !resultProduct.has_texture_reference" class="text-xs text-[#666666]">Taş dokusu referansı henüz yüklenmedi; renk ve desen temsili olarak tahmin edilmiştir.</p>
                            </div>
                            <button type="button" @click="resetToPreview()" class="px-3 py-1.5 bg-white border border-[#E5E3DC] hover:border-[#C49A22] text-xs font-semibold rounded-sm">
                                Farklı Taş Dene
                            </button>
                        </div>

                        <!-- Sürüklenebilir Önce / Sonra Karşılaştırıcı -->
                        <div class="relative w-full mx-auto overflow-hidden rounded-sm border border-[#E5E3DC] bg-white select-none"
                             x-ref="compareBox"
                             :style="{ width: `min(100%, ${540 * comparisonRatio}px)`, aspectRatio: String(comparisonRatio) }"
                             @pointerdown="startSlide($event)"
                             @pointermove="onSlide($event)"
                             @pointerup="sliding = false"
                             @pointerleave="sliding = false"
                             style="touch-action: none;">
                            <img :src="generatedUrl" alt="Yeni taş uygulanmış mutfak" class="absolute inset-0 w-full h-full object-contain pointer-events-none">
                            <div class="absolute inset-0 overflow-hidden pointer-events-none" :style="`clip-path: inset(0 ${100 - sliderPos}% 0 0);`">
                                <img :src="originalUrl" alt="Orijinal mutfak" class="w-full h-full object-contain pointer-events-none">
                            </div>

                            <!-- Slider Handle -->
                            <div class="absolute top-0 bottom-0 w-0.5 bg-[#C49A22] pointer-events-none" :style="`left: ${sliderPos}%`">
                                <div class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-9 h-9 bg-[#C49A22] text-white rounded-full shadow-lg flex items-center justify-center text-xs font-bold border-2 border-white">
                                    &harr;
                                </div>
                            </div>

                            <span class="absolute top-3 left-3 px-2.5 py-1 bg-[#222222]/85 text-white text-[11px] font-semibold rounded-sm pointer-events-none">ÖNCE</span>
                            <span class="absolute top-3 right-3 px-2.5 py-1 bg-[#C49A22]/95 text-white text-[11px] font-semibold rounded-sm pointer-events-none">SONRA</span>
                        </div>

                        <input type="range" min="0" max="100" x-model.number="sliderPos" class="w-full accent-[#C49A22]" aria-label="Önce sonra karşılaştırma çubuğu">

                        <!-- Sonuç Aksiyonları -->
                          <div class="bg-white border border-[#E5E3DC] rounded-sm p-3 space-y-2">
                              <label class="flex items-start gap-2 text-xs text-[#222222] cursor-pointer">
                                  <input type="checkbox" x-model="inquiryConsent" class="mt-0.5 accent-[#C49A22]" :disabled="inquiryLoading">
                                  <span>Oluşturulan tasarım görselimin teklif değerlendirmesi için yetkili ekip tarafından 7 gün saklanmasına ve görüntülenmesine izin veriyorum.</span>
                              </label>
                              <p class="text-xs text-[#666666]">Paylaşımı onayladığınızda teklifinize tasarım kodu eklenir. Görsel yalnızca yetkili yönetim panelinde açılır. Onaylamadan da görselsiz teklif alabilirsiniz.</p>
                              <p x-show="inquiryCode" class="text-xs font-semibold text-emerald-700" x-text="'Tasarım kodunuz: ' + inquiryCode"></p>
                              <p x-show="inquiryError" class="text-xs text-red-700" x-text="inquiryError" role="alert"></p>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                            <a :href="downloadUrl" class="text-center py-3 px-4 bg-[#222222] hover:bg-[#333333] text-white text-xs font-semibold rounded-sm transition-smooth">
                                Sonucu İndir
                            </a>
                            <button type="button" @click="openInquiry('form')" :disabled="inquiryLoading" class="text-center py-3 px-4 bg-[#C49A22] hover:bg-[#A68118] text-white text-xs font-semibold rounded-sm transition-smooth disabled:opacity-50">
                                Bu Taş İçin Teklif Al
                            </button>
                            <button type="button" @click="openInquiry('whatsapp')" :disabled="inquiryLoading || !waNumber" class="text-center py-3 px-4 bg-[#25D366] hover:opacity-90 text-white text-xs font-semibold rounded-sm transition-smooth disabled:opacity-50">
                                <span x-show="!inquiryLoading">WhatsApp ile İletişime Geç</span><span x-show="inquiryLoading">Hazırlanıyor…</span>
                            </button>
                        </div>
                    </div>

                    <!-- Gizlilik & Temsili Görsel Bilgilendirmesi -->
                    <div class="bg-[#F5F4F0] border border-[#E5E3DC] p-4 rounded-sm text-xs text-[#666666] space-y-1.5 leading-relaxed">
                        <p><strong class="text-[#222222]">Fotoğraf Gizliliği:</strong> Yüklediğiniz mutfak fotoğrafları önizleme oluşturmak için Google Gemini hizmetinde işlenir. Siteye ait geçici dosyalar {{ $retentionHours }} saat sonunda silinir. Teklif için paylaşım onayı verirseniz yalnızca oluşturulan tasarımın bir kopyası 7 gün yetkililere açık tutulur. Yapay zekâ hizmetinin kendi kayıt ve saklama ayarları ayrıdır.</p>
                        <p><strong class="text-[#222222]">Önemli Not:</strong> Oluşturulan görseller yapay zekâ destekli temsili görselleştirmelerdir. Doğal mermer ve granitlerde damar yapısı, renk tonu ve yüzey dokusu gerçek plakalarda farklılık gösterebilir.</p>
                    </div>
                </div>

                <!-- SAĞ: Dinamik Taş Kataloğu Seçimi & Tasarımı Oluştur -->
                <div class="lg:col-span-5 space-y-5 lg:sticky lg:top-24">
                    <div class="bg-[#F5F4F0] border border-[#E5E3DC] p-5 rounded-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-base font-bold text-[#222222]">2. Katalogdan Taş Modeli Seçin</h2>
                            <span class="text-xs text-[#C49A22] font-semibold">{{ $products->count() }} Aktif Model</span>
                        </div>

                        <!-- Arama & Taş Türü Filtresi -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input type="text" x-model="searchQuery" placeholder="Taş adı veya kodu ara..." class="px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-xs focus:border-[#C49A22] focus:outline-none">
                            <select x-model="stoneFilter" class="px-3 py-2 bg-white border border-[#E5E3DC] rounded-sm text-xs focus:border-[#C49A22] focus:outline-none">
                                <option value="">Tüm Taş Türleri</option>
                                @foreach($stoneTypes as $st)
                                    <option value="{{ $st }}">{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dinamik Taş Listesi -->
                        <div class="grid grid-cols-2 gap-3 max-h-[420px] overflow-y-auto pr-1">
                            @foreach($products as $prod)
                            <button type="button"
                                    x-show="matchesFilter('{{ addslashes($prod->name . ' ' . $prod->product_code . ' ' . $prod->color) }}', '{{ addslashes((string) $prod->stone_type) }}')"
                                    @click="selectProduct({{ $prod->id }}, '{{ addslashes($prod->name) }}', '{{ addslashes((string) $prod->product_code) }}', '{{ addslashes((string) $prod->stone_type) }}', {{ $prod->ai_reference_image ? 'true' : 'false' }})"
                                    :class="selectedProductId === {{ $prod->id }} ? 'border-[#C49A22] ring-2 ring-[#C49A22]/30 bg-white' : 'border-[#E5E3DC] bg-white hover:border-[#C49A22]'"
                                    class="text-left border rounded-sm overflow-hidden transition-smooth flex flex-col">
                                <div class="aspect-[4/3] bg-[#F5F4F0] w-full overflow-hidden relative">
                                    <img src="{{ \App\Support\SiteImage::url($prod->cover_image) }}" alt="{{ $prod->name }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                                    <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 bg-white/95 text-[10px] font-semibold rounded-sm">{{ $prod->stone_type }}</span>
                                </div>
                                <div class="p-2.5">
                                    <p class="text-xs font-bold text-[#222222] line-clamp-1">{{ $prod->name }}</p>
                                    <p class="text-[10px] text-[#666666] mt-0.5">{{ $prod->product_code }} • {{ $prod->color }}</p>
                                </div>
                            </button>
                            @endforeach
                        </div>

                        <!-- Seçilen Taş Özeti -->
                        <div x-show="selectedProductId" x-cloak class="p-3 bg-white border border-[#C49A22]/50 rounded-sm text-xs flex items-center justify-between">
                            <div>
                                <span class="text-[#666666]">Seçilen Taş:</span>
                                <strong class="text-[#222222] block" x-text="selectedProductName"></strong>
                                <p x-show="!selectedProductHasTexture" class="text-[11px] text-[#666666] mt-1">Gerçek doku numunesi yok; önizleme temsili renk ve desene göre hazırlanır.</p>
                            </div>
                            <span class="px-2 py-0.5 bg-[#F5F4F0] text-[#C49A22] font-bold rounded-sm" x-text="selectedProductCode"></span>
                        </div>

                        <!-- Honeypot -->
                        <input type="text" x-model="honeypot" class="hidden" tabindex="-1" autocomplete="off">

                        <!-- 3. Tasarımı Oluştur Butonu -->
                        <button type="button"
                                @click="generateDesign()"
                                :disabled="loading || !canSubmit()"
                                :class="(loading || !canSubmit()) ? 'opacity-60 cursor-not-allowed' : 'hover:bg-[#A68118]'"
                                class="w-full py-4 px-6 bg-[#C49A22] text-white font-bold text-sm rounded-sm transition-smooth flex items-center justify-center gap-2">
                            <svg x-show="loading" class="animate-spin w-5 h-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span x-text="loading ? 'Yapay Zekâ Tezgâhı Tasarlıyor...' : 'Tasarımı Oluştur'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
@if($isAvailable)
<script>
function aiKitchenStudio() {
    return {
        selectedFile: null,
        uploadToken: null,
        previewUrl: null,
        originalUrl: null,
        generatedUrl: null,
        downloadUrl: null,
        resultProduct: null,
        generationId: null,
        inquiryConsent: false,
        inquiryCode: '',
        inquiryError: '',
        inquiryLoading: false,
        comparisonRatio: 1,

        selectedProductId: null,
        selectedProductName: '',
        selectedProductCode: '',
        selectedProductType: '',
        selectedProductHasTexture: false,

        searchQuery: '',
        stoneFilter: '',

        maskMode: false,
        brushSize: 28,
        drawing: false,
        hasDrawnMask: false,

        sliderPos: 50,
        sliding: false,
        loading: false,
        errorMsg: '',
        honeypot: '',

        waNumber: '{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '') }}',

        init() {
            const pre = @json($preselectedProduct);
            if (pre) {
                @foreach($products as $p)
                if (@json($p->name) === pre || @json($p->slug) === pre) {
                    this.selectProduct({{ $p->id }}, @json($p->name), @json((string) $p->product_code), @json((string) $p->stone_type), {{ $p->ai_reference_image ? 'true' : 'false' }});
                }
                @endforeach
            }
        },

        matchesFilter(text, stoneType) {
            const q = this.searchQuery.toLowerCase().trim();
            const qOk = !q || text.toLowerCase().includes(q);
            const tOk = !this.stoneFilter || stoneType === this.stoneFilter;
            return qOk && tOk;
        },

        selectProduct(id, name, code, type, hasTexture = false) {
            this.selectedProductId = id;
            this.selectedProductName = name;
            this.selectedProductCode = code;
            this.selectedProductType = type;
            this.selectedProductHasTexture = hasTexture;
        },

        handleFileSelect(event) {
            const file = event.target.files[0];
            if (!file) return;
            if (file.size > 8 * 1024 * 1024) {
                this.errorMsg = 'Fotoğraf boyutu en fazla 8 MB olabilir.';
                return;
            }
            this.errorMsg = '';
            this.selectedFile = file;
            this.uploadToken = null;
            this.generatedUrl = null;
            this.resetInquiry();
            this.hasDrawnMask = false;
            const reader = new FileReader();
            reader.onload = (e) => { this.previewUrl = e.target.result; };
            reader.readAsDataURL(file);
        },

        initCanvas() {
            const img = this.$refs.sourceImg;
            const canvas = this.$refs.maskCanvas;
            if (!img || !canvas) return;
            canvas.width = img.naturalWidth || img.clientWidth;
            canvas.height = img.naturalHeight || img.clientHeight;
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        },

        getCanvasCoords(e) {
            const canvas = this.$refs.maskCanvas;
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            return {
                x: (e.clientX - rect.left) * scaleX,
                y: (e.clientY - rect.top) * scaleY
            };
        },

        startDraw(e) {
            if (!this.maskMode) return;
            this.drawing = true;
            this.draw(e);
        },

        draw(e) {
            if (!this.drawing || !this.maskMode) return;
            const canvas = this.$refs.maskCanvas;
            const ctx = canvas.getContext('2d');
            const pos = this.getCanvasCoords(e);
            const scaleFactor = canvas.width / Math.max(1, canvas.getBoundingClientRect().width);
            ctx.fillStyle = 'rgba(196, 154, 34, 0.65)';
            ctx.beginPath();
            ctx.arc(pos.x, pos.y, (this.brushSize / 2) * scaleFactor, 0, Math.PI * 2);
            ctx.fill();
            this.hasDrawnMask = true;
        },

        endDraw() {
            this.drawing = false;
        },

        clearMask() {
            const canvas = this.$refs.maskCanvas;
            if (!canvas) return;
            canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
            this.hasDrawnMask = false;
        },

        canSubmit() {
            return (this.selectedFile || this.uploadToken) && this.selectedProductId;
        },

        resetToPreview() {
            this.generatedUrl = null;
            this.downloadUrl = null;
            this.resetInquiry();
            this.errorMsg = '';
        },

        loadPreviewImage(url) {
            return new Promise((resolve, reject) => {
                if (!url) return reject(new Error('Missing image URL'));
                const image = new Image();
                image.onload = () => (image.naturalWidth > 0 ? resolve(image) : reject(new Error('Empty image')));
                image.onerror = () => reject(new Error('Image unavailable'));
                image.src = url;
            });
        },

        async generateDesign() {
            if (this.loading || !this.canSubmit()) return;
            this.loading = true;
            this.errorMsg = '';
            this.generatedUrl = null;
            this.downloadUrl = null;
            this.resetInquiry();

            try {
                const formData = new FormData();
                formData.append('product_id', this.selectedProductId);
                if (this.honeypot) formData.append('website_url', this.honeypot);

                if (this.selectedFile) {
                    formData.append('kitchen_image', this.selectedFile);
                } else if (this.uploadToken) {
                    formData.append('upload_token', this.uploadToken);
                }

                if (this.maskMode && this.hasDrawnMask && this.$refs.maskCanvas) {
                    formData.append('mask_data', this.$refs.maskCanvas.toDataURL('image/png'));
                }

                const res = await fetch('{{ route('ai-designer.generate') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();

                const badge = document.getElementById('remaining-badge');
                if (badge && data.limits) {
                    badge.textContent = `${data.limits.user_remaining} / ${data.limits.user_daily_limit}`;
                }

                if (!res.ok || !data.ok) {
                    if (data.upload_token) {
                        this.uploadToken = data.upload_token;
                        this.selectedFile = null;
                    }
                    this.errorMsg = data.message || 'Tasarım oluşturulurken bir hata oluştu.';
                    return;
                }

                this.uploadToken = data.upload_token;
                this.selectedFile = null;
                try {
                    const [, resultImage] = await Promise.all([this.loadPreviewImage(data.original_url), this.loadPreviewImage(data.generated_url)]);
                    this.comparisonRatio = resultImage.naturalWidth / resultImage.naturalHeight;
                } catch (imageError) {
                    this.errorMsg = 'Sonuç oluşturuldu ancak fotoğraflar yüklenemedi. Yeni bir ücretli üretim başlatmadan önce işletmeyle iletişime geçin.';
                    return;
                }
                this.originalUrl = data.original_url;
                this.downloadUrl = data.download_url;
                this.resultProduct = data.product;
                this.generationId = data.generation_id;
                this.sliderPos = 50;
                this.generatedUrl = data.generated_url;
            } catch (err) {
                this.errorMsg = 'Sunucu ile iletişim kurulurken hata oluştu. Lütfen tekrar deneyin.';
            } finally {
                this.loading = false;
            }
        },

        startSlide(e) {
            this.sliding = true;
            this.onSlide(e);
        },

        onSlide(e) {
            if (!this.sliding) return;
            const box = this.$refs.compareBox;
            if (!box) return;
            const rect = box.getBoundingClientRect();
            const pct = ((e.clientX - rect.left) / rect.width) * 100;
            this.sliderPos = Math.max(0, Math.min(100, Math.round(pct)));
        },

        resetInquiry() {
            this.generationId = null;
            this.inquiryConsent = false;
            this.inquiryCode = '';
            this.inquiryError = '';
        },

        async openInquiry(channel) {
            if (this.inquiryLoading || !this.generationId || !this.resultProduct) return;
            this.inquiryError = '';
            if (!this.inquiryConsent) {
                if (channel === 'form') { window.location.assign(this.resultProduct.quote_url); return; }
                const msg = `Merhaba Dörtyol Mermer, "${this.resultProduct.name}" taşınız için ölçü ve fiyat teklifi almak istiyorum.`;
                if (typeof trackContactClick === 'function') trackContactClick('whatsapp');
                window.location.assign(`https://wa.me/${this.waNumber}?text=${encodeURIComponent(msg)}`);
                return;
            }
            const generationId = this.generationId;
            this.inquiryLoading = true;
            try {
                const response = await fetch('{{ route('ai-designer.inquiry', [], false) }}', {
                    method: 'POST',
                    headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token())},
                    body: JSON.stringify({generation_id: generationId, consent: true, channel})
                });
                const data = await response.json();
                if (generationId !== this.generationId) return;
                if (!response.ok) throw new Error(data.message || 'Tasarım kaydedilemedi.');
                this.inquiryCode = data.code;
                if (channel === 'whatsapp' && typeof trackContactClick === 'function') trackContactClick('whatsapp');
                window.location.assign(channel === 'whatsapp' ? data.whatsapp_url : data.quote_url);
            } catch (error) {
                if (generationId === this.generationId) this.inquiryError = error.message || 'Tasarım kaydedilemedi. Lütfen tekrar deneyin.';
            } finally {
                this.inquiryLoading = false;
            }
        }
    }
}
</script>
@endif
@endpush
