<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Gelir/Gider Kategorileri
        Schema::create('transaction_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['income', 'expense']);
            $table->string('color')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Finansal İşlemler (Ön Muhasebe)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['income', 'expense']);
            $table->foreignId('category_id')->nullable()->constrained('transaction_categories')->nullOnDelete();
            $table->string('description');
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['cash', 'bank_transfer', 'credit_card', 'check', 'other'])->default('cash');
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->boolean('is_deposit')->default(false); // Kapora mı?
            $table->boolean('is_collection')->default(false); // Tahsilat mı?
            $table->string('reference_number')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Stok Kalemleri
        Schema::create('stock_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('stone_type')->nullable();
            $table->string('color')->nullable();
            $table->string('thickness')->nullable(); // cm
            $table->decimal('width', 8, 2)->nullable(); // cm
            $table->decimal('height', 8, 2)->nullable(); // cm
            $table->decimal('total_sqm', 10, 2)->default(0); // Toplam m²
            $table->decimal('available_sqm', 10, 2)->default(0); // Kullanılabilir m²
            $table->integer('quantity')->default(0); // Plaka adedi
            $table->decimal('cost_price', 10, 2)->nullable(); // Alış fiyatı/m²
            $table->decimal('sale_price', 10, 2)->nullable(); // Satış fiyatı/m²
            $table->string('supplier')->nullable();
            $table->string('location')->nullable(); // Depo konumu
            $table->decimal('min_quantity', 10, 2)->default(0); // Kritik stok seviyesi
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Stok Hareketleri
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_item_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['in', 'out', 'adjustment', 'waste']);
            $table->decimal('quantity', 10, 2);
            $table->decimal('sqm', 10, 2)->nullable();
            $table->string('reason')->nullable();
            $table->foreignId('work_order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Takvim / Randevular
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', [
                'measurement',  // Ölçü Alma
                'survey',       // Keşif
                'installation', // Montaj
                'delivery',     // Teslim
                'meeting',      // Müşteri Görüşmesi
                'payment',      // Ödeme Vadesi
                'supplier',     // Tedarikçi Ödemesi
                'reminder',     // Özel Hatırlatma
            ])->default('reminder');
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->string('color')->nullable();
            $table->timestamps();
        });

        // Admin İşlem Kayıtları (Audit Log)
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_items');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('transaction_categories');
    }
};
