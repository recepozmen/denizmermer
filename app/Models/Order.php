<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'customer_id', 'quote_id', 'service_id', 'created_by', 'status',
        'total_amount', 'deposit_amount', 'paid_amount', 'remaining_amount',
        'delivery_date', 'notes', 'address',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'total_amount' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($order) {
            $order->order_number = static::generateNumber();
        });
    }

    public static function generateNumber(): string
    {
        $year = date('Y');
        $last = static::whereYear('created_at', $year)->max('id') ?? 0;
        return 'SIP-' . $year . '-' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }

    public function scopeOverdue($query)
    {
        return $query->whereNotIn('status', ['completed', 'cancelled'])->whereDate('delivery_date', '<', today());
    }

    public function isOverdue(): bool
    {
        return $this->delivery_date !== null && !in_array($this->status, ['completed', 'cancelled']) && $this->delivery_date->lt(today());
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'confirmed'    => 'Sipariş Onaylandı',
            'measured'     => 'Ölçü Alındı',
            'in_progress'  => 'Üretimde',
            'ready'        => 'Montaja Hazır',
            'installation' => 'Montajda',
            'completed'    => 'Tamamlandı',
            'cancelled'    => 'İptal',
            default        => 'Bilinmiyor',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'confirmed'    => 'blue',
            'measured'     => 'yellow',
            'in_progress'  => 'orange',
            'ready'        => 'purple',
            'installation' => 'indigo',
            'completed'    => 'green',
            'cancelled'    => 'red',
            default        => 'gray',
        };
    }
}
