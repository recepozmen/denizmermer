<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFile extends Model
{
    protected $fillable = ['customer_id', 'name', 'path', 'type', 'size', 'description'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
