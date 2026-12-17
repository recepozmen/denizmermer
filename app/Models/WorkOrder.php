<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $fillable = [
        'work_order_number', 'order_id', 'customer_id', 'assigned_to',
        'status', 'items', 'measurements', 'images', 'cost',
        'due_date', 'completed_at', 'notes', 'technical_notes',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'measurements' => 'array',
            'images' => 'array',
            'cost' => 'decimal:2',
            'due_date' => 'date',
            'completed_at' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($wo) {
            if (empty($wo->work_order_number)) {
                $wo->work_order_number = static::generateNumber();
            }
        });
    }

    public static function generateNumber(): string
    {
        $year = date('Y');
        $last = static::whereYear('created_at', $year)->max('id') ?? 0;
        return 'IE-' . $year . '-' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public static function statuses(): array
    {
        return [
            'confirmed'        => 'Sipariş Onaylandı',
            'measured'         => 'Ölçü Alındı',
            'material_ready'   => 'Malzeme Hazırlandı',
            'cutting'          => 'Kesim ve Üretim',
            'ready_to_install' => 'Montaja Hazır',
            'installation'     => 'Montaj ve Teslimat',
            'completed'        => 'Tamamlandı',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return static::statuses()[$this->status] ?? 'Bilinmiyor';
    }
}
