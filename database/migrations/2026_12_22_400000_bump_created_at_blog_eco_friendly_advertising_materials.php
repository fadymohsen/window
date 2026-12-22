<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('blogs')
            ->where('slug', 'eco-friendly-advertising-materials')
            ->update(['created_at' => now()]);
    }

    public function down(): void
    {
        // created_at cannot be reliably restored; no-op
    }
};
