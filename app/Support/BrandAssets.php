<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class BrandAssets
{
    public static function url(mixed $value): ?string
    {
        if (!is_string($value) || !preg_match('~\A/storage/(cms/brand/[A-Za-z0-9_-]+\.(?:png|jpe?g|webp|gif|bmp))\z~i', $value, $matches)) return null;
        return Storage::disk('public')->exists($matches[1]) ? $value : null;
    }

    // Embed raster data directly; PDF generation must not depend on a server URL,
    // a storage symlink, an internal HTTPS request or external image/CDN access.
    public static function pdfLogo(mixed $value): ?string
    {
        $url = self::url($value);
        if (!$url) return null;
        $bytes = Storage::disk('public')->get(substr($url, strlen('/storage/')));
        if (!$bytes || strlen($bytes) > 4 * 1024 * 1024) return null;
        $size = @getimagesizefromstring($bytes);
        if (!$size || $size[0] * $size[1] > 16000000) return null;
        if (in_array($size['mime'], ['image/png', 'image/jpeg'], true)) return 'data:' . $size['mime'] . ';base64,' . base64_encode($bytes);
        $image = @imagecreatefromstring($bytes);
        if (!$image) return null;
        imagealphablending($image, false);
        imagesavealpha($image, true);
        ob_start(); imagepng($image); $png = ob_get_clean();
        return $png ? 'data:image/png;base64,' . base64_encode($png) : null;
    }
}
