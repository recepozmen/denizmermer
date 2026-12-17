<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Müşteriler (CRM)
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->enum('status', [
                'new',        // Yeni Talep
                'contacted',  // Görüşüldü
                'surveyed',   // Keşif ve Ölçü
                'quoted',     // Teklif Verildi
                'confirmed',  // Satış Onaylandı
                'completed',  // Tamamlandı
                'rejected',   // Olumsuz
            ])->default('new');
            $table->string('source')->nullable(); // Web, referans, sosyal medya, etc.
            $table->string('service_interest')->nullable(); // İlgilendiği hizmet
            $table->text('notes')->nullable();
            $table->decimal('total_sales', 12, 2)->default(0);
            $table->decimal('total_paid', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_contact_at')->nullable();
            $table->timestamps();
        });

        // Müşteri Görüşme Notları
        Schema::create('customer_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('content');
            $table->enum('type', ['note', 'call', 'visit', 'whatsapp', 'email'])->default('note');
            $table->json('attachments')->nullable();
            $table->timestamps();
        });

        // Müşteri Dosyaları
        Schema::create('customer_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('path');
            $table->string('type')->nullable();
            $table->integer('size')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Teklif Formundan Gelen Talepler
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('service')->nullable();
            $table->string('city')->nullable();
            $table->text('message')->nullable();
            $table->boolean('is_read')->default(false);
            $table->boolean('is_converted')->default(false); // Müşteriye dönüştürüldü mü?
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip')->nullable();
            $table->string('page')->nullable(); // Hangi sayfadan geldi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
        Schema::dropIfExists('customer_files');
        Schema::dropIfExists('customer_notes');
        Schema::dropIfExists('customers');
    }
};
