<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Customer extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'phone', 'email', 'address', 'city',
        'district', 'status', 'source', 'service_interest', 'measurement_notes',
        'notes', 'kvkk_approved_ip', 'kvkk_approved_at',
        'total_sales', 'total_paid', 'is_active', 'assigned_to', 'last_contact_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'total_sales' => 'decimal:2',
            'total_paid' => 'decimal:2',
            'last_contact_at' => 'datetime',
            'kvkk_approved_at' => 'datetime',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'new'       => 'Yeni Talep',
            'contacted' => 'Görüşüldü',
            'surveyed'  => 'Keşif ve Ölçü',
            'quoted'    => 'Teklif Verildi',
            'confirmed' => 'Satış Onaylandı',
            'completed' => 'Tamamlandı',
            'rejected'  => 'Olumsuz',
            default     => 'Bilinmiyor',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'new'       => 'blue',
            'contacted' => 'yellow',
            'surveyed'  => 'orange',
            'quoted'    => 'purple',
            'confirmed' => 'green',
            'completed' => 'emerald',
            'rejected'  => 'red',
            default     => 'gray',
        };
    }

    public function getBalanceAttribute(): float
    {
        return $this->total_sales - $this->total_paid;
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes_history()
    {
        return $this->hasMany(CustomerNote::class)->latest();
    }

    public function files()
    {
        return $this->hasMany(CustomerFile::class);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
