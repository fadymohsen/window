<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->boolean('is_published')->default(true)->after('slug');
        });

        // Hide specific blogs
        DB::table('blogs')
            ->whereIn('slug', [
                'future-of-advertising-ai-2027',
                'winter-event-management-riyadh',
            ])
            ->update(['is_published' => false]);
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn('is_published');
        });
    }
};
