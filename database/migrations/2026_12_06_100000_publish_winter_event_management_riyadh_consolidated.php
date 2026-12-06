<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\AutoEncoder;
use Intervention\Image\ImageManager;

return new class extends Migration
{
    private string $slug      = 'winter-event-management-riyadh';
    private string $coverPath = 'blogs/covers/winter-event-management-riyadh.webp';

    private string $videoEmbed = <<<'HTML'
<div style="max-width: 360px; margin: 24px auto;">
    <div style="position: relative; padding-bottom: 177.78%; height: 0; border-radius: 12px; overflow: hidden;">
        <iframe src="https://www.youtube.com/embed/IDmfifJVAs4" title="Window Advertising Agency"
                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen></iframe>
    </div>
</div>
HTML;

    public function up(): void
    {
        // ── 1. Publish / create the blog ─────────────────────────────────────
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();

        if ($blog) {
            DB::table('blogs')->where('id', $blog->id)->update([
                'is_published' => true,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
            $blogId = $blog->id;
        } else {
            $blogId = DB::table('blogs')->insertGetId([
                'slug'         => $this->slug,
                'cover'        => null,
                'user_id'      => null,
                'is_published' => true,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        // ── 2. Cover image ────────────────────────────────────────────────────
        $source = base_path('resources/blog-assets/winter-event-management-riyadh.jpg');
        if (is_file($source)) {
            $destination = storage_path('app/public/' . $this->coverPath);
            if (!is_dir(dirname($destination))) {
                mkdir(dirname($destination), 0755, true);
            }
            $manager = new ImageManager(new Driver());
            $manager->read($source)
                ->scale(height: 450)
                ->encode(new AutoEncoder('webp', quality: 75))
                ->save($destination);
            DB::table('blogs')->where('id', $blogId)->update(['cover' => $this->coverPath]);
        }

        // ── 3. Prepend YouTube Short to Arabic translation ────────────────────
        $ar = DB::table('blog_translations')
            ->where('blog_id', $blogId)
            ->where('locale', 'ar')
            ->first();

        if ($ar && !str_contains($ar->description, 'IDmfifJVAs4')) {
            DB::table('blog_translations')
                ->where('blog_id', $blogId)
                ->where('locale', 'ar')
                ->update(['description' => $this->videoEmbed . "\n\n" . $ar->description]);
        }

        // ── 4. Prepend YouTube Short to English translation ───────────────────
        $en = DB::table('blog_translations')
            ->where('blog_id', $blogId)
            ->where('locale', 'en')
            ->first();

        if ($en && !str_contains($en->description, 'IDmfifJVAs4')) {
            DB::table('blog_translations')
                ->where('blog_id', $blogId)
                ->where('locale', 'en')
                ->update(['description' => $this->videoEmbed . "\n\n" . $en->description]);
        }
    }

    public function down(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        DB::table('blogs')->where('id', $blog->id)->update(['is_published' => false]);

        foreach (['ar', 'en'] as $locale) {
            $t = DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->first();

            if ($t && str_contains($t->description, 'IDmfifJVAs4')) {
                DB::table('blog_translations')
                    ->where('blog_id', $blog->id)
                    ->where('locale', $locale)
                    ->update([
                        'description' => preg_replace(
                            '/^' . preg_quote($this->videoEmbed, '/') . '\s*/s',
                            '',
                            $t->description
                        ),
                    ]);
            }
        }

        $fullPath = storage_path('app/public/' . $this->coverPath);
        if (is_file($fullPath)) {
            unlink($fullPath);
        }

        DB::table('blogs')->where('id', $blog->id)->update(['cover' => null]);
    }
};
