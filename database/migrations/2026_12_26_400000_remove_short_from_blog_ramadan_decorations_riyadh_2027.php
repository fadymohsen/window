<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug    = 'ramadan-decorations-riyadh-2027';
    private string $videoId = 'llt7xeo7hjA';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        foreach (['ar', 'en'] as $locale) {
            $translation = DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->first();

            if (!$translation || !str_contains($translation->description, $this->videoId)) {
                continue;
            }

            $description = preg_replace(
                '/<div[^>]*>[\s\S]*?youtube\.com\/embed\/' . preg_quote($this->videoId, '/') . '[\s\S]*?<\/div>\s*<\/div>\s*<\/div>\s*/U',
                '',
                $translation->description
            );

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->update(['description' => $description]);
        }
    }

    public function down(): void {}
};
