<?php

namespace App\Console\Commands;

use App\Support\SiteImage;
use App\Support\ImageOptimizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class OptimizeSiteImages extends Command
{
    protected $signature = 'site:optimize-images';
    protected $description = 'Generate smaller WebP variants for public website images without modifying originals.';

    public function handle(): int
    {
        if (!function_exists('imagewebp')) { $this->error('GD WebP support is unavailable.'); return self::FAILURE; }
        $paths = glob(public_path('images/demo/*'), GLOB_NOSORT) ?: [];
        $disk = Storage::disk('public');
        foreach (SiteImage::PUBLIC_DIRECTORIES as $dir) {
            foreach ($disk->allFiles($dir) as $file) $paths[] = $disk->path($file);
        }
        $count = 0; $before = 0; $after = 0;
        foreach (array_unique($paths) as $path) {
            $stats = ImageOptimizer::optimize($path);
            if (!$stats) continue;
            $count++; $before += $stats[0]; $after += $stats[1];
        }
        $this->info(sprintf('%d optimized variants | originals %.2f MB | variants %.2f MB | saved %.1f%%', $count, $before / 1048576, $after / 1048576, $before ? (1 - $after / $before) * 100 : 0));
        return self::SUCCESS;
    }
}
