<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Teklifler
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('quote_number')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('items'); // [{product, description, qty, unit, unit_price, total}]
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('labor_cost', 12, 2)->default(0);
            $table->decimal('installation_cost', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(20); // KDV %20
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->string('payment_terms')->nullable();
            $table->date('validity_date')->nullable();
            $table->enum('status', ['draft', 'sent', 'approved', 'rejected', 'converted'])->default('draft');
            $table->text('notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->timestamps();
        });

        // Siparişler
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quote_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', [
                'confirmed',   // Sipariş Onaylandı
                'measured',    // Ölçü Alındı
                'in_progress', // Üretimde
                'ready',       // Montaja Hazır
                'installation',// Montaj
                'completed',   // Tamamlandı
                'cancelled',   // İptal
            ])->default('confirmed');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('deposit_amount', 12, 2)->default(0); // Kapora
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('remaining_amount', 12, 2)->default(0);
            $table->date('delivery_date')->nullable();
            $table->text('notes')->nullable();
            $table->text('address')->nullable(); // Montaj adresi
            $table->timestamps();
        });

        // İş Emirleri
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('work_order_number')->unique();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', [
                'confirmed',        // Sipariş Onaylandı
                'measured',         // Ölçü Alındı
                'material_ready',   // Malzeme Hazırlandı
                'cutting',          // Kesim ve Üretim
                'ready_to_install', // Montaja Hazır
                'installation',     // Montaj ve Teslimat
                'completed',        // Tamamlandı
            ])->default('confirmed');
            $table->json('items')->nullable(); // İş emri kalemleri
            $table->json('measurements')->nullable(); // Ölçüler
            $table->json('images')->nullable(); // Uygulama fotoğrafları
            $table->decimal('cost', 12, 2)->nullable(); // Maliyet
            $table->date('due_date')->nullable();
            $table->date('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->text('technical_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_orders');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('quotes');
    }
};
