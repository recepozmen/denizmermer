<?php

use App\Support\LocalSeoDefaults;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $now = now();
        foreach (LocalSeoDefaults::settings() as $setting) {
            $exists = DB::table('site_settings')->where('key', $setting['key'])->exists();
            DB::table('site_settings')->updateOrInsert(['key' => $setting['key']], $setting + ['updated_at' => $now] + ($exists ? [] : ['created_at' => $now]));
        }
        // Replace only the original hero copy; don't overwrite a later custom design.
        DB::table('page_sections')->where('page', 'home')->where('section_key', 'hero')
            ->where('title', "1995'ten Bugüne Gelen Ustalık.")
            ->update(['title' => LocalSeoDefaults::HERO_TITLE, 'subtitle' => LocalSeoDefaults::HERO_SUBTITLE, 'content' => LocalSeoDefaults::HERO_CONTENT, 'updated_at' => $now]);
    }

    public function down(): void
    {
        // Business information is intentional user data. Do not restore an inaccurate demo address.
    }
};
