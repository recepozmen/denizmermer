<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'service', 'city',
        'message', 'is_read', 'is_converted', 'customer_id', 'ip', 'page',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'is_converted' => 'boolean',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
