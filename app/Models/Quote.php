<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = [
        'quote_number', 'customer_id', 'created_by', 'items',
        'subtotal', 'discount_amount', 'discount_percent', 'labor_cost',
        'installation_cost', 'shipping_cost', 'tax_rate', 'tax_amount',
        'total', 'payment_terms', 'validity_date', 'status', 'notes', 'internal_notes',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'validity_date' => 'date',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'labor_cost' => 'decimal:2',
            'installation_cost' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($quote) {
            $quote->quote_number = static::generateNumber();
        });
    }

    public static function generateNumber(): string
    {
        $year = date('Y');
        $last = static::whereYear('created_at', $year)->max('id') ?? 0;
        return 'TKF-' . $year . '-' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function order()
    {
        return $this->hasOne(Order::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft'     => 'Taslak',
            'sent'      => 'Gönderildi',
            'approved'  => 'Onaylandı',
            'rejected'  => 'Reddedildi',
            'converted' => 'Siparişe Dönüştürüldü',
            default     => 'Bilinmiyor',
        };
    }

    public function calculateTotals(): void
    {
        $items = $this->items ?? [];
        $subtotal = collect($items)->sum('total');

        $discountAmount = $this->discount_percent > 0
            ? $subtotal * ($this->discount_percent / 100)
            : $this->discount_amount;

        $afterDiscount = $subtotal - $discountAmount;
        $extras = $this->labor_cost + $this->installation_cost + $this->shipping_cost;
        $taxableAmount = $afterDiscount + $extras;
        $taxAmount = $taxableAmount * ($this->tax_rate / 100);
        $total = $taxableAmount + $taxAmount;

        $this->update([
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'total' => $total,
        ]);
    }
}
