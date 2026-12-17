<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AiGeneration extends Model
{
    protected $fillable = [
        'session_id', 'ip_hash', 'product_id', 'product_name', 'model_used',
        'original_image_path', 'mask_image_path', 'generated_image_path',
        'has_mask', 'status', 'error_message', 'duration_ms',
        'estimated_cost_usd', 'api_completed', 'expires_at', 'cleaned_at',
    ];

    protected function casts(): array
    {
        return [
            'has_mask' => 'boolean',
        'api_completed' => 'boolean',
            'estimated_cost_usd' => 'decimal:4',
            'expires_at' => 'datetime',
            'cleaned_at' => 'datetime',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeSuccessful(Builder $query): Builder
    {
        return $query->where('status', 'success');
    }

    public function scopeQuotaUsed(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->where('status', 'success')->orWhere('api_completed', true));
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $query->where('status', 'failed');
    }

    public function scopeExpiredUnclaimed(Builder $query): Builder
    {
        return $query->whereNull('cleaned_at')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now());
    }
}
