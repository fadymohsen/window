<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Bring both blogs to the top of the created_at-ordered listing
        DB::table('blogs')
            ->where('slug', 'traditional-printing-to-artificial-intelligence')
            ->update(['created_at' => now()]);

        DB::table('blogs')
            ->where('slug', 'window-agency-kashta-festival-organization')
            ->update(['created_at' => now()->addSecond()]);
    }

    public function down(): void
    {
        // created_at cannot be reliably restored; no-op
    }
};
