<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'service_id', 'location', 'year',
        'client', 'images', 'cover_image', 'is_featured', 'is_active',
        'sort_order', 'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->name);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getMainImageAttribute(): string
    {
        if ($this->cover_image) {
            return $this->cover_image;
        }
        $images = $this->images ?? [];
        return count($images) > 0 ? $images[0] : '/images/defaults/project-default.png';
    }
}
