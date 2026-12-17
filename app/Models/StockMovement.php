<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'stock_item_id', 'type', 'quantity', 'sqm',
        'reason', 'work_order_id', 'created_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'sqm' => 'decimal:2',
        ];
    }

    public function stockItem()
    {
        return $this->belongsTo(StockItem::class);
    }

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'in'         => 'Stok Girişi',
            'out'        => 'Üretim Çıkışı',
            'adjustment' => 'Sayım Düzeltme',
            'waste'      => 'Fire / Atık',
            default      => 'Hareket',
        };
    }
}
