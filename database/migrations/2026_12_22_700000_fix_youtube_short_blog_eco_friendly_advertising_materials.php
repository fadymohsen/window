<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug    = 'eco-friendly-advertising-materials';
    private string $videoId = 'tmzHWPrlHDw';

    private function getEmbed(): string
    {
        return '<div style="max-width: 360px; margin: 24px auto;">'
            . '<div style="position: relative; padding-bottom: 177.78%; height: 0; border-radius: 12px; overflow: hidden;">'
            . '<iframe src="https://www.youtube.com/embed/' . $this->videoId . '" title="Window Advertising Agency - Eco-Friendly Advertising Materials Saudi Arabia"'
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

            $description = $translation->description;

            // Remove any previously inserted embed for this video to avoid duplication
            if (str_contains($description, 'youtube.com/embed/' . $this->videoId)) {
                $description = str_replace('youtube.com/embed/' . $this->videoId, '__PLACEHOLDER__', $description);
                $description = preg_replace('/<div[^>]*>[\s\S]*?__PLACEHOLDER__[\s\S]*?<\/div>\s*<\/div>\s*<\/div>/U', '', $description);
                $description = str_replace('__PLACEHOLDER__', 'youtube.com/embed/' . $this->videoId, $description);

                // If still present after cleanup, skip
                if (str_contains($description, 'youtube.com/embed/' . $this->videoId)) {
                    continue;
                }
            }

            // Insert before the first <h2>, or prepend if no <h2>
            $pos = strpos($description, '<h2>');
            if ($pos !== false) {
                $description = substr($description, 0, $pos)
                    . $this->getEmbed() . "\n\n"
                    . substr($description, $pos);
            } else {
                $description = $this->getEmbed() . "\n\n" . $description;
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
