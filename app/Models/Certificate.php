<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'title', 'description', 'image', 'issued_by',
        'issued_at', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'is_active' => 'boolean',
        ];
    }
}
