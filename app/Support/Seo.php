<?php

namespace App\Support;

use Illuminate\Support\Str;

class Seo
{
    public static function indexable(): bool
    {
        return (bool) config('seo.indexable') && !app()->environment('staging');
    }

    public static function origin(): string
    {
        $configured = rtrim((string) config('seo.canonical_url'), '/');
        // Public canonicals use the deployment domain, not arbitrary Host headers.
        if (self::indexable() && preg_match('~^https?://[^/]+$~i', $configured)) return $configured;
        return rtrim(request()->getSchemeAndHttpHost(), '/');
    }

    public static function absolute(string $path): string
    {
        if (preg_match('~^https?://~i', $path)) {
            $host = parse_url($path, PHP_URL_HOST);
            if ($host !== request()->getHost() && $host !== parse_url((string) config('app.url'), PHP_URL_HOST)) return $path;
            $path = (parse_url($path, PHP_URL_PATH) ?: '/') . (parse_url($path, PHP_URL_QUERY) ? '?' . parse_url($path, PHP_URL_QUERY) : '');
        }
        return self::origin() . '/' . ltrim($path, '/');
    }

    public static function url(string $name, mixed $parameters = []): string
    {
        return self::absolute(route($name, $parameters, false));
    }

    public static function coordinates(array $settings): ?array
    {
        $lat = $settings['location_latitude'] ?? null;
        $lng = $settings['location_longitude'] ?? null;
        if (!is_numeric($lat) || !is_numeric($lng) || abs((float) $lat) > 90 || abs((float) $lng) > 180) return null;
        return ['latitude' => (float) $lat, 'longitude' => (float) $lng];
    }

    public static function mapUrl(array $settings, bool $directions = false): ?string
    {
        $geo = self::coordinates($settings);
        if ($geo) {
            $point = rawurlencode($geo['latitude'] . ',' . $geo['longitude']);
            return $directions ? 'https://www.google.com/maps/dir/?api=1&destination=' . $point : 'https://www.google.com/maps/search/?api=1&query=' . $point;
        }
        $url = $settings['google_maps_url'] ?? null;
        return is_string($url) && preg_match('~^https://~i', $url) ? $url : null;
    }

