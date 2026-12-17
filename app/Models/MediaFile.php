<?php

namespace App\Models;

use App\Support\SiteImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MediaFile extends Model
{
    protected $fillable = [
        'name', 'path', 'disk', 'mime_type', 'type',
        'size', 'width', 'height', 'alt_text', 'caption', 'uploaded_by',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->path, 'http') || str_starts_with($this->path, '/')) {
            return $this->path;
        }
        return asset('storage/' . $this->path);
    }

    public function getFormattedSizeAttribute(): string
    {
        return self::formatSize($this->size);
    }

    public function getPreviewUrlAttribute(): string
    {
        return $this->type === 'image' ? SiteImage::url($this->url) : $this->url;
    }

    public function getOptimizedSizeAttribute(): ?string
    {
        if ($this->type !== 'image' || $this->disk !== 'public' || !SiteImage::canOptimize($this->path) || $this->preview_url === $this->url) return null;
        $variant = SiteImage::variant($this->path);
        $disk = Storage::disk('public');
        return $disk->exists($variant) ? self::formatSize($disk->size($variant)) : null;
    }

    private static function formatSize(?int $size): string
    {
        if (!$size) return '0 B';
        $units = ['B', 'KB', 'MB', 'GB'];
        $power = min(count($units) - 1, floor(log($size, 1024)));
        return round($size / pow(1024, $power), 1) . ' ' . $units[$power];
    }
}
