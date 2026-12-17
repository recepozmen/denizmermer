<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'type', 'category_id', 'description', 'amount', 'payment_method',
        'customer_id', 'order_id', 'date', 'is_deposit', 'is_collection',
        'reference_number', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date',
            'is_deposit' => 'boolean',
            'is_collection' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(TransactionCategory::class, 'category_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'cash'          => 'Nakit',
            'bank_transfer' => 'Havale / EFT',
            'credit_card'   => 'Kredi Kartı',
            'check'         => 'Çek / Senet',
            default         => 'Diğer',
        };
    }
}
