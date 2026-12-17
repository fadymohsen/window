<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fix /ar/contacts → /ar/contact and /en/contacts → /en/contact
        // in all blog translation descriptions.
        // The original migration 2026_05_04_900000 incorrectly swapped these.
        DB::table('blog_translations')
            ->where('description', 'like', '%/ar/contacts"%')
            ->update([
                'description' => DB::raw("REPLACE(description, '/ar/contacts\"', '/ar/contact\"')"),
            ]);

        DB::table('blog_translations')
            ->where('description', 'like', '%/en/contacts"%')
            ->update([
                'description' => DB::raw("REPLACE(description, '/en/contacts\"', '/en/contact\"')"),
            ]);
    }

    public function down(): void
    {
        DB::table('blog_translations')
            ->where('description', 'like', '%/ar/contact"%')
            ->update([
                'description' => DB::raw("REPLACE(description, '/ar/contact\"', '/ar/contacts\"')"),
            ]);

        DB::table('blog_translations')
            ->where('description', 'like', '%/en/contact"%')
            ->update([
                'description' => DB::raw("REPLACE(description, '/en/contact\"', '/en/contacts\"')"),
            ]);
    }
};
