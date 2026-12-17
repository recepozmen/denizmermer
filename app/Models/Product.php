<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'product_code', 'category_id', 'stone_type',
        'color', 'surface', 'thickness', 'dimensions', 'origin',
        'usage_areas', 'images', 'ai_reference_image', 'description', 'price', 'price_unit',
        'is_price_visible', 'stock_status', 'stock_quantity', 'is_active',
        'is_featured', 'view_count', 'meta_title', 'meta_description', 'og_image',
    ];

    protected function casts(): array
    {
        return [
            'usage_areas' => 'array',
            'images' => 'array',
            'is_price_visible' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'product_service');
    }

    public function incrementViews(): void
    {
        static::withoutTimestamps(fn () => $this->increment('view_count'));
    }

    public function getCoverImageAttribute(): string
    {
        $images = $this->images;
        return $images && count($images) > 0
            ? $images[0]
            : asset('images/placeholder-marble.jpg');
    }
}

