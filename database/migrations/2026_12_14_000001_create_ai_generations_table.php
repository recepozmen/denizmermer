<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_generations', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 120)->index();
            $table->string('ip_hash', 64)->index();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->string('model_used', 120);
            $table->string('original_image_path');
            $table->string('mask_image_path')->nullable();
            $table->string('generated_image_path')->nullable();
            $table->boolean('has_mask')->default(false);
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->integer('duration_ms')->nullable();
            $table->decimal('estimated_cost_usd', 8, 4)->default(0);
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamp('cleaned_at')->nullable();
            $table->timestamps();
        });

        // Varsayılan Yapay Zekâ ayarlarını ekle
        $aiSettings = [
            ['key' => 'ai_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'ai', 'label' => 'Yapay Zekâ Modülü Aktif'],
            ['key' => 'ai_user_daily_limit', 'value' => '3', 'type' => 'number', 'group' => 'ai', 'label' => 'Kullanıcı Başına Günlük Deneme Limiti'],
            ['key' => 'ai_daily_limit', 'value' => '100', 'type' => 'number', 'group' => 'ai', 'label' => 'Site Geneli Günlük Üretim Limiti'],
            ['key' => 'ai_monthly_limit', 'value' => '1000', 'type' => 'number', 'group' => 'ai', 'label' => 'Site Geneli Aylık Üretim Limiti'],
            ['key' => 'ai_retention_hours', 'value' => '24', 'type' => 'number', 'group' => 'ai', 'label' => 'Geçici Fotoğraf Saklama Süresi (Saat)'],
            ['key' => 'ai_estimated_cost_usd', 'value' => '0.0390', 'type' => 'number', 'group' => 'ai', 'label' => 'Görsel Başına Tahmini API Maliyeti (USD)'],
            ['key' => 'ai_model_override', 'value' => '', 'type' => 'text', 'group' => 'ai', 'label' => 'Özel Gemini Model Adı (Boş ise .env kullanılır)'],
        ];

        $now = now();
        foreach ($aiSettings as $item) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $item['key']],
                array_merge($item, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // Üst menüye "Yapay Zekâ ile Tasarla" bağlantısını ekle (yoksa)
        $menuRow = DB::table('site_settings')->where('key', 'header_menu')->first();
        if ($menuRow && $menuRow->value) {
            $menu = json_decode($menuRow->value, true);
            if (is_array($menu)) {
                $exists = collect($menu)->contains(fn ($m) => ($m['url'] ?? '') === '/yapay-zeka-ile-tasarla');
                if (!$exists) {
                    $menu[] = ['label' => 'Yapay Zekâ ile Tasarla', 'url' => '/yapay-zeka-ile-tasarla'];
                    DB::table('site_settings')->where('key', 'header_menu')->update([
                        'value' => json_encode($menu, JSON_UNESCAPED_UNICODE),
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_generations');
        DB::table('site_settings')->where('group', 'ai')->delete();
    }
};