    public static function metadata(array $settings, string $title, string $description, string $image, string $type = 'website'): array
    {
        $route = request()->route()?->getName();
        $list = in_array($route, ['catalog.index', 'blog.index', 'projects.index'], true);
        $filtered = $list && request()->hasAny(['q', 'kategori', 'tas_turu', 'renk', 'hizmet']);
        $private = $route === 'quote.index' && request()->filled('tasarim');
        $demo = $route === 'projects.show' && (str_ends_with((string) request()->route('slug'), '-demo') || str_contains($title, '(Demo)'));
        $page = $list ? filter_var(request()->query('page', 1), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : 1;
        $canonical = self::absolute(request()->getPathInfo());
        if ($list && !$filtered && $page > 1) $canonical .= '?page=' . $page;
        $title = Str::squish(strip_tags(html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($list && !$filtered && $page > 1) $title .= ' | Sayfa ' . $page;
        $description = Str::squish(strip_tags(html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return [
            'title' => $title ?: ($settings['seo_title'] ?? LocalSeoDefaults::TITLE),
            'description' => Str::limit($description ?: ($settings['seo_description'] ?? LocalSeoDefaults::DESCRIPTION), 160, '…', preserveWords: true),
            'canonical' => $canonical,
            'robots' => !self::indexable() || $private ? 'noindex, nofollow' : (($filtered || $demo) ? 'noindex, follow' : 'index, follow, max-image-preview:large'),
            'image' => self::absolute(SiteImage::url($image ?: '/images/demo/hero-marble.png')),
            'type' => $type === 'article' ? 'article' : 'website',
            'route' => $route,
        ];
    }

    public static function graph(array $settings, array $meta, ?string $logo, array $entities = []): array
    {
        $root = self::absolute('/');
        $businessId = $root . '#business';
        $siteId = $root . '#website';
        $name = $settings['site_name'] ?? 'Dörtyol Mermer';
        $street = trim((string) ($settings['address'] ?? ''));
        $street = preg_replace('~,\s*\d{5}\s+Dörtyol\s*/\s*Hatay\s*$~iu', '', $street) ?: $street;
        $business = [
            '@type' => 'HomeAndConstructionBusiness', '@id' => $businessId,
            'name' => $name, 'url' => $root, 'description' => $settings['seo_description'] ?? LocalSeoDefaults::DESCRIPTION,
            'telephone' => $settings['phone'] ?? null, 'email' => $settings['email'] ?? null,
            'address' => array_filter(['@type' => 'PostalAddress', 'streetAddress' => $street, 'addressLocality' => 'Dörtyol', 'addressRegion' => 'Hatay', 'postalCode' => $settings['postal_code'] ?? null, 'addressCountry' => 'TR']),
            'areaServed' => [['@type' => 'City', 'name' => 'Dörtyol'], ['@type' => 'AdministrativeArea', 'name' => 'Hatay']],
            'hasMap' => self::mapUrl($settings),
        ];
        if ($logo) $business['logo'] = $business['image'] = self::absolute($logo);
        if ($geo = self::coordinates($settings)) $business['geo'] = ['@type' => 'GeoCoordinates'] + $geo;
        if (preg_match('/^Pazartesi\s*-\s*Cumartesi:\s*(\d{2}:\d{2})\s*-\s*(\d{2}:\d{2})\s*\|\s*Pazar:\s*Kapalı$/u', trim((string) ($settings['working_hours'] ?? '')), $hours)) {
            $business['openingHoursSpecification'] = [['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], 'opens' => $hours[1], 'closes' => $hours[2]]];
        }
        $social = array_values(array_filter(array_map(fn ($key) => $settings[$key] ?? null, ['instagram_url', 'facebook_url', 'youtube_url']), function ($url) {
            return is_string($url) && preg_match('~^https://[^/]+/[^/]+~i', $url);
        }));
        if ($social) $business['sameAs'] = $social;
        $page = ['@type' => 'WebPage', '@id' => $meta['canonical'] . '#webpage', 'url' => $meta['canonical'], 'name' => $meta['title'], 'description' => $meta['description'], 'isPartOf' => ['@id' => $siteId], 'about' => ['@id' => $businessId], 'inLanguage' => 'tr-TR'];
        $graph = [array_filter($business, fn ($v) => $v !== null && $v !== ''), ['@type' => 'WebSite', '@id' => $siteId, 'url' => $root, 'name' => $name, 'publisher' => ['@id' => $businessId], 'inLanguage' => 'tr-TR'], $page];

        $route = $meta['route'];
        $breadcrumb = [['name' => 'Ana Sayfa', 'item' => $root]];
        $parents = ['services.show' => ['Hizmetlerimiz', 'services.index', 'service'], 'catalog.show' => ['Taş Kataloğu', 'catalog.index', 'product'], 'projects.show' => ['Projelerimiz', 'projects.index', 'project'], 'blog.show' => ['Blog', 'blog.index', 'post']];
        if (isset($parents[$route])) {
            [$label, $parent, $key] = $parents[$route];
            $entity = $entities[$key] ?? null;
            $breadcrumb[] = ['name' => $label, 'item' => self::url($parent)];
            $breadcrumb[] = ['name' => $entity?->name ?? $entity?->title ?? $meta['title'], 'item' => $meta['canonical']];
            if ($entity && $key === 'service') $graph[] = ['@type' => 'Service', '@id' => $meta['canonical'] . '#service', 'name' => $entity->name, 'description' => $meta['description'], 'url' => $meta['canonical'], 'image' => $meta['image'], 'provider' => ['@id' => $businessId], 'areaServed' => ['@type' => 'City', 'name' => 'Dörtyol']];
            if ($entity && $key === 'post') $graph[] = array_filter(['@type' => 'BlogPosting', '@id' => $meta['canonical'] . '#article', 'headline' => $entity->title, 'description' => $meta['description'], 'image' => $meta['image'], 'datePublished' => $entity->published_at?->toAtomString(), 'dateModified' => $entity->updated_at?->toAtomString(), 'author' => ['@id' => $businessId], 'publisher' => ['@id' => $businessId], 'mainEntityOfPage' => ['@id' => $page['@id']]], fn ($v) => $v !== null);
        } elseif ($route !== 'home') {
            $breadcrumb[] = ['name' => match ($route) {'about' => 'Kurumsal', 'services.index' => 'Hizmetlerimiz', 'catalog.index' => 'Taş Kataloğu', 'projects.index' => 'Projelerimiz', 'blog.index' => 'Blog', 'contact.index' => 'İletişim', 'quote.index' => 'Teklif Al', 'ai-designer.index' => 'Yapay Zekâ ile Tasarla', default => $meta['title']}, 'item' => $meta['canonical']];
        }
        if (count($breadcrumb) > 1) {
            $graph[] = ['@type' => 'BreadcrumbList', '@id' => $meta['canonical'] . '#breadcrumb', 'itemListElement' => array_map(fn ($item, $index) => ['@type' => 'ListItem', 'position' => $index + 1] + $item, $breadcrumb, array_keys($breadcrumb))];
        }
        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }
}
