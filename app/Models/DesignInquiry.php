<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DesignInquiry extends Model
{
    public const RETENTION_DAYS = 7;

    protected $fillable = ['code', 'ai_generation_id', 'customer_id', 'product_name', 'product_code', 'image_path', 'consented_at', 'expires_at', 'whatsapp_prepared_at', 'form_submitted_at', 'contacted_at'];

    protected function casts(): array
    {
        return ['consented_at' => 'datetime', 'expires_at' => 'datetime', 'whatsapp_prepared_at' => 'datetime', 'form_submitted_at' => 'datetime', 'contacted_at' => 'datetime'];
    }

    public function generation() { return $this->belongsTo(AiGeneration::class, 'ai_generation_id'); }
    public function customer() { return $this->belongsTo(Customer::class); }

    public function hasImage(): bool
    {
        return $this->expires_at->isFuture() && $this->image_path
            && str_starts_with($this->image_path, 'design-inquiries/')
            && Storage::disk('local')->exists($this->image_path);
    }

    public static function purgeExpiredImages(): void
    {
        static::where('expires_at', '<=', now())->whereNotNull('image_path')->chunkById(100, function ($records) {
            foreach ($records as $record) {
                if (!str_starts_with($record->image_path, 'design-inquiries/')) continue;
                $disk = Storage::disk('local');
                if (!$disk->exists($record->image_path) || $disk->delete($record->image_path)) {
                    $record->update(['image_path' => null]);
                }
            }
        });
    }
}
