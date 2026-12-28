<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug    = 'nfc-printing-smart-products-riyadh-saudi-arabia';
    private string $videoId = 'iS4yT7f_bNw';

    private function getEmbed(): string
    {
        return '<div style="max-width: 360px; margin: 24px auto;">'
            . '<div style="position: relative; padding-bottom: 177.78%; height: 0; border-radius: 12px; overflow: hidden;">'
            . '<iframe src="https://www.youtube.com/embed/' . $this->videoId . '" title="Window Advertising Agency - NFC Printing Smart Products Riyadh"'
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

            if (!$translation || str_contains($translation->description, $this->videoId)) {
                continue;
            }

            $description = $translation->description;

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

            if ($translation && str_contains($translation->description, $this->videoId)) {
                $description = preg_replace(
                    '/<div[^>]*>\s*<div[^>]*>\s*<iframe[^>]*youtube\.com\/embed\/' . preg_quote($this->videoId, '/') . '[^>]*><\/iframe>\s*<\/div>\s*<\/div>\s*/U',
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
