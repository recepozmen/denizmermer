<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ai_generations', fn (Blueprint $table) => $table->boolean('api_completed')->default(false));
        DB::table('ai_generations')->where('status', 'success')->update(['api_completed' => true]);
    }

    public function down(): void
    {
        Schema::table('ai_generations', fn (Blueprint $table) => $table->dropColumn('api_completed'));
    }
};
