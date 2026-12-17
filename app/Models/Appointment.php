<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'title', 'type', 'customer_id', 'order_id', 'assigned_to',
        'start_at', 'end_at', 'description', 'status', 'color',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public static function types(): array
    {
        return [
            'measurement'  => 'Ölçü Alma',
            'survey'       => 'Keşif Randevusu',
            'installation' => 'Montaj Tarihi',
            'delivery'     => 'Sipariş Teslimi',
            'meeting'      => 'Müşteri Görüşmesi',
            'payment'      => 'Ödeme Vadesi',
            'supplier'     => 'Tedarikçi Ödemesi',
            'reminder'     => 'Özel Hatırlatma',
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        return static::types()[$this->type] ?? 'Randevu';
    }

    public function isOverdue(): bool
    {
        return $this->status === 'pending' && $this->start_at->isPast();
    }
}
