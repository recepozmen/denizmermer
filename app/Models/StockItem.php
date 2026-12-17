<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockItem extends Model
{
    protected $fillable = [
        'name', 'stone_type', 'color', 'thickness', 'width', 'height',
        'total_sqm', 'available_sqm', 'quantity', 'cost_price', 'sale_price',
        'supplier', 'location', 'is_remnant', 'parent_material',
        'min_quantity', 'notes', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'width' => 'decimal:2',
            'height' => 'decimal:2',
            'total_sqm' => 'decimal:2',
            'available_sqm' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'min_quantity' => 'decimal:2',
            'is_remnant' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class)->latest();
    }

    public function isLowStock(): bool
    {
        return $this->available_sqm <= $this->min_quantity;
    }
}
