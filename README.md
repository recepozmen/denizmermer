# Dörtyol Mermer — Kurumsal Web Sitesi ve Dijital İşletme Yönetim Sistemi

> **Ana Marka Mesajı:** *1995'ten Bugüne Gelen Ustalık.*
> **Geliştirici:** BYNIES Medya & Dijital Pazarlama

---

## Özellikler

### 1. Müşteriye Açık Kurumsal Web Sitesi
- **8 Ana Sayfa ve Dinamik Detay Sayfaları:**
  - Ana Sayfa (`/`) — Admin CMS üzerinden düzenlenebilir, sıralanabilir ve gizlenebilir bölümler
  - Kurumsal (`/kurumsal`)
  - Hizmetlerimiz (`/hizmetlerimiz` ve `/hizmetlerimiz/{slug}`) — Başlangıçta 17 tam hizmet kategorisi
  - Taş ve Ürün Kataloğu (`/katalog` ve `/katalog/{slug}`) — Arama ve kategori/taş türü/renk filtreleme
  - **Yapay Zekâ ile Tasarla (`/yapay-zeka-ile-tasarla`)** — Müşterilerin mutfak tezgâhı fotoğrafı yükleyip dinamik katalogdaki taşları Google Gemini Image API ile önizlemesi, sürüklenebilir önce/sonra karşılaştırması, indirme, teklif ve WhatsApp paylaşımı
  - Projelerimiz (`/projelerimiz` ve `/projelerimiz/{slug}`)
  - Ücretsiz Teklif Al (`/teklif-al`) — KVKK onaylı, spam korumalı, CRM'e otomatik müşteri kaydı
  - Blog (`/blog` ve `/blog/{slug}`)
  - İletişim (`/iletisim`) — Google Harita, çalışma saatleri, sabit WhatsApp ve Telefon butonları + tıklama analitiği
- **Yerel SEO Altyapısı:** Sayfa bazlı meta etiketler, canonical URL, Open Graph, JSON-LD `LocalBusiness` şeması, dinamik `/sitemap.xml` ve `/robots.txt`.

### 2. İşletme Yönetim Paneli (`/admin`)
- **3 Rol Bazlı Yetkilendirme:** Süper Admin (BYNIES), İşletme Sahibi, Personel + TOTP 2FA desteği + İşlem Kayıtları + Veritabanı Yedekleme.
- **Dashboard:** Satışlar, gelir/gider, tahsilatlar, alacaklar, talepler, iş emirleri, randevular, kritik stok uyarıları ve interaktif grafikler.
- **CMS:** Ana sayfa bölümleri yönetimi, hizmet/ürün/proje/blog CRUD, medya kütüphanesi, yorumlar, SSS, sertifikalar, logo/favicon, renk/tasarım ve entegrasyon ayarları (GA4, Search Console, Meta Pixel).
- **CRM & Kanban:** Sürükle-bırak Kanban panosu (`Yeni Talep → Görüşüldü → Keşif ve Ölçü → Teklif Verildi → Satış Onaylandı → Tamamlandı / Olumsuz`), müşteri kartı, görüşme notları ve dosya ekleri.
- **Teklif Yönetimi:** Dinamik kalem hesaplama, kurumsal PDF oluşturma (`DomPDF` Türkçe destekli), WhatsApp paylaşımı ve tek tıkla Sipariş + İş Emrine dönüştürme.
- **Sipariş & Üretim:** İş emri aşamaları, ölçüler, uygulama fotoğrafları, stoktan otomatik malzeme düşümü ve iş bazlı maliyet/kârlılık.
- **Ön Muhasebe & Finans:** Satış cirosu ve tahsilatların ayrı takibi (çift sayım önleme), kapora, parçalı tahsilat, müşteri alacakları, tedarikçi borçları, kasa/banka dağılımı, dönemsel filtreleme, Excel & PDF dışa aktarım.
- **Stok Yönetimi:** Plaka ve kesimden kalan parça (artık taş) takibi, stok giriş/çıkış/fire hareketleri, kritik stok uyarıları.
- **İş Takvimi & Raporlar:** Aylık/haftalık/günlük takvim, geciken işlem uyarıları, web analitiği ve hizmet bazlı kârlılık raporları.

---

## Yerel Kurulum ve Çalıştırma

### Gereksinimler
- PHP 8.3+ (`pdo_sqlite`, `gd`, `mbstring`, `zip`, `fileinfo` eklentileri aktif)
- Composer
- Node.js 18+ ve npm

### Kurulum Adımları

```bash
cd dortyol-mermer
composer install
npm install
npm run build
cp .env.example .env # Windows: copy .env.example .env
# .env dosyasında SEED_SUPER_ADMIN_PASSWORD, SEED_OWNER_PASSWORD ve SEED_STAFF_PASSWORD değerlerini belirleyin.
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan serve
```

Uygulama varsayılan olarak **http://127.0.0.1:8000** adresinde çalışır.

