<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerNote extends Model
{
    protected $fillable = ['customer_id', 'user_id', 'content', 'type', 'attachments'];

    protected function casts(): array
    {
        return ['attachments' => 'array'];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'call'     => 'Telefon Görüşmesi',
            'visit'    => 'Yerinde Keşif / Ziyaret',
            'whatsapp' => 'WhatsApp Mesajı',
            'email'    => 'E-posta',
            default    => 'Not',
        };
    }
}
