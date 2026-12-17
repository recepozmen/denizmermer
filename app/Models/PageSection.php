<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PageSection extends Model
{
    protected $fillable = [
        'page', 'section_key', 'title', 'subtitle', 'content',
        'image', 'is_visible', 'sort_order', 'settings',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'settings' => 'array',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }
}
