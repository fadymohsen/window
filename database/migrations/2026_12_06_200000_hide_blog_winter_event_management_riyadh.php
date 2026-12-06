<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'winter-event-management-riyadh';

    public function up(): void
    {
        DB::table('blogs')
            ->where('slug', $this->slug)
            ->update(['is_published' => false]);
    }

    public function down(): void
    {
        DB::table('blogs')
            ->where('slug', $this->slug)
            ->update(['is_published' => true]);
    }
};
