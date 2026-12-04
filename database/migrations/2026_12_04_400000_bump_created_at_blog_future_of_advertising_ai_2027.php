<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'future-of-advertising-ai-2027';

    public function up(): void
    {
        DB::table('blogs')
            ->where('slug', $this->slug)
            ->update(['created_at' => now()]);
    }

    public function down(): void
    {
        // created_at cannot be reliably restored; no-op
    }
};