Yüklenen marka ve katalog görselleri `/storage/...` üzerinden Laravel tarafından sunulur; `php artisan storage:link` gerekmiyor. Üretimde belge kökü `public/` olmalı ve `/storage` için eski bir genel sembolik bağlantı bulunmamalıdır. Müşteri belgeleri ve iş emri fotoğrafları oturum doğrulaması gerektirir; yapay zekâ çıktıları özel depolamada kalır.

---

## İlk Kurulum Demo Giriş Bilgileri (`/admin/login`)

> **Önemli:** Canlı ortama almadan önce şifreleri, demo görselleri, demo müşteri yorumlarını ve örnek iletişim bilgilerini admin panelinden güncelleyiniz.

| Rol | E-posta | Şifre |
|---|---|---|
| Süper Admin (BYNIES) | `admin@bynies.com` | `.env içindeki rol şifresi` |
| İşletme Sahibi | `admin@dortyolmermer.com` | `.env içindeki rol şifresi` |
| Personel | `personel@dortyolmermer.com` | `.env içindeki rol şifresi` |
---

## Harici Entegrasyonlar (Opsiyonel)
`.env` üzerinden yapılandırılır (API anahtarları sunucu tarafında saklanır):
- `GEMINI_API_KEY` (Google Gemini Image API anahtarı — Yapay Zekâ ile Tasarla modülü için gereklidir)
- `GEMINI_IMAGE_MODEL=gemini-3.1-flash-lite-image` (Admin Yapay Zekâ Yönetimi panelinden de değiştirilebilir)
- `GOOGLE_ANALYTICS_ID` (GA4 Ölçüm Kimliği)
- `GOOGLE_SITE_VERIFICATION` (Search Console Doğrulama Kodu)
- `META_PIXEL_ID` (Meta Pixel Kimliği)

Geçici yapay zekâ görsellerinin zamanlanmış temizliği için:
```bash
php artisan ai:cleanup
```

## Akıllı Tasarım Teklifleri

Tasarım sonucundaki paylaşım onayı işaretlendiğinde WhatsApp mesajına veya teklif formuna `DM-…` kodu eklenir. Üretilen görselin ayrı, özel bir kopyası 7 gün saklanır; kaynak fotoğraf paylaşılmaz. İşletme sahibi kodu `/admin/akilli-teklifler` sayfasında aratabilir. WhatsApp mesajının hazırlandığı kaydedilir; gönderim WhatsApp tarafından onaylanmış sayılmaz. Sitedeki teklif formu gönderildiğinde CRM eşleştirmesi otomatik yapılır. Ek WhatsApp API anahtarı gerekmez.

Süre dolduğunda özel görsel erişimi hemen kapanır; dosyanın fiziksel temizliği için Laravel scheduler çalışmalıdır. Canlı sunucuda her dakika `php artisan schedule:run` tetiklenmeli, yerel geliştirmede ikinci terminalde `php artisan schedule:work` çalıştırılmalıdır. Alternatif manuel komut:

```bash
php artisan design-inquiries:cleanup
```

---

*Designed & Developed by BYNIES*

## Yerel SEO ve yayın kontrolü

- Yönetim paneli → Site, İletişim ve SEO Ayarları: işletme adı, adres, telefon, saatler, doğru enlem/boylam, posta kodu ve Plus Code düzenlenebilir. Haritalar yönlendirmesi API anahtarı gerektirmez.
- Test ve yerel ortamlar indekslemeye kapalıdır. Canlı sunucuya gerçek HTTPS alan adı kurulduktan sonra `.env` içinde `APP_ENV=production`, `APP_URL=https://GERCEK-ALAN-ADI`, `SEO_CANONICAL_URL=https://GERCEK-ALAN-ADI` ve `SEO_INDEXABLE=true` değerlerini ayarlayın. Geçerli alan adı olmadan indekslemeyi açmayın. `robots.txt` ve `sitemap.xml` Laravel tarafından dinamik oluşturulur; statik robots.txt kopyalamayın.
- Google Search Console alan adını doğrulayın ve `/sitemap.xml` gönderin. Google İşletme Profili’ni aynı isim, adres, telefon, saatler ve web sitesiyle doğrulayın. Demo proje kayıtlarını gerçek proje fotoğraflarıyla değiştirin; demo detayları sitemap dışındadır.
- Görsel optimizasyonu: Admin panelinden ürün, hizmet, proje, blog, CMS ve medya kütüphanesine yüklenen uygun JPG/PNG/WebP görselleri yükleme sırasında en uzun kenarı 1600 piksel (büyütme yok), WebP kalite 83 olarak optimize edilir. Orijinal korunur, ziyaretçi daha küçük kopyayı görür; medya kütüphanesi iki boyutu gösterir. Animasyonlar, küçük veya yeterli tasarruf sağlamayan görseller, logo/favicon ve özel müşteri/AI dosyaları değiştirilmez. Dönüşüm başarısızsa veya GD WebP mevcut değilse orijinal gösterilir. `php artisan site:optimize-images` mevcut halka açık görseller için aynı işlemi yapar; scheduler günlük olarak yedek kontrol sağlar. Apache'de `.htaccess` ile sıkıştırma ve statik dosya önbelleği hazırdır; Nginx kullanılırsa eşdeğer ayarlar eklenmelidir.
