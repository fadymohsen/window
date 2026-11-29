<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'best-advertising-companies-saudi-arabia-2027';
    private string $videoId = 'JvuCIrqiYAg';

    private function getVideoEmbed(): string
    {
        return '<div style="max-width: 360px; margin: 24px auto;">'
            . '<div style="position: relative; padding-bottom: 177.78%; height: 0; border-radius: 12px; overflow: hidden;">'
            . '<iframe src="https://www.youtube.com/embed/' . $this->videoId . '?rel=0" title="Window Advertising Agency"'
            . ' style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"'
            . ' frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"'
            . ' allowfullscreen></iframe>'
            . '</div>'
            . '</div>';
    }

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

            if (!$translation) {
                continue;
            }

            // Remove any previously inserted embed for this video (from migration 900000)
            $description = str_replace('youtube.com/embed/' . $this->videoId, '__PLACEHOLDER__', $translation->description);
            $description = preg_replace('/<div[^>]*>[\s\S]*?__PLACEHOLDER__[\s\S]*?<\/div>\s*<\/div>\s*<\/div>/U', '', $description);
            $description = str_replace('__PLACEHOLDER__', 'youtube.com/embed/' . $this->videoId, $description);

            // If still present after attempted cleanup, skip
            if (str_contains($description, 'youtube.com/embed/' . $this->videoId)) {
                // Already embedded cleanly, just update in case of formatting issues
                DB::table('blog_translations')
                    ->where('blog_id', $blog->id)
                    ->where('locale', $locale)
                    ->update(['description' => $description]);
                continue;
            }

            // Insert before the first <h2>
            $pos = strpos($description, '<h2>');
            if ($pos !== false) {
                $description = substr($description, 0, $pos)
                    . $this->getVideoEmbed() . "\n\n"
                    . substr($description, $pos);
            } else {
                $description = $this->getVideoEmbed() . "\n\n" . $description;
            }

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->update(['description' => $description]);
        }
    }

    public function down(): void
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

            if ($translation && str_contains($translation->description, 'youtube.com/embed/' . $this->videoId)) {
                $description = preg_replace(
                    '/<div[^>]*>[\s\S]*?youtube\.com\/embed\/' . $this->videoId . '[\s\S]*?<\/div>\s*<\/div>\s*<\/div>\n*/U',
                    '',
                    $translation->description
                );
                DB::table('blog_translations')
                    ->where('blog_id', $blog->id)
                    ->where('locale', $locale)
                    ->update(['description' => $description]);
            }
        }
    }
};
