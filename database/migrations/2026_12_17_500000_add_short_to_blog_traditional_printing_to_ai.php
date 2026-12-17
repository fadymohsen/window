<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug    = 'traditional-printing-to-artificial-intelligence';
    private string $shortId = 'bYQWZExwXK0';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        $embed = $this->getEmbed();

        foreach (['ar', 'en'] as $locale) {
            $t = DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->first();

            if ($t && !str_contains($t->description, $this->shortId)) {
                DB::table('blog_translations')
                    ->where('blog_id', $blog->id)
                    ->where('locale', $locale)
                    ->update(['description' => $embed . "\n\n" . $t->description]);
            }
        }
    }

    public function down(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        $embed = $this->getEmbed();

        foreach (['ar', 'en'] as $locale) {
            $t = DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->first();

            if ($t && str_contains($t->description, $this->shortId)) {
                DB::table('blog_translations')
                    ->where('blog_id', $blog->id)
                    ->where('locale', $locale)
                    ->update([
                        'description' => preg_replace(
                            '/^' . preg_quote($embed, '/') . '\s*/s',
                            '',
                            $t->description
                        ),
                    ]);
            }
        }
    }

    private function getEmbed(): string
    {
        return <<<HTML
<div style="max-width: 360px; margin: 24px auto;">
    <div style="position: relative; padding-bottom: 177.78%; height: 0; border-radius: 12px; overflow: hidden;">
        <iframe src="https://www.youtube.com/embed/{$this->shortId}" title="Window Advertising Agency - AI and Smart Printing Signage Riyadh"
                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen></iframe>
    </div>
</div>
HTML;
    }
};
