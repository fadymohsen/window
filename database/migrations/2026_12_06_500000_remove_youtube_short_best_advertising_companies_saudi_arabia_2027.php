<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'best-advertising-companies-saudi-arabia-2027';

    // All known Short IDs that may be embedded in this blog
    private array $videoIds = ['JvuCIrqiYAg', 'IDmfifJVAs4'];

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->whereIn('locale', ['ar', 'en'])
            ->get()
            ->each(function ($t) {
                $description = $t->description;

                foreach ($this->videoIds as $videoId) {
                    $description = preg_replace(
                        '/<div[^>]*>\s*<div[^>]*padding-bottom:\s*177[^>]*>.*?' . preg_quote($videoId, '/') . '.*?<\/div>\s*<\/div>\s*/s',
                        '',
                        $description
                    );
                }

                if ($description !== $t->description) {
                    DB::table('blog_translations')
                        ->where('blog_id', $t->blog_id)
                        ->where('locale', $t->locale)
                        ->update(['description' => ltrim($description)]);
                }
            });
    }

    public function down(): void
    {
        // No-op — video was unavailable; no point restoring it
    }
};
