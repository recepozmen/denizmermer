<?php

namespace App\Support;

class LocalSeoDefaults
{
    public const ADDRESS = 'M. Kemal Duduoğlu Bulvarı, Dikilitaş Mevkii, 31600 Dörtyol/Hatay';
    public const DIRECTIONS = 'Sanayi Camii’nden Çağlalık Camii’ne giderken yolun solunda.';
    public const LATITUDE = '36.790458';
    public const LONGITUDE = '36.220134';
    public const PLUS_CODE = 'Q6RC+43 Dörtyol, Hatay';
    public const TITLE = 'Dörtyol Mermer | Mutfak Tezgâhı, Mermer ve Granit – Hatay';
    public const DESCRIPTION = 'Hatay Dörtyol’da mermer ve granit işletmesi: mutfak tezgâhı, kuvars, mezar yapımı, mermer basamak ve denizlik. Ölçü, üretim, montaj ve ücretsiz teklif.';
    public const KEYWORDS = 'Dörtyol Mermer, Dörtyol mermer işletmesi, Dörtyol mermerci, Hatay mermer, Dörtyol mutfak tezgâhı, Dörtyol granit tezgâh, Dörtyol mezar yapımı, mermer basamak, denizlik, kuvars tezgâh';
    public const HERO_TITLE = 'Dörtyol Mermer ve Granit Atölyesi';
    public const HERO_SUBTITLE = 'DÖRTYOL, HATAY • 1995’TEN BUGÜNE';
    public const HERO_CONTENT = 'Hatay’ın Dörtyol ilçesinde mermer işletmemiz; mutfak tezgâhı, granit ve kuvars uygulamaları, mezar yapımı, mermer basamak, denizlik ve özel ölçü kesim hizmetlerinde üretimden montaja yanınızdadır.';

    public static function settings(): array
    {
        return [
            ['key' => 'address', 'value' => self::ADDRESS, 'group' => 'contact', 'type' => 'textarea', 'label' => 'İşletme Adresi'],
            ['key' => 'postal_code', 'value' => '31600', 'group' => 'contact', 'type' => 'text', 'label' => 'Posta Kodu'],
            ['key' => 'location_latitude', 'value' => self::LATITUDE, 'group' => 'contact', 'type' => 'text', 'label' => 'Enlem'],
            ['key' => 'location_longitude', 'value' => self::LONGITUDE, 'group' => 'contact', 'type' => 'text', 'label' => 'Boylam'],
            ['key' => 'location_plus_code', 'value' => self::PLUS_CODE, 'group' => 'contact', 'type' => 'text', 'label' => 'Google Plus Code'],
            ['key' => 'location_directions', 'value' => self::DIRECTIONS, 'group' => 'contact', 'type' => 'textarea', 'label' => 'Yol Tarifi Açıklaması'],
            ['key' => 'google_maps_url', 'value' => 'https://www.google.com/maps/search/?api=1&query=36.790458%2C36.220134', 'group' => 'contact', 'type' => 'text', 'label' => 'Google Maps Bağlantısı'],
            // The old embed address was a share link, not a valid iframe. Use a precise Maps link instead.
            ['key' => 'google_maps_embed', 'value' => '', 'group' => 'contact', 'type' => 'text', 'label' => 'Google Maps Embed URL (isteğe bağlı)'],
            ['key' => 'seo_title', 'value' => self::TITLE, 'group' => 'seo', 'type' => 'text', 'label' => 'Varsayılan SEO Başlığı'],
            ['key' => 'seo_description', 'value' => self::DESCRIPTION, 'group' => 'seo', 'type' => 'textarea', 'label' => 'Varsayılan Meta Açıklama'],
            ['key' => 'seo_keywords', 'value' => self::KEYWORDS, 'group' => 'seo', 'type' => 'textarea', 'label' => 'Hedef Anahtar Kelimeler (editoryal rehber)'],
        ];
    }
}
