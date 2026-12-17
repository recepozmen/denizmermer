<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Stok tablosuna parça/artık taş ve görsel alanı ekle
        Schema::table('stock_items', function (Blueprint $table) {
            $table->boolean('is_remnant')->default(false)->after('location');
            $table->string('parent_material')->nullable()->after('is_remnant');
            $table->text('notes')->nullable()->after('min_quantity');
        });

        // Tedarikçi Borçları
        Schema::create('supplier_debts', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('description');
            $table->decimal('total_amount', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->enum('status', ['unpaid', 'partial', 'paid'])->default('unpaid');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // İletişim Formu Mesajları
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip')->nullable();
            $table->timestamps();
        });

        // Müşteriye keşif/ölçü bilgileri için alan ekle
        Schema::table('customers', function (Blueprint $table) {
            $table->text('measurement_notes')->nullable()->after('service_interest');
            $table->string('kvkk_approved_ip')->nullable()->after('notes');
            $table->timestamp('kvkk_approved_at')->nullable()->after('kvkk_approved_ip');
        });

        // Siparişe hizmet bilgisi bağlama (hizmet bazlı kârlılık & performans raporları için)
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->after('quote_id')->constrained('services')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('service_id');
        });
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['measurement_notes', 'kvkk_approved_ip', 'kvkk_approved_at']);
        });
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('supplier_debts');
        Schema::table('stock_items', function (Blueprint $table) {
            $table->dropColumn(['is_remnant', 'parent_material', 'notes']);
        });
    }
};
