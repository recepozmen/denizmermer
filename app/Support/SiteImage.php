<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class SiteImage
{
    public const PUBLIC_DIRECTORIES = ['cms/sections', 'cms/certificates', 'products', 'services', 'projects', 'blog', 'media'];

    public static function canOptimize(string $path): bool
    {
        return (bool) preg_match('/\.(png|jpe?g|webp)$/i', $path) && !preg_match('/-(png|jpe?g|webp)-opt\.webp$/i', $path);
    }

    public static function variant(string $path): string
    {
        return preg_replace('/\.(png|jpe?g|webp)$/i', '-$1-opt.webp', $path) ?? $path;
    }

    /** Store the original, then synchronously create a smaller public variant. */
    public static function store(UploadedFile $file, string $directory, string $field = 'image_file'): string
    {
        $allowed = ['cms/sections', 'cms/certificates', 'products', 'services', 'services/gallery', 'projects', 'projects/gallery', 'blog', 'media'];
        if (!in_array($directory, $allowed, true)) throw new \InvalidArgumentException('Not a public content image directory.');
        $path = $file->store($directory, 'public');
        if (!$path) throw ValidationException::withMessages([$field => 'Dosya kaydedilemedi.']);
        ImageOptimizer::optimize(Storage::disk('public')->path($path));
        return $path;
    }

    public static function galleryPaths(?string $text, string $field): array
    {
        $paths = array_values(array_unique(array_filter(array_map('trim', explode("\n", (string) $text)))));
        if (count($paths) > 50) throw ValidationException::withMessages([$field => 'En fazla 50 galeri görseli eklenebilir.']);
        foreach ($paths as $path) {
            if (strlen($path) > 1000 || preg_match('/[\x00-\x1F]/', $path) || !(str_starts_with($path, '/') && !str_starts_with($path, '//') && !str_contains($path, '\\') || preg_match('~^https?://[^\s/]+(?:/|$)~i', $path))) {
                throw ValidationException::withMessages([$field => 'Geçerli bir görsel bağlantısı ekleyin.']);
            }
        }
        return $paths;
    }

    public static function url(?string $source): string
    {
        if (!$source) return '';
        $path = parse_url($source, PHP_URL_PATH);
        $host = parse_url($source, PHP_URL_HOST);
        if (!is_string($path) || ($host && $host !== request()->getHost() && $host !== parse_url((string) config('app.url'), PHP_URL_HOST))) return $source;
        if (!self::canOptimize($path)) return $source;
        if (preg_match('~^/images/demo/[A-Za-z0-9_-]+\.(png|jpe?g|webp)$~i', $path)) {
            $variant = self::variant($path);
            if (is_file(public_path(ltrim($path, '/'))) && is_file(public_path(ltrim($variant, '/'))) && filemtime(public_path(ltrim($variant, '/'))) >= filemtime(public_path(ltrim($path, '/')))) return $variant;
        } elseif (str_starts_with($path, '/storage/')) {
            $relative = substr($path, 9);
            $allowed = collect(self::PUBLIC_DIRECTORIES)->contains(fn ($dir) => str_starts_with($relative, $dir . '/'));
            if (!$allowed || !preg_match('~\A[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)*\.(png|jpe?g|webp)\z~i', $relative)) return $source;
            $variant = self::variant($relative);
            $disk = Storage::disk('public');
            if ($disk->exists($relative) && $disk->exists($variant) && $disk->lastModified($variant) >= $disk->lastModified($relative)) return '/storage/' . $variant;
        }
        return $source;
    }
}
