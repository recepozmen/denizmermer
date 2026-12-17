<?php

namespace App\Support;

class ImageOptimizer
{
    public const MAX_EDGE = 1600;
    public const QUALITY = 83;

    /** Create a smaller, display-only WebP beside an unchanged original. */
    public static function optimize(string $path): ?array
    {
        if (!function_exists('imagewebp') || !SiteImage::canOptimize($path) || !is_file($path)) return null;

        $temporary = null;
        try {
            $size = filesize($path);
            if ($size < 20000 || $size > 12 * 1024 * 1024) return null;
            $variant = SiteImage::variant($path);
            if (is_file($variant) && filemtime($variant) >= filemtime($path)) {
                return [$size, filesize($variant)];
            }

            $info = @getimagesize($path, $metadata);
            if (!$info || $info[0] * $info[1] > 16000000 || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) return null;
            $memoryLimit = ini_parse_quantity(ini_get('memory_limit'));
            if ($memoryLimit > 0 && memory_get_usage(true) + $info[0] * $info[1] * 5 + $size * 2 + 24 * 1024 * 1024 > $memoryLimit) return null;
            $raw = file_get_contents($path);
            if ($raw === false) return null;
            // Never flatten animations into a static image.
            if ($info['mime'] === 'image/png' && str_contains($raw, 'acTL')) return null;
            if ($info['mime'] === 'image/webp' && substr($raw, 12, 4) === 'VP8X' && (ord($raw[20]) & 0x02)) return null;
            $orientation = $info['mime'] === 'image/jpeg' ? self::jpegOrientation($metadata['APP1'] ?? '') : 1;
            if ($orientation === null) return null;
            $image = @imagecreatefromstring($raw);
            unset($raw);
            if (!$image) return null;
            $width = imagesx($image);
            $height = imagesy($image);
            $scale = min(1, self::MAX_EDGE / max($width, $height));
            $out = imagecreatetruecolor(max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)));
            imagealphablending($out, false);
            imagesavealpha($out, true);
            imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
            imagecopyresampled($out, $image, 0, 0, 0, 0, imagesx($out), imagesy($out), $width, $height);
            unset($image);
            if (in_array($orientation, [2, 5, 7], true)) imageflip($out, IMG_FLIP_HORIZONTAL);
            if ($orientation === 4) imageflip($out, IMG_FLIP_VERTICAL);
            $angle = match ($orientation) { 3 => 180, 5, 8 => 90, 6, 7 => -90, default => 0 };
            if ($angle !== 0) {
                $rotated = imagerotate($out, $angle, imagecolorallocatealpha($out, 0, 0, 0, 127));
                if (!$rotated) return null;
                $out = $rotated;
                imagesavealpha($out, true);
            }

            // A failed or concurrent conversion must not expose a partial WebP.
            $temporary = @tempnam(dirname($path), '.webp-');
            if (!$temporary || !imagewebp($out, $temporary, self::QUALITY)) return null;
            unset($out);
            clearstatcache(true, $temporary);
            $newSize = filesize($temporary);
            if (!$newSize || $newSize >= $size * 0.9 || (@getimagesize($temporary)['mime'] ?? '') !== 'image/webp') return null;
            @chmod($temporary, 0644);
            if (!@rename($temporary, $variant)) return null;
            $temporary = null;
            clearstatcache(true, $variant);
            return [$size, $newSize];
        } catch (\Throwable $e) {
            return null; // The uploaded original remains available as a safe fallback.
        } finally {
            if ($temporary && is_file($temporary)) @unlink($temporary);
        }
    }

    /** Read only the IFD0 orientation tag; also works without the EXIF extension. */
    private static function jpegOrientation(string $app1): ?int
    {
        if (!str_starts_with($app1, "Exif\0\0")) return 1;
        $tiff = substr($app1, 6);
        $length = strlen($tiff);
        $order = substr($tiff, 0, 2);
        if ($length < 8 || !in_array($order, ['II', 'MM'], true)) return null;
        $short = $order === 'II' ? 'v' : 'n';
        $long = $order === 'II' ? 'V' : 'N';
        if (unpack($short, $tiff, 2)[1] !== 42) return null;
        $offset = unpack($long, $tiff, 4)[1];
        if ($offset > $length - 2) return null;
        $count = unpack($short, $tiff, $offset)[1];
        $offset += 2;
        if ($count > intdiv($length - $offset, 12)) return null;
        for ($i = 0; $i < $count; $i++, $offset += 12) {
            if (unpack($short, $tiff, $offset)[1] !== 0x0112) continue;
            if (unpack($short, $tiff, $offset + 2)[1] !== 3 || unpack($long, $tiff, $offset + 4)[1] !== 1) return null;
            $orientation = unpack($short, $tiff, $offset + 8)[1];
            return $orientation >= 1 && $orientation <= 8 ? $orientation : null;
        }
        return 1;
    }
}
