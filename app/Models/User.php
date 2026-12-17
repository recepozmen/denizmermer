<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'role', 'is_active',
        'two_factor_secret', 'two_factor_confirmed_at', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Rol kontrolleri
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isOwner(): bool
    {
        return in_array($this->role, ['super_admin', 'owner']);
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }
        return $this->role === $roles;
    }

    public function getRoleLabel(): string
    {
        return match($this->role) {
            'super_admin' => 'Süper Admin',
            'owner'       => 'İşletme Sahibi',
            'staff'       => 'Personel',
            default       => 'Bilinmiyor',
        };
    }

    // İlişkiler
    public function customers()
    {
        return $this->hasMany(Customer::class, 'assigned_to');
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class, 'created_by');
    }
}
