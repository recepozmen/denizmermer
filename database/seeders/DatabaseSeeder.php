<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Certificate;
use App\Models\Customer;
use App\Models\CustomerNote;
use App\Models\Faq;
use App\Models\Order;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\Quote;
use App\Models\Review;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\SupplierDebt;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kullanıcılar (3 Rol)
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@bynies.com'],
            [
                'name' => 'BYNIES Süper Admin',
                'phone' => '0500 000 00 01',
                'password' => Hash::make(env('SEED_SUPER_ADMIN_PASSWORD') ?: Str::random(48)),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        $owner = User::firstOrCreate(
            ['email' => 'admin@dortyolmermer.com'],
            [
                'name' => 'Dörtyol Mermer İşletme Sahibi',
                'phone' => '0500 000 00 02',
                'password' => Hash::make(env('SEED_OWNER_PASSWORD') ?: Str::random(48)),
                'role' => 'owner',
                'is_active' => true,
            ]
        );

        $staff = User::firstOrCreate(
            ['email' => 'personel@dortyolmermer.com'],
            [
                'name' => 'Atölye & Ölçü Personeli',
                'phone' => '0500 000 00 03',
                'password' => Hash::make(env('SEED_STAFF_PASSWORD') ?: Str::random(48)),
                'role' => 'staff',
                'is_active' => true,
            ]
        );

        // 2. Site Ayarları
        $settings = [
            ['key' => 'site_name', 'value' => 'Dörtyol Mermer', 'type' => 'text', 'group' => 'general', 'label' => 'İşletme Adı'],
            ['key' => 'tagline', 'value' => "1995'ten Bugüne Gelen Ustalık.", 'type' => 'text', 'group' => 'general', 'label' => 'Ana Marka Mesajı'],
            ['key' => 'founded_year', 'value' => '1995', 'type' => 'text', 'group' => 'general', 'label' => 'Kuruluş Yılı'],
            ['key' => 'footer_about', 'value' => "1995 yılından bu yana Hatay Dörtyol ve çevresinde doğal taş, mermer ve granit uygulamalarında belgeli ustalık ve titiz işçilik sunuyoruz.", 'type' => 'textarea', 'group' => 'general', 'label' => 'Footer Kısa Açıklama'],
            ['key' => 'footer_credit', 'value' => 'Designed & Developed by BYNIES', 'type' => 'text', 'group' => 'general', 'label' => 'Geliştirici İmzası'],
            ['key' => 'logo_path', 'value' => '', 'type' => 'image', 'group' => 'design', 'label' => 'Kurumsal Logo'],
            ['key' => 'favicon_path', 'value' => '', 'type' => 'image', 'group' => 'design', 'label' => 'Favicon'],

            // Tasarım & Renkler
            ['key' => 'primary_color', 'value' => '#C49A22', 'type' => 'color', 'group' => 'design', 'label' => 'Ana Renk (Koyu Sarı)'],
            ['key' => 'bg_color', 'value' => '#FFFFFF', 'type' => 'color', 'group' => 'design', 'label' => 'Arka Plan Rengi'],
            ['key' => 'surface_color', 'value' => '#F5F4F0', 'type' => 'color', 'group' => 'design', 'label' => 'Yardımcı Arka Plan'],
            ['key' => 'text_color', 'value' => '#222222', 'type' => 'color', 'group' => 'design', 'label' => 'Ana Metin Rengi'],

            // İletişim & Sabit Butonlar
            ['key' => 'phone', 'value' => '0500 000 00 00', 'type' => 'text', 'group' => 'contact', 'label' => 'Telefon Numarası (Demo - Güncelleyiniz)'],
            ['key' => 'whatsapp_number', 'value' => '905000000000', 'type' => 'text', 'group' => 'contact', 'label' => 'WhatsApp Numarası (Başında 90 ile, boşluksuz)'],
            ['key' => 'whatsapp_default_message', 'value' => 'Merhaba, Dörtyol Mermer hizmetleriniz hakkında bilgi ve fiyat teklifi almak istiyorum.', 'type' => 'textarea', 'group' => 'contact', 'label' => 'Varsayılan WhatsApp Mesajı'],
            ['key' => 'whatsapp_color', 'value' => '#25D366', 'type' => 'color', 'group' => 'contact', 'label' => 'WhatsApp Buton Rengi'],
            ['key' => 'phone_color', 'value' => '#C49A22', 'type' => 'color', 'group' => 'contact', 'label' => 'Telefon Buton Rengi'],
            ['key' => 'show_whatsapp_btn', 'value' => '1', 'type' => 'boolean', 'group' => 'contact', 'label' => 'Sabit WhatsApp Butonu Görünürlüğü'],
            ['key' => 'show_phone_btn', 'value' => '1', 'type' => 'boolean', 'group' => 'contact', 'label' => 'Sabit Telefon Butonu Görünürlüğü'],
            ['key' => 'email', 'value' => 'info@dortyolmermer.com', 'type' => 'text', 'group' => 'contact', 'label' => 'E-posta Adresi'],
            ['key' => 'address', 'value' => 'Sanayi Sitesi Civarı, Dörtyol / Hatay (Demo Adres - Admin panelinden güncelleyiniz)', 'type' => 'textarea', 'group' => 'contact', 'label' => 'İşletme Adresi'],
            ['key' => 'working_hours', 'value' => 'Pazartesi - Cumartesi: 08:30 - 18:30 | Pazar: Kapalı', 'type' => 'text', 'group' => 'contact', 'label' => 'Çalışma Saatleri'],
            ['key' => 'google_maps_url', 'value' => 'https://www.google.com/maps/search/?api=1&query=Dortyol,Hatay', 'type' => 'text', 'group' => 'contact', 'label' => 'Google Maps Bağlantısı'],
            ['key' => 'google_maps_embed', 'value' => 'https://www.google.com/maps?q=Dortyol,Hatay&output=embed', 'type' => 'text', 'group' => 'contact', 'label' => 'Google Maps Embed URL'],

            // Sosyal Medya
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/', 'type' => 'text', 'group' => 'social', 'label' => 'Instagram Bağlantısı'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/', 'type' => 'text', 'group' => 'social', 'label' => 'Facebook Bağlantısı'],
            ['key' => 'youtube_url', 'value' => '', 'type' => 'text', 'group' => 'social', 'label' => 'YouTube Bağlantısı'],

            // SEO & Entegrasyonlar
            ['key' => 'seo_title', 'value' => "Dörtyol Mermer | 1995'ten Bugüne Gelen Ustalık - Mermer & Granit", 'type' => 'text', 'group' => 'seo', 'label' => 'Varsayılan SEO Başlığı'],
            ['key' => 'seo_description', 'value' => 'Dörtyol ve Hatay genelinde 1995 yılından bu yana belgeli ustalıkla mutfak tezgahı, granit tezgah, mezar yapımı, mermer basamak ve denizlik uygulamaları.', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Varsayılan Meta Açıklama'],
            ['key' => 'seo_keywords', 'value' => 'Dörtyol Mermer, Dörtyol Mermerci, Dörtyol Mutfak Tezgahı, Dörtyol Mezar Yapımı, Dörtyol Granit Tezgah, Dörtyol Mermer Basamak, Dörtyol Mermer Denizlik, Hatay Mermer Uygulamaları', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Hedef Anahtar Kelimeler'],
            ['key' => 'google_analytics_id', 'value' => '', 'type' => 'text', 'group' => 'integrations', 'label' => 'Google Analytics 4 Ölçüm Kimliği (G-XXXXXXXX)'],
            ['key' => 'google_site_verification', 'value' => '', 'type' => 'text', 'group' => 'integrations', 'label' => 'Google Search Console Doğrulama Kodu'],
            ['key' => 'meta_pixel_id', 'value' => '', 'type' => 'text', 'group' => 'integrations', 'label' => 'Meta Pixel ID'],

            // KVKK & Güvenlik
            ['key' => 'kvkk_text', 'value' => '6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) kapsamında; adınız, telefon numaranız ve proje talebinize ilişkin bilgileriniz yalnızca tarafınıza fiyat teklifi hazırlanması, keşif randevusu oluşturulması ve iletişim sağlanması amacıyla Dörtyol Mermer tarafından işlenmektedir.', 'type' => 'textarea', 'group' => 'legal', 'label' => 'KVKK Aydınlatma Metni'],

            // Menü Yönetimi
            ['key' => 'header_menu', 'value' => json_encode([
                ['label' => 'Ana Sayfa', 'url' => '/'],
                ['label' => 'Kurumsal', 'url' => '/kurumsal'],
                ['label' => 'Hizmetlerimiz', 'url' => '/hizmetlerimiz'],
                ['label' => 'Taş Kataloğu', 'url' => '/katalog'],
                ['label' => 'Yapay Zekâ ile Tasarla', 'url' => '/yapay-zeka-ile-tasarla'],
                ['label' => 'Projelerimiz', 'url' => '/projelerimiz'],
                ['label' => 'Blog', 'url' => '/blog'],
                ['label' => 'İletişim', 'url' => '/iletisim'],
            ], JSON_UNESCAPED_UNICODE), 'type' => 'json', 'group' => 'menu', 'label' => 'Üst Menü Öğeleri'],
        ];

        foreach ($settings as $s) {
            SiteSetting::updateOrCreate(['key' => $s['key']], $s);
        }
        foreach (\App\Support\LocalSeoDefaults::settings() as $s) {
            SiteSetting::updateOrCreate(['key' => $s['key']], $s);
        }

        // 3. Ana Sayfa & Kurumsal Sayfa Bölümleri
        $sections = [
            [
                'page' => 'home', 'section_key' => 'hero', 'sort_order' => 1, 'is_visible' => true,
                'title' => \App\Support\LocalSeoDefaults::HERO_TITLE,
                'subtitle' => \App\Support\LocalSeoDefaults::HERO_SUBTITLE,
                'content' => \App\Support\LocalSeoDefaults::HERO_CONTENT,
                'image' => '/images/demo/hero-marble.png',
                'settings' => ['badge' => 'Kuruluş 1995 • Belgeli Ustalık', 'cta_primary' => 'Hizmetlerimizi Keşfedin', 'cta_secondary' => 'Ücretsiz Teklif Al'],
            ],
            [
                'page' => 'home', 'section_key' => 'heritage', 'sort_order' => 2, 'is_visible' => true,
                'title' => '30 Yılı Aşkın Tecrübe, Bizzat Üretim ve Belgeli Ustalık',
                'subtitle' => 'KÖKLÜ İŞÇİLİK',
                'content' => '1995 yılında Dörtyol’da temelleri atılan atölyemiz, aracı olmadan doğrudan ölçü alımından kesim ve montaja kadar tüm süreci kendi usta kadrosuyla yönetir.',
                'image' => '/images/demo/about-workshop.png',
                'settings' => [
                    'items' => [
                        ['value' => '1995', 'label' => 'Kuruluş Yılı'],
                        ['value' => '30+ Yıl', 'label' => 'Sektör Tecrübesi'],
                        ['value' => 'Belgeli', 'label' => 'Ustalık & Usta Öğreticilik'],
                        ['value' => '%100', 'label' => 'Bizzat Atölye Üretimi'],
                    ],
                ],
            ],
            [
                'page' => 'home', 'section_key' => 'services', 'sort_order' => 3, 'is_visible' => true,
                'title' => 'Uzmanlık Alanlarımız ve Hizmetlerimiz',
                'subtitle' => 'HİZMET KATEGORİLERİ',
                'content' => 'Doğal taşın estetiğini ve dayanıklılığını yaşam alanlarınıza, yapılarınıza ve anıtsal projelerinize taşıyoruz.',
            ],
            [
                'page' => 'home', 'section_key' => 'featured_stones', 'sort_order' => 4, 'is_visible' => true,
                'title' => 'Öne Çıkan Mermer ve Granit Çeşitleri',
                'subtitle' => 'TAŞ VE ÜRÜN KATALOĞU',
                'content' => 'Atölyemizde özenle seçilen birinci sınıf yerli ve ithal mermer, granit ve kuvars plakalar.',
            ],
            [
                'page' => 'home', 'section_key' => 'projects', 'sort_order' => 5, 'is_visible' => true,
                'title' => 'Tamamlanan Seçkin Projeler',
                'subtitle' => 'REFERANS UYGULAMALAR (ÖRNEK DEMO)',
                'content' => 'Dörtyol ve Hatay bölgesinde gerçekleştirdiğimiz örnek uygulama kategorilerimiz.',
            ],
            [
                'page' => 'home', 'section_key' => 'why_us', 'sort_order' => 6, 'is_visible' => true,
                'title' => 'Neden Dörtyol Mermer?',
                'subtitle' => 'DEĞERLERİMİZ',
                'content' => 'İşinizi söz verilen tarihte, milimetrik ölçü hassasiyeti ve şeffaf fiyatlandırma ile teslim ediyoruz.',
                'settings' => [
                    'reasons' => [
                        ['title' => 'Belgeli Ustalık & Usta Öğreticilik', 'desc' => 'Mesleki yeterlilik, ustalık ve usta öğreticilik belgelerine sahip deneyimli kadro.'],
                        ['title' => 'Doğrudan Atölyeden Üretim', 'desc' => 'Fason veya aracı yok; taş seçiminden kesime, ciladan montaja kadar tek elden kontrol.'],
                        ['title' => 'Yerinde Keşif ve Milimetrik Ölçü', 'desc' => 'Lazer ve şablon ölçüm yöntemleriyle sıfır hata paylı tezgah, basamak ve denizlik kesimi.'],
                        ['title' => 'Dayanıklı İşçilik ve Güven', 'desc' => '1995’ten bu yana bölge halkının güvendiği esnaf anlayışı ve satış sonrası destek.'],
                    ],
                ],
            ],
            [
                'page' => 'home', 'section_key' => 'certificates', 'sort_order' => 7, 'is_visible' => true,
                'title' => 'Ustalık Belgeleri ve Sertifikalarımız',
                'subtitle' => 'RESMİ YETKİNLİK',
                'content' => 'Mesleki eğitim ve zanaat geleneğimizi belgeleyen resmi ustalık ve usta öğreticilik sertifikalarımız.',
            ],
            [
                'page' => 'home', 'section_key' => 'reviews', 'sort_order' => 8, 'is_visible' => true,
                'title' => 'Müşteri Görüşleri',
                'subtitle' => 'MEMNUNİYET',
                'content' => 'Örnek demo müşteri yorumlarıdır; gerçek müşteri geri bildirimlerinizi admin panelinden ekleyip onaylayabilirsiniz.',
            ],
            [
                'page' => 'home', 'section_key' => 'faqs', 'sort_order' => 9, 'is_visible' => true,
                'title' => 'Sıkça Sorulan Sorular',
                'subtitle' => 'MERAK EDİLENLER',
                'content' => 'Ölçü alma, taş seçimi, montaj süresi ve bakım hakkında en çok sorulan sorular.',
            ],
            [
                'page' => 'home', 'section_key' => 'cta_quote', 'sort_order' => 10, 'is_visible' => true,
                'title' => 'Projeniz İçin Yerinde Keşif ve Teklif Alın',
                'subtitle' => 'HIZLI İLETİŞİM',
                'content' => 'Mutfak tezgahı, mezar yapımı, basamak veya özel kesim talepleriniz için hemen ölçü ve fiyat teklifi oluşturun.',
            ],
            // Kurumsal Sayfa Bölümleri
            [
                'page' => 'about', 'section_key' => 'story', 'sort_order' => 1, 'is_visible' => true,
                'title' => "1995'ten Bugüne Mermer ve Granit Zanaatı",
                'subtitle' => 'KURUMSAL HİKAYEMİZ',
                'content' => "Dörtyol Mermer olarak 1995 yılından bu yana doğal taşın zarafetini ve sağlamlığını yaşam alanlarına taşıyoruz. Çıraklıktan ustalığa ve usta öğreticiliğe uzanan mesleki yolculuğumuzda, her projeye aynı özenle yaklaşmayı ilke edindik.\n\nAtölyemizde modern kesim ve pah makinelerini geleneksel el işçiliği tecrübesiyle birleştiriyor; mutfak ve banyo tezgahlarından anıtsal mezar yapılarına, merdiven basamaklarından cami ve mimari taş uygulamalarına kadar geniş bir alanda bizzat üretim ve montaj yapıyoruz.",
                'image' => '/images/demo/about-workshop.png',
            ],
            [
                'page' => 'about', 'section_key' => 'values', 'sort_order' => 2, 'is_visible' => true,
                'title' => 'Misyonumuz ve Temel İlkelerimiz',
                'subtitle' => 'KALİTE ANLAYIŞIMIZ',
                'content' => "Doğru taşın doğru alanda kullanılması, su ve ısı yalıtımı detaylarının eksiksiz uygulanması ve söz verilen teslim tarihine sadık kalınması işletmemizin değişmez kurallarıdır.",
            ],
        ];

        foreach ($sections as $sec) {
            PageSection::updateOrCreate(
                ['page' => $sec['page'], 'section_key' => $sec['section_key']],
                $sec
            );
        }

        // 4. 17 Hizmet Kategorisi (Tam Liste)
        $servicesData = [
            [
                'name' => 'Mutfak Tezgahları',
                'slug' => 'mutfak-tezgahlari',
                'short_description' => 'Isıya, çizilmeye ve günlük kullanıma dayanıklı, evinize özel ölçüde üretilen şık mermer ve kuvars mutfak tezgahları.',
                'description' => "Mutfak, evin en yoğun kullanılan alanıdır. Dörtyol Mermer olarak mutfağınızın ölçüsünü bizzat yerinde alıyor, evye ve ocak kesimlerini CNC hassasiyetiyle hazırlıyor, damlalık ve süpürgelik detaylarını kusursuz şekilde monte ediyoruz.\n\nBelenco, Çimstone ve doğal mermer alternatifleriyle hem klasik hem modern mutfaklara uzun ömürlü çözümler sunuyoruz.",
                'image' => '/images/demo/hero-marble.png',
                'is_featured' => true,
            ],
            [
                'name' => 'Granit Tezgahlar',
                'slug' => 'granit-tezgahlar',
                'short_description' => 'Yüksek sertlik derecesi, leke tutmayan yüzeyi ve doğal dokusuyla ömürlük granit tezgah uygulamaları.',
                'description' => "Doğal granit, yüksek ısıya ve darbelere karşı en dirençli taş türüdür. Star Galaxy, Nero Zimbabwe, Absolute Black ve Verde Guatemala gibi seçkin granit plakalarla mutfak, ada tezgah ve banko uygulamaları gerçekleştiriyoruz.",
                'image' => '/images/demo/service-granite.png',
                'is_featured' => true,
            ],
            [
                'name' => 'Mezar ve Mezar Taşı Yapımı',
                'slug' => 'mezar-ve-mezar-tasi-yapimi',
                'short_description' => 'Marmara, Afyon ve granit taşlardan tek kişilik, çift kişilik ve aile kabristanı mezar yapımı.',
                'description' => "1995'ten bu yana Dörtyol ve çevresinde saygı ve titizlikle mezar yapımı hizmeti sunuyoruz. Zemin betonundan iç dolguya, gönye birleşimlerinden baş taşı yazı ve porselen fotoğraf uygulamasına kadar sağlam ve estetik kabir yapıları inşa ediyoruz.",
                'image' => '/images/demo/service-tomb.png',
                'is_featured' => true,
            ],
            [
                'name' => 'Mezar Yenileme Uygulamaları',
                'slug' => 'mezar-yenileme-uygulamalari',
                'short_description' => 'Zamanla yıpranan, çöken veya yazıları silinen mezarların onarımı, temizliği ve baş taşı yenileme hizmetleri.',
                'description' => "Eski mezarların çökmüş zeminlerinin sağlamlaştırılması, kırılan veya sararan mermerlerin silim-cila ile yenilenmesi, okunmayan baş taşı yazılarının yeniden boyanması veya granit baş taşıyla değiştirilmesi işlemlerini özenle yapıyoruz.",
                'image' => '/images/demo/service-tomb-restore.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Mermer Denizlikler',
                'slug' => 'mermer-denizlikler',
                'short_description' => 'Dış hava koşullarına dayanıklı, damlalık oluklu iç ve dış pencere mermer denizlik uygulamaları.',
                'description' => "Pencere altlarında su yalıtımını sağlayan ve yapı cephesine değer katan mermer denizlikleri, projenize uygun kalınlık ve pah işçiliğiyle üretip monte ediyoruz.",
                'image' => '/images/demo/service-sill.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Mermer Basamaklar',
                'slug' => 'mermer-basamaklar',
                'short_description' => 'Apartman, villa, iş yeri ve bahçe merdivenleri için kaymaz bantlı veya kumlamalı mermer ve granit basamaklar.',
                'description' => "Yoğun yaya trafiğine uygun 3 cm rıht ve basamak kesimleri, yarım balıksırtı veya düz pah kenar işlemleri ve isteğe bağlı kaydırmaz bant/yakma yüzey uygulamaları ile güvenli ve şık merdivenler oluşturuyoruz.",
                'image' => '/images/demo/service-stairs.png',
                'is_featured' => true,
            ],
            [
                'name' => 'Banyo Tezgahları',
                'slug' => 'banyo-tezgahlari',
                'short_description' => 'Neme dayanıklı, çanak veya tezgah altı lavaboya uyumlu estetik banyo mermer ve granit tezgahları.',
                'description' => "Banyonuzun ölçülerine özel tasarlanan hilton lavabo tezgahları, niş kaplamaları ve duş eşikleri ile ıslak hacimlerde hem hijyenik hem de lüks bir görünüm sağlıyoruz.",
                'image' => '/images/demo/service-bathroom.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Zemin Döşemeleri',
                'slug' => 'zemin-dosemeleri',
                'short_description' => 'Konut, otel, mağaza ve ofisler için bookmatch ve klasik mermer zemin döşeme uygulamaları.',
                'description' => "Geniş ebatlı mermer plakalar ve doğal taş karolarla derzsiz veya ince derzli zemin döşemeleri uyguluyor, uygulama sonrası profesyonel silim ve cila ile ayna parlaklığı kazandırıyoruz.",
                'image' => '/images/demo/service-floor.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Duvar Kaplamaları',
                'slug' => 'duvar-kaplamalari',
                'short_description' => 'TV ünitesi arkası, antre, lobi ve salon duvarları için simetrik damarlı (bookmatch) mermer kaplamalar.',
                'description' => "Mekana prestij katan doğal taş duvar kaplamaları ve TV ünite arkası uygulamalarında, plaka damar devamlılığını (bookmatch) koruyarak sanatsal sonuçlar elde ediyoruz.",
                'image' => '/images/demo/service-wall.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Dış Cephe Kaplamaları',
                'slug' => 'dis-cephe-kaplamalari',
                'short_description' => 'Mekanik veya yapıştırma sistemle uygulanan iklim koşullarına dirençli granit, traverten ve andezit cephe kaplamaları.',
                'description' => "Bina girişleri, bahçe duvarları ve kurumsal cepheler için donmaya, güneşe ve neme dayanıklı doğal taş dış cephe kaplama çözümleri sunuyoruz.",
                'image' => '/images/demo/service-facade.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Kapı Eşikleri',
                'slug' => 'kapi-esikleri',
                'short_description' => 'İç mekan, balkon ve bina giriş kapıları için özel ölçü pahlı mermer ve granit eşikler.',
                'description' => "Zemin geçişlerini düzenleyen, sudan ve darbeden etkilenmeyen ölçülü kapı eşiklerini hızlı kesim ve temiz montajla teslim ediyoruz.",
                'image' => '/images/demo/service-threshold.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Mermer Masa ve Sehpalar',
                'slug' => 'mermer-masa-ve-sehpalar',
                'short_description' => 'Yemek masası, orta sehpa, yan sehpa ve dresuarlar için özel kesim doğal mermer tablalar.',
                'description' => "İstediğiniz ölçü, form (yuvarlak, oval, dikdörtgen) ve kenar profilinde (balıksırtı, bizoteli, düz pah) üretilen doğal taş masa ve sehpa tablaları.",
                'image' => '/images/demo/service-table.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Şömine Kaplamaları',
                'slug' => 'somine-kaplamalari',
                'short_description' => 'Yüksek ısıya dayanıklı, mekana mimari odak noktası kazandıran mermer ve granit şömine giydirmeleri.',
                'description' => "Klasik oymalı veya modern minimalist hatlara sahip şömine hazneleri için ısı genleşmesine uygun özel mermer kaplama uygulamaları.",
                'image' => '/images/demo/service-fireplace.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Dekoratif Mermer Ürünleri',
                'slug' => 'dekoratif-mermer-urunleri',
                'short_description' => 'Mermer sunumluklar, kurnalar, saksılar, süpürgelikler ve özel tasarım iç mekan aksesuarları.',
                'description' => "Doğal taş bloklardan ve seçkin plakalardan atölyemizde ürettiğimiz hamam kurnaları, oyma lavabolar ve dekoratif taş objeler.",
                'image' => '/images/demo/service-decor.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Cami ve Mimari Mermer Uygulamaları',
                'slug' => 'cami-ve-mimari-mermer-uygulamalari',
                'short_description' => 'Mihrap, minber, kürsü, şadırvan, avlu döşemesi ve sütun kaplama işlerinde geleneksel taş ustalığı.',
                'description' => "İbadethane ve kamu yapıları için mihrap, minber, vaaz kürsüsü, abdesthane ve şadırvan uygulamalarını geleneksel mimari estetiğe uygun şekilde gerçekleştiriyoruz.",
                'image' => '/images/demo/service-mosque.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Özel Ölçü Mermer Kesimi',
                'slug' => 'ozel-olcu-mermer-kesimi',
                'short_description' => 'Atölyemizde projelerinize, ustalarınıza ve bireysel ihtiyaçlarınıza yönelik milimetrik plaka ve parça kesimi.',
                'description' => "45 derece gönye kesim, pah açma, evye deliği açma, su jeti veya köprü kesim makinesi ile özel ebatlandırma hizmetleri.",
                'image' => '/images/demo/about-workshop.png',
                'is_featured' => false,
            ],
            [
                'name' => 'Mermer Bakım, Cilalama ve Restorasyon',
                'slug' => 'mermer-bakim-cilalama-ve-restorasyon',
                'short_description' => 'Matlaşmış veya çizilmiş mermer yüzeylerin elmas pedlerle silinmesi, parlatılması ve koruyucu emprenye uygulaması.',
                'description' => "Eski veya lekelenmiş mermer tezgah, zemin ve basamakların profesyonel makinelerle silinip ilk günkü parlaklığına kavuşturulması ve leke koruyucu izolasyon işlemleri.",
                'image' => '/images/demo/service-restore.png',
                'is_featured' => false,
            ],
        ];

        $serviceModels = [];
        foreach ($servicesData as $idx => $sData) {
            $sData['sort_order'] = $idx + 1;
            $sData['is_active'] = true;
            $sData['gallery'] = [$sData['image']];
            $sData['meta_title'] = $sData['name'] . ' | Dörtyol Mermer';
            $sData['meta_description'] = $sData['short_description'];
            $serviceModels[$sData['slug']] = Service::updateOrCreate(['slug' => $sData['slug']], $sData);
        }

        // 5. Ürün Kategorileri ve Taş Kataloğu
        $catMarble = ProductCategory::updateOrCreate(['slug' => 'mermer'], ['name' => 'Doğal Mermerler', 'sort_order' => 1, 'is_active' => true]);
        $catGranite = ProductCategory::updateOrCreate(['slug' => 'granit'], ['name' => 'Granit Çeşitleri', 'sort_order' => 2, 'is_active' => true]);
        $catQuartz = ProductCategory::updateOrCreate(['slug' => 'kuvars-cimstone'], ['name' => 'Kuvars & Çimstone', 'sort_order' => 3, 'is_active' => true]);
        $catTravertine = ProductCategory::updateOrCreate(['slug' => 'traverten'], ['name' => 'Traverten & Dış Mekan', 'sort_order' => 4, 'is_active' => true]);

        $productsData = [
            [
                'name' => 'Marmara Beyazı (Çizgili)', 'product_code' => 'DM-MRM-001', 'category_id' => $catMarble->id,
                'stone_type' => 'Mermer', 'color' => 'Beyaz / Gri Çizgili', 'surface' => 'Cilalı (Parlak)',
                'thickness' => '2 cm / 3 cm', 'dimensions' => 'Özel Plaka & Ebatlı', 'origin' => 'Türkiye (Marmara Adası)',
                'usage_areas' => ['Mezar Yapımı', 'Banyo & Hamam', 'Basamak', 'Denizlik', 'Zemin'],
                'images' => ['/images/demo/stone-marmara.png'],
                'description' => 'Antibakteriyel yapısı ve doğal gri paralel damarlarıyla özellikle hamam, mezar yapımı ve klasik iç mekan döşemelerinde tercih edilen köklü Türk mermeri.',
                'price' => null, 'is_price_visible' => false, 'stock_status' => 'in_stock', 'stock_quantity' => 45, 'is_featured' => true,
            ],
            [
                'name' => 'Afyon Şeker Mermer', 'product_code' => 'DM-MRM-002', 'category_id' => $catMarble->id,
                'stone_type' => 'Mermer', 'color' => 'Beyaz / Altın Damarlı', 'surface' => 'Cilalı (Parlak)',
                'thickness' => '2 cm / 3 cm', 'dimensions' => 'Plaka (280x170 cm)', 'origin' => 'Türkiye (Afyon)',
                'usage_areas' => ['Mutfak Tezgahı', 'Duvar Kaplama', 'Basamak', 'Şömine'],
                'images' => ['/images/demo/stone-afyon.png'],
                'description' => 'Sıcak altın ve bal tonlu ince damarlarıyla mekana ferahlık ve lüks katan, yüksek cila tutma özelliğine sahip seçkin beyaz mermer.',
                'price' => null, 'is_price_visible' => false, 'stock_status' => 'in_stock', 'stock_quantity' => 30, 'is_featured' => true,
            ],
            [
                'name' => 'Muğla Leylak (Milas Lilac)', 'product_code' => 'DM-MRM-003', 'category_id' => $catMarble->id,
                'stone_type' => 'Mermer', 'color' => 'Beyaz / Mor-Siyah Damarlı', 'surface' => 'Cilalı / Honlu',
                'thickness' => '2 cm / 3 cm', 'dimensions' => 'Plaka (260x160 cm)', 'origin' => 'Türkiye (Muğla)',
                'usage_areas' => ['TV Ünitesi Arkası', 'Masa & Sehpa', 'Banyo Tezgahı', 'Bookmatch Duvar'],
                'images' => ['/images/demo/stone-lilac.png'],
                'description' => 'Kar beyazı zemin üzerinde belirgin koyu damarlarıyla bookmatch duvar ve masa tasarımlarının vazgeçilmez doğal taşı.',
                'price' => null, 'is_price_visible' => false, 'stock_status' => 'in_stock', 'stock_quantity' => 18, 'is_featured' => true,
            ],
            [
                'name' => 'Burdur Bej (Crema Bella)', 'product_code' => 'DM-MRM-004', 'category_id' => $catMarble->id,
                'stone_type' => 'Mermer', 'color' => 'Krem / Bej', 'surface' => 'Cilalı (Parlak)',
                'thickness' => '2 cm / 3 cm', 'dimensions' => '30x60 / Plaka', 'origin' => 'Türkiye (Burdur)',
                'usage_areas' => ['Basamak', 'Zemin Döşeme', 'Denizlik', 'Cami Uygulamaları'],
                'images' => ['/images/demo/stone-beige.png'],
                'description' => 'Sıcak krem tonları ve homojen yapısıyla merdiven basamakları, geniş zemin döşemeleri ve denizlikler için ideal.',
                'price' => null, 'is_price_visible' => false, 'stock_status' => 'in_stock', 'stock_quantity' => 60, 'is_featured' => false,
            ],
            [
                'name' => 'Star Galaxy Granit', 'product_code' => 'DM-GRN-001', 'category_id' => $catGranite->id,
                'stone_type' => 'Granit', 'color' => 'Siyah / Altın Simli', 'surface' => 'Cilalı (Parlak)',
                'thickness' => '2 cm / 3 cm', 'dimensions' => 'Plaka (300x180 cm)', 'origin' => 'Hindistan',
                'usage_areas' => ['Mutfak Tezgahı', 'Banyo Tezgahı', 'Mezar Taşı', 'Banko'],
                'images' => ['/images/demo/stone-stargalaxy.png'],
                'description' => 'Koyu siyah zemin üzerindeki doğal bronz/altın ışıltılarıyla mutfak tezgahlarının ve lüks mezar baş taşlarının en çok tercih edilen graniti.',
                'price' => null, 'is_price_visible' => false, 'stock_status' => 'in_stock', 'stock_quantity' => 28, 'is_featured' => true,
            ],
            [
                'name' => 'Absolute Black (Nero Zimbabwe)', 'product_code' => 'DM-GRN-002', 'category_id' => $catGranite->id,
                'stone_type' => 'Granit', 'color' => 'Siyah', 'surface' => 'Cilalı / Yakmalı',
                'thickness' => '2 cm / 3 cm', 'dimensions' => 'Plaka (300x185 cm)', 'origin' => 'Zimbabve / Hindistan',
                'usage_areas' => ['Mutfak Tezgahı', 'Mezar Yapımı', 'Dış Cephe', 'Basamak'],
                'images' => ['/images/demo/service-granite.png'],
                'description' => 'Saf siyah dokusu, yüksek yoğunluğu ve leke tutmayan yüzeyiyle modern mutfaklar ve anıtsal mezarlar için en dayanıklı granit.',
                'price' => null, 'is_price_visible' => false, 'stock_status' => 'in_stock', 'stock_quantity' => 22, 'is_featured' => true,
            ],
            [
                'name' => 'Aksaray Yaylak Granit', 'product_code' => 'DM-GRN-003', 'category_id' => $catGranite->id,
                'stone_type' => 'Granit', 'color' => 'Gri / Kırçıllı', 'surface' => 'Cilalı / Kumlamalı',
                'thickness' => '2 cm / 3 cm', 'dimensions' => 'Özel Kesim', 'origin' => 'Türkiye (Aksaray)',
                'usage_areas' => ['Dış Mekan Basamak', 'Denizlik', 'Dış Cephe', 'Zemin'],
                'images' => ['/images/demo/stone-graygranite.png'],
                'description' => 'Yerli üretim yüksek mukavemetli gri granit; donmaya ve aşınmaya karşı maksimum dayanıklılık sunar.',
                'price' => null, 'is_price_visible' => false, 'stock_status' => 'in_stock', 'stock_quantity' => 50, 'is_featured' => false,
            ],
            [
                'name' => 'Calacatta Gold Kuvars (Belenco/Çimstone)', 'product_code' => 'DM-KVR-001', 'category_id' => $catQuartz->id,
                'stone_type' => 'Kuvars', 'color' => 'Beyaz / Altın Damarlı', 'surface' => 'Parlak',
                'thickness' => '2 cm / 3 cm', 'dimensions' => 'Plaka (320x160 cm)', 'origin' => 'Türkiye',
                'usage_areas' => ['Mutfak Tezgahı', 'Ada Tezgah', 'Banyo Tezgahı'],
                'images' => ['/images/demo/hero-marble.png'],
                'description' => 'Gözeneksiz hijyenik yüzeyi ve altın damarlı Calacatta estetiğiyle leke tutmayan modern mutfak tezgahı plakası.',
                'price' => null, 'is_price_visible' => false, 'stock_status' => 'in_stock', 'stock_quantity' => 16, 'is_featured' => true,
            ],
            [
                'name' => 'Denizli Klasik Traverten', 'product_code' => 'DM-TRV-001', 'category_id' => $catTravertine->id,
                'stone_type' => 'Traverten', 'color' => 'Bej / Açık Kahve', 'surface' => 'Dolgulu Honlu / Eskitme',
                'thickness' => '2 cm / 3 cm', 'dimensions' => '30x60 / Fransız Desen', 'origin' => 'Türkiye (Denizli)',
                'usage_areas' => ['Dış Cephe', 'Bahçe & Havuz Kenarı', 'Şömine', 'Duvar'],
                'images' => ['/images/demo/stone-travertine.png'],
                'description' => 'Doğal sıcak dokusu ve kaydırmaz yüzeyiyle dış cepheler, bahçe merdivenleri ve teraslar için uzun ömürlü doğal taş.',
                'price' => null, 'is_price_visible' => false, 'stock_status' => 'low_stock', 'stock_quantity' => 8, 'is_featured' => false,
            ],
        ];

        foreach ($productsData as $pData) {
            $slug = Str::slug($pData['name']);
            $pData['slug'] = $slug;
            $pData['is_active'] = true;
            $pData['meta_title'] = $pData['name'] . ' | Dörtyol Mermer Taş Kataloğu';
            $pData['meta_description'] = $pData['description'];
            $product = Product::updateOrCreate(['product_code' => $pData['product_code']], $pData);

            // Örnek hizmet ilişkileri
            $attachIds = [];
            if ($pData['stone_type'] === 'Granit') {
                $attachIds[] = $serviceModels['granit-tezgahlar']->id ?? null;
                $attachIds[] = $serviceModels['mutfak-tezgahlari']->id ?? null;
                $attachIds[] = $serviceModels['mezar-ve-mezar-tasi-yapimi']->id ?? null;
            } elseif ($pData['stone_type'] === 'Mermer') {
                $attachIds[] = $serviceModels['mermer-basamaklar']->id ?? null;
                $attachIds[] = $serviceModels['mermer-denizlikler']->id ?? null;
                $attachIds[] = $serviceModels['banyo-tezgahlari']->id ?? null;
                $attachIds[] = $serviceModels['mezar-ve-mezar-tasi-yapimi']->id ?? null;
            } else {
                $attachIds[] = $serviceModels['mutfak-tezgahlari']->id ?? null;
            }
            $product->services()->sync(array_filter($attachIds));
        }

        // 6. Demo Projeler
        $projectsData = [
            [
                'name' => 'Modern Villa Mutfak & Ada Tezgah Uygulaması (Demo)',
                'slug' => 'modern-villa-mutfak-ada-tezgah-demo',
                'service_id' => $serviceModels['mutfak-tezgahlari']->id,
                'location' => 'Dörtyol / Hatay',
                'year' => 2025,
                'client' => 'Özel Konut Projesi (Örnek)',
                'description' => 'Calacatta desenli kuvars tezgah, gizli evye montajı ve tezgah arası tek parça duvar kaplama uygulaması.',
                'cover_image' => '/images/demo/hero-marble.png',
                'images' => ['/images/demo/hero-marble.png', '/images/demo/service-granite.png'],
                'is_featured' => true,
            ],
            [
                'name' => 'Dubleks Villa Mermer Merdiven ve Lobi Döşemesi (Demo)',
                'slug' => 'dubleks-villa-mermer-merdiven-demo',
                'service_id' => $serviceModels['mermer-basamaklar']->id,
                'location' => 'Payas / Hatay',
                'year' => 2025,
                'client' => 'Konut Projesi (Örnek)',
                'description' => '3 cm Afyon ve Burdur bej mermerden özel pah işçilikli basamak ve rıht uygulaması.',
                'cover_image' => '/images/demo/service-stairs.png',
                'images' => ['/images/demo/service-stairs.png'],
                'is_featured' => true,
            ],
            [
                'name' => 'Aile Kabristanı Granit & Marmara Mezar Uygulaması (Demo)',
                'slug' => 'aile-kabristani-mezar-uygulamasi-demo',
                'service_id' => $serviceModels['mezar-ve-mezar-tasi-yapimi']->id,
                'location' => 'Dörtyol Asri Mezarlığı (Örnek)',
                'year' => 2024,
                'client' => 'Özel Talep (Örnek)',
                'description' => 'Çift katlı Marmara mermeri gövde, Star Galaxy granit baş taşı ve lazer kazıma hat yazısı uygulaması.',
                'cover_image' => '/images/demo/service-tomb.png',
                'images' => ['/images/demo/service-tomb.png'],
                'is_featured' => true,
            ],
            [
                'name' => 'Siyah Granit Mutfak Tezgahı ve Süpürgelik (Demo)',
                'slug' => 'siyah-granit-mutfak-tezgahi-demo',
                'service_id' => $serviceModels['granit-tezgahlar']->id,
                'location' => 'Erzin / Hatay',
                'year' => 2025,
                'client' => 'Özel Konut (Örnek)',
                'description' => 'Absolute Black granit tezgah ve 45 derece gönye birleşimli alınlık işçiliği.',
                'cover_image' => '/images/demo/service-granite.png',
                'images' => ['/images/demo/service-granite.png'],
                'is_featured' => false,
            ],
        ];

        foreach ($projectsData as $idx => $prData) {
            $prData['sort_order'] = $idx + 1;
            $prData['is_active'] = true;
            $prData['meta_title'] = $prData['name'] . ' | Dörtyol Mermer';
            $prData['meta_description'] = $prData['description'];
            Project::updateOrCreate(['slug' => $prData['slug']], $prData);
        }

        // 7. Blog Kategorileri ve Yazıları
        $blogCatGuide = BlogCategory::updateOrCreate(['slug' => 'rehber'], ['name' => 'Taş Seçim Rehberi', 'is_active' => true]);
        $blogCatCare = BlogCategory::updateOrCreate(['slug' => 'bakim'], ['name' => 'Bakım ve Restorasyon', 'is_active' => true]);

        $posts = [
            [
                'title' => 'Mutfak Tezgahında Granit mi, Kuvars (Çimstone/Belenco) mu Tercih Edilmeli?',
                'slug' => 'mutfak-tezgahinda-granit-mi-kuvars-mi',
                'category_id' => $blogCatGuide->id,
                'author_id' => $owner->id,
                'excerpt' => 'Mutfak tezgahı seçerken ısı dayanımı, leke direnci ve estetik beklentinize göre doğru taşı seçmenin püf noktaları.',
                'content' => "Mutfak yenilerken veya yeni ev kurarken en önemli kararlardan biri tezgah seçimidir.\n\n**Granit Tezgahların Avantajları:** Doğal bir taş olan granit, yüksek ısıya doğrudan dayanıklıdır. Sıcak tencere ve tavalara karşı ekstra direnç gösterir.\n\n**Kuvars (Belenco/Çimstone) Tezgahların Avantajları:** %90’ın üzerinde doğal kuvars mineralinden üretilen plakalar gözeneksizdir, sıvı emmez ve limon/kahve gibi lekelere karşı yüksek koruma sağlar.\n\nDörtyol Mermer atölyemizde her iki taş grubunun gerçek plakalarını yakından inceleyebilir, mutfağınıza en uygun kalınlık ve kenar profiline birlikte karar verebilirsiniz.",
                'image' => '/images/demo/hero-marble.png',
                'status' => 'published',
                'published_at' => now()->subDays(12),
                'meta_title' => 'Mutfak Tezgahında Granit mi Kuvars mı? | Dörtyol Mermer',
                'meta_description' => 'Dörtyol mutfak tezgahı seçimi için granit ve kuvars taşlarının karşılaştırması.',
            ],
            [
                'title' => 'Mezar Yapımında Taş Seçimi ve Zemin Sağlamlığının Önemi',
                'slug' => 'mezar-yapiminda-tas-secimi-ve-zemin-saglamligi',
                'category_id' => $blogCatGuide->id,
                'author_id' => $owner->id,
                'excerpt' => 'Uzun yıllar çökmeyen, solmayan ve yazıları silinmeyen mezar yapımı için dikkat edilmesi gereken teknik detaylar.',
                'content' => "Kalıcı bir kabir yapısı için sadece üst mermerin kalınlığı değil, temel betonunun derinliği ve demir donatısı da hayati önem taşır.\n\n1. **Temel ve Hatıl Betonu:** Toprak oturmasına karşı donatılı temel atılmalıdır.\n2. **Taş Kalitesi:** Marmara mermeri ve Absolute Black / Star Galaxy granitler iklim şartlarına en yüksek dayanımı gösterir.\n3. **Gövde Bağlantıları:** Köşe birleşimleri paslanmaz ankraj ve mermer yapıştırıcısı ile sabitlenmelidir.",
                'image' => '/images/demo/service-tomb.png',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'meta_title' => 'Dörtyol Mezar Yapımı ve Taş Seçimi Rehberi | Dörtyol Mermer',
                'meta_description' => 'Mezar yapımında doğru mermer ve granit seçimi ile temel sağlamlığının önemi.',
            ],
            [
                'title' => 'Mermer Yüzeylerde Parlaklık Nasıl Korunur? Silim ve Cilalama İpuçları',
                'slug' => 'mermer-yuzeylerde-parlaklik-nasil-korunur',
                'category_id' => $blogCatCare->id,
                'author_id' => $owner->id,
                'excerpt' => 'Doğal mermer tezgah, basamak ve zeminlerin ilk günkü parlaklığını korumak için yapılması ve kaçınılması gerekenler.',
                'content' => "Doğal mermer kalsiyum karbonat bazlı bir taş olduğu için asidik temizleyicilere (tuz ruhu, kireç çözücü, çamaşır suyu) karşı hassastır.\n\nGünlük temizlikte pH nötr arap sabunu veya taş temizleyiciler kullanılmalıdır. Yıllar içinde matlaşan zemin ve tezgahlar ise elmas silim ve kristalize cila işlemi ile yeniden ayna parlaklığına kavuşturulabilir.",
                'image' => '/images/demo/service-stairs.png',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'meta_title' => 'Mermer Bakım ve Cilalama Rehberi | Dörtyol Mermer',
                'meta_description' => 'Mermer yüzeylerin temizliği, leke koruması ve profesyonel silim cilalama yöntemleri.',
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }

        // 8. Demo Yorumlar (Açıkça Demo olarak belirtilmiştir)
        $reviews = [
            ['name' => 'Örnek Müşteri (Demo)', 'service' => 'Mutfak Tezgahları', 'location' => 'Dörtyol', 'rating' => 5, 'content' => 'Örnek demo müşteri yorumudur. Gerçek müşteri değerlendirmelerinizi admin panelinden ekleyip onaylayabilirsiniz.', 'is_approved' => true, 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'Örnek Müşteri 2 (Demo)', 'service' => 'Mezar ve Mezar Taşı Yapımı', 'location' => 'Payas', 'rating' => 5, 'content' => 'Örnek demo müşteri yorumudur. İşçilik ve teslimat süreçleri hakkında doğrulanmış müşteri görüşlerinizi buraya girebilirsiniz.', 'is_approved' => true, 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Örnek Müşteri 3 (Demo)', 'service' => 'Mermer Basamaklar', 'location' => 'Erzin', 'rating' => 5, 'content' => 'Örnek demo müşteri yorumudur. Admin panelindeki Yorum Yönetimi bölümünden kolayca düzenlenebilir veya silinebilir.', 'is_approved' => true, 'is_featured' => true, 'sort_order' => 3],
        ];
        if (Review::count() === 0) {
            foreach ($reviews as $rev) {
                Review::create($rev);
            }
        }

        // 9. Sıkça Sorulan Sorular
        $faqs = [
            ['question' => 'Keşif ve ölçü alma hizmeti ücretli midir?', 'answer' => 'Dörtyol ve çevre ilçelerde (Payas, Erzin, İskenderun) ön görüşme sonrası yerinde ölçü ve keşif hizmetimiz ücretsizdir.', 'category' => 'Genel', 'sort_order' => 1],
            ['question' => 'Mutfak tezgahı ölçüsü alındıktan sonra kaç günde montaj yapılır?', 'answer' => 'Seçilen taş atölye stoğumuzda mevcutsa ölçü alımından itibaren ortalama 3 ila 5 iş günü içerisinde kesim ve montaj tamamlanır.', 'category' => 'Tezgah', 'sort_order' => 2],
            ['question' => 'Mezar yapımı işlemlerinde zemin betonu dahil mi?', 'answer' => 'Evet. Talep doğrultusunda temel kazısı, demirli hatıl betonu ve drenaj dolgusundan mermer/granit montajına kadar anahtar teslim hizmet sunuyoruz.', 'category' => 'Mezar', 'sort_order' => 3],
            ['question' => 'Hangi bölgelere hizmet veriyorsunuz?', 'answer' => 'Merkezimiz Hatay Dörtyol olmak üzere Payas, Erzin, İskenderun, Arsuz, Belen ve Hatay genelinde üretim ve montaj hizmeti veriyoruz.', 'category' => 'Genel', 'sort_order' => 4],
            ['question' => 'Fiyat teklifine nakliye ve montaj dahil mi?', 'answer' => 'Hazırladığımız kurumsal yazılı tekliflerde taş bedeli, işçilik, nakliye ve montaj kalemleri şeffaf biçimde ayrı ayrı belirtilir.', 'category' => 'Fiyatlandırma', 'sort_order' => 5],
        ];
        if (Faq::count() === 0) {
            foreach ($faqs as $faq) {
                Faq::create($faq + ['is_active' => true]);
            }
        }

        // 10. Sertifikalar (Demo Placeholder)
        if (Certificate::count() === 0) {
            Certificate::create([
                'title' => 'T.C. MEB Ustalık Belgesi (Demo Kayıt)',
                'description' => 'Mermercilik ve Doğal Taş İşlemeciliği Ustalık Belgesi. Admin panelinden gerçek belge görselini yükleyebilirsiniz.',
                'issued_by' => 'T.C. Milli Eğitim Bakanlığı',
                'issued_at' => '1998-06-15',
                'image' => '/images/demo/cert-ustalik.png',
                'is_active' => true,
                'sort_order' => 1,
            ]);
            Certificate::create([
                'title' => 'T.C. MEB Usta Öğreticilik Belgesi (Demo Kayıt)',
                'description' => 'Mesleki Eğitim ve Usta Öğreticilik Yetki Belgesi. Admin panelinden gerçek belge görselini yükleyebilirsiniz.',
                'issued_by' => 'T.C. Milli Eğitim Bakanlığı',
                'issued_at' => '2004-09-20',
                'image' => '/images/demo/cert-ustaogretici.png',
                'is_active' => true,
                'sort_order' => 2,
            ]);
        }

        // 11. Finans Kategorileri
        $incomeCats = [
            ['name' => 'Satış Tahsilatı', 'type' => 'income', 'color' => '#16A34A'],
            ['name' => 'Kapora / Ön Ödeme', 'type' => 'income', 'color' => '#C49A22'],
            ['name' => 'Özel Kesim / Cilalama Geliri', 'type' => 'income', 'color' => '#0284C7'],
        ];
        $expenseCats = [
            ['name' => 'Hammadde & Plaka Alımı', 'type' => 'expense', 'color' => '#DC2626'],
            ['name' => 'Personel Giderleri', 'type' => 'expense', 'color' => '#EA580C'],
            ['name' => 'Makine, Elmas Testere & Bakım', 'type' => 'expense', 'color' => '#9333EA'],
            ['name' => 'Nakliye & Yakıt Gideri', 'type' => 'expense', 'color' => '#D97706'],
            ['name' => 'Atölye Kira, Elektrik & Su', 'type' => 'expense', 'color' => '#4B5563'],
            ['name' => 'Tedarikçi Ödemesi', 'type' => 'expense', 'color' => '#BE123C'],
        ];
        $catCollection = null;
        $catDeposit = null;
        $catMaterial = null;
        foreach (array_merge($incomeCats, $expenseCats) as $tc) {
            $created = TransactionCategory::updateOrCreate(['name' => $tc['name'], 'type' => $tc['type']], $tc + ['is_active' => true]);
            if ($tc['name'] === 'Satış Tahsilatı') $catCollection = $created;
            if ($tc['name'] === 'Kapora / Ön Ödeme') $catDeposit = $created;
            if ($tc['name'] === 'Hammadde & Plaka Alımı') $catMaterial = $created;
        }

        // 12. Örnek Demo CRM / Teklif / Sipariş / Stok / Takvim Verisi
        if (Customer::count() === 0) {
            $cust1 = Customer::create([
                'first_name' => 'Ahmet', 'last_name' => 'Yılmaz (Demo)',
                'phone' => '0532 000 00 11', 'email' => 'ahmet.demo@example.com',
                'address' => 'Numune Evler Mah. Dörtyol / Hatay', 'city' => 'Hatay', 'district' => 'Dörtyol',
                'status' => 'confirmed', 'source' => 'Web Teklif Formu',
                'service_interest' => 'Mutfak Tezgahları',
                'measurement_notes' => 'L Tipi tezgah: 320cm x 185cm, evye altı montaj, 4cm alın.',
                'total_sales' => 28800, 'total_paid' => 15000, 'assigned_to' => $owner->id,
                'last_contact_at' => now()->subDay(),
            ]);

            $cust2 = Customer::create([
                'first_name' => 'Fatma', 'last_name' => 'Kaya (Demo)',
                'phone' => '0544 000 00 22', 'address' => 'Yeşilköy Mah. Dörtyol / Hatay',
                'city' => 'Hatay', 'district' => 'Dörtyol',
                'status' => 'quoted', 'source' => 'Telefon Araması',
                'service_interest' => 'Mezar ve Mezar Taşı Yapımı',
                'measurement_notes' => 'Tek kişilik Marmara + Star Galaxy baş taşı.',
                'assigned_to' => $owner->id,
                'last_contact_at' => now()->subHours(6),
            ]);

            $cust3 = Customer::create([
                'first_name' => 'Mehmet', 'last_name' => 'Demir (Demo)',
                'phone' => '0505 000 00 33', 'address' => 'Payas / Hatay',
                'city' => 'Hatay', 'district' => 'Payas',
                'status' => 'surveyed', 'source' => 'Referans',
                'service_interest' => 'Mermer Basamaklar',
                'measurement_notes' => '18 adet basamak + 18 adet rıht ölçüsü alınacak.',
                'assigned_to' => $staff->id,
            ]);

            CustomerNote::create([
                'customer_id' => $cust1->id, 'user_id' => $owner->id,
                'type' => 'visit', 'content' => 'Yerinde mutfak ölçüsü alındı. Calacatta Gold kuvars plaka seçildi.',
            ]);

            $quote = Quote::create([
                'customer_id' => $cust1->id, 'created_by' => $owner->id,
                'items' => [
                    ['product' => 'Calacatta Gold Kuvars Tezgah', 'description' => 'L mutfak tezgahı + 4cm alın', 'qty' => 5.5, 'unit' => 'm²', 'unit_price' => 4000, 'total' => 22000],
                ],
                'subtotal' => 22000, 'discount_amount' => 0, 'discount_percent' => 0,
                'labor_cost' => 1000, 'installation_cost' => 1000, 'shipping_cost' => 0,
                'tax_rate' => 20, 'tax_amount' => 4800, 'total' => 28800,
                'payment_terms' => '%50 Kapora, %50 Montaj Tesliminde',
                'validity_date' => now()->addDays(15),
                'status' => 'converted',
                'notes' => 'Evye ve ocak yeri CNC kesim dahildir.',
            ]);

            $order = Order::create([
                'customer_id' => $cust1->id, 'quote_id' => $quote->id,
                'service_id' => $serviceModels['mutfak-tezgahlari']->id,
                'created_by' => $owner->id,
                'status' => 'in_progress',
                'total_amount' => 28800, 'deposit_amount' => 15000, 'paid_amount' => 15000, 'remaining_amount' => 13800,
                'delivery_date' => now()->addDays(4),
                'address' => $cust1->address,
                'notes' => 'Demo onaylı sipariş kaydı.',
            ]);

            $wo = WorkOrder::create([
                'order_id' => $order->id, 'customer_id' => $cust1->id, 'assigned_to' => $staff->id,
                'status' => 'cutting',
                'items' => $quote->items,
                'measurements' => ['uzun_kenar' => '320 cm', 'kisa_kenar' => '185 cm', 'derinlik' => '65 cm', 'alin' => '4 cm'],
                'cost' => 12500,
                'due_date' => now()->addDays(4),
                'technical_notes' => 'Tezgah altı evye açılacak, pah kenar 45°.',
            ]);

            // Tahsilat (Kapora) kaydı - ciroyla çift sayılmaz, tahsilat olarak işlenir
            Transaction::create([
                'type' => 'income', 'category_id' => $catDeposit?->id,
                'description' => 'SIP-' . date('Y') . '-0001 Kapora Tahsilatı (Demo)',
                'amount' => 15000, 'payment_method' => 'bank_transfer',
                'customer_id' => $cust1->id, 'order_id' => $order->id,
                'date' => now()->subDay()->toDateString(),
                'is_deposit' => true, 'is_collection' => true,
                'created_by' => $owner->id,
            ]);

            Transaction::create([
                'type' => 'expense', 'category_id' => $catMaterial?->id,
                'description' => 'Plaka Hammadde Tedarik (Demo)',
                'amount' => 9500, 'payment_method' => 'cash',
                'date' => now()->subDays(2)->toDateString(),
                'is_deposit' => false, 'is_collection' => false,
                'created_by' => $owner->id,
            ]);

            // Stok kalemleri
            $stock1 = StockItem::create([
                'name' => 'Calacatta Gold Kuvars Plaka (Demo)', 'stone_type' => 'Kuvars', 'color' => 'Beyaz / Altın',
                'thickness' => '2 cm', 'width' => 320, 'height' => 160,
                'total_sqm' => 25.60, 'available_sqm' => 20.10, 'quantity' => 5,
                'cost_price' => 2100, 'sale_price' => 4000,
                'supplier' => 'Anadolu Taş Tedarik (Demo)', 'location' => 'A-01 Raf',
                'min_quantity' => 8.0, 'is_remnant' => false, 'is_active' => true,
            ]);

            $stock2 = StockItem::create([
                'name' => 'Star Galaxy Granit Plaka (Demo)', 'stone_type' => 'Granit', 'color' => 'Siyah',
                'thickness' => '3 cm', 'width' => 300, 'height' => 180,
                'total_sqm' => 10.80, 'available_sqm' => 4.20, 'quantity' => 2,
                'cost_price' => 2400, 'sale_price' => 4400,
                'supplier' => 'İthal Taş A.Ş. (Demo)', 'location' => 'B-03 Raf',
                'min_quantity' => 5.0, 'is_remnant' => false, 'is_active' => true, // Kritik stok!
            ]);

            StockItem::create([
                'name' => 'Marmara Beyaz Parça (Kesim Artığı)', 'stone_type' => 'Mermer', 'color' => 'Beyaz / Gri',
                'thickness' => '2 cm', 'width' => 145, 'height' => 65,
                'total_sqm' => 0.94, 'available_sqm' => 0.94, 'quantity' => 1,
                'cost_price' => 900, 'sale_price' => 1800,
                'supplier' => 'Atölye Kesim Artığı', 'location' => 'Parça Bölümü P-2',
                'min_quantity' => 0, 'is_remnant' => true, 'parent_material' => 'Marmara Beyazı Plaka', 'is_active' => true,
            ]);

            StockMovement::create([
                'stock_item_id' => $stock1->id, 'type' => 'out', 'quantity' => 1, 'sqm' => 5.50,
                'reason' => 'İş emri kesimi (' . $wo->work_order_number . ')', 'work_order_id' => $wo->id, 'created_by' => $staff->id,
            ]);

            SupplierDebt::create([
                'supplier_name' => 'Anadolu Taş Tedarik (Demo)',
                'description' => '5 Plaka Kuvars ve Sarf Malzeme Faturası',
                'total_amount' => 35000, 'paid_amount' => 20000,
                'due_date' => now()->addDays(10), 'status' => 'partial', 'created_by' => $owner->id,
            ]);

            // Randevular
            Appointment::create([
                'title' => 'Mehmet Demir - Merdiven Ölçüsü Alma (Demo)',
                'type' => 'measurement', 'customer_id' => $cust3->id, 'assigned_to' => $staff->id,
                'start_at' => now()->addDay()->setTime(10, 30), 'end_at' => now()->addDay()->setTime(11, 30),
                'description' => 'Payas dubleks konut 18 basamak lazer ölçümü.', 'status' => 'pending', 'color' => '#C49A22',
            ]);
            Appointment::create([
                'title' => 'Ahmet Yılmaz - Mutfak Tezgahı Montajı (Demo)',
                'type' => 'installation', 'customer_id' => $cust1->id, 'order_id' => $order->id, 'assigned_to' => $staff->id,
                'start_at' => now()->addDays(4)->setTime(9, 0), 'end_at' => now()->addDays(4)->setTime(14, 0),
                'description' => 'Tezgah montajı ve kalan tahsilat.', 'status' => 'pending', 'color' => '#16A34A',
            ]);
        }
    }
}
