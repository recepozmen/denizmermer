<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    private const PUBLIC_ROOTS = ['cms/brand', 'cms/sections', 'cms/certificates', 'media', 'products', 'projects', 'projects/gallery', 'services', 'services/gallery', 'blog'];

    public function show(string $path)
    {
        // No arbitrary paths, traversal, dotfiles, or legacy private/AI directories.
        abort_unless(in_array(dirname($path), self::PUBLIC_ROOTS, true) && preg_match('/\A[A-Za-z0-9_-]+\.(?:png|jpe?g|webp|gif|bmp|svg|pdf)\z/i', basename($path)), 404);
        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        $mime = $disk->mimeType($path);
        $headers = ['Cache-Control' => 'public, max-age=86400', 'X-Content-Type-Options' => 'nosniff', 'Content-Security-Policy' => "sandbox; default-src 'none'; style-src 'unsafe-inline'"];
        if (in_array($mime, ['image/png', 'image/jpeg', 'image/webp', 'image/gif', 'image/bmp', 'image/svg+xml'], true)) {
            return $disk->response($path, null, $headers + ['Content-Type' => $mime]);
        }
        if ($mime === 'application/pdf') return $disk->download($path, null, $headers);
        abort(404);
    }

    public function privateFile(string $path)
    {
        abort_unless(preg_match('/\A(?:customers|work-orders)\/[0-9]+\/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp|gif|bmp|pdf|docx?)\z/i', $path), 404);
        $disk = Storage::disk('local');
        if (!$disk->exists($path)) $disk = Storage::disk('public'); // legacy files, never served by show()
        abort_unless($disk->exists($path), 404);
        $headers = ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff', 'Content-Security-Policy' => "sandbox; default-src 'none'"];
        if (str_starts_with($path, 'work-orders/') && in_array($disk->mimeType($path), ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/bmp'], true)) {
            return $disk->response($path, null, $headers);
        }
        return $disk->download($path, null, $headers);
    }
}
