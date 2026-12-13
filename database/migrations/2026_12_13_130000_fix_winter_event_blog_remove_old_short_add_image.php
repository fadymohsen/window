<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\AutoEncoder;
use Intervention\Image\ImageManager;

return new class extends Migration
{
    private string $slug      = 'winter-event-management-riyadh';
    private string $imagePath = 'blogs/winter-event-gallery/winter-event-01.webp';

    // The broken first short — exact HTML from the original publish migration
    private string $oldEmbed = <<<'HTML'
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
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        // ── 1. Process and store image if not already there ───────────────────
        $destination = storage_path('app/public/' . $this->imagePath);
        if (!is_file($destination)) {
            $source = base_path('resources/blog-assets/winter-event-gallery-01.jpg');
            if (is_file($source)) {
                if (!is_dir(dirname($destination))) {
                    mkdir(dirname($destination), 0755, true);
                }
                $manager = new ImageManager(new Driver());
                $manager->read($source)
                    ->scale(width: 1200)
                    ->encode(new AutoEncoder('webp', quality: 82))
                    ->save($destination);
            }
        }

        $galleryHtml = $this->getGalleryHtml();

        foreach (['ar', 'en'] as $locale) {
            $t = DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->first();

            if (!$t) {
                continue;
            }

            $content = $t->description;

            // ── 2. Remove old broken embed (with trailing newlines) ────────────
            $content = preg_replace(
                '/^' . preg_quote($this->oldEmbed, '/') . '\s*/s',
                '',
                $content
            );

            // ── 3. Add gallery image before FAQ section if not already present ─
            if (!str_contains($content, 'winter-event-01.webp')) {
                $arAnchor = '<h2>الأسئلة الشائعة حول تنظيم الفعاليات الشتوية</h2>';
                $enAnchor = '<h2>Frequently Asked Questions About Winter Event Management</h2>';

                if ($locale === 'ar' && str_contains($content, $arAnchor)) {
                    $section = '<h2>من أعمالنا: تنظيم وتنفيذ فعالية شتوية بالرياض</h2>' . "\n" . $galleryHtml;
                    $content = str_replace($arAnchor, $section . "\n\n" . $arAnchor, $content);
                } elseif ($locale === 'en' && str_contains($content, $enAnchor)) {
                    $section = '<h2>From Our Work: Winter Event Execution in Riyadh</h2>' . "\n" . $galleryHtml;
                    $content = str_replace($enAnchor, $section . "\n\n" . $enAnchor, $content);
                }
            }

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->update(['description' => $content]);
        }
    }

    public function down(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        $galleryHtml = $this->getGalleryHtml();

        foreach (['ar', 'en'] as $locale) {
            $t = DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->first();

            if (!$t) {
                continue;
            }

            $content = $t->description;

            // Restore old embed at the top
            if (!str_contains($content, 'IDmfifJVAs4')) {
                $content = $this->oldEmbed . "\n\n" . $content;
            }

            // Remove gallery sections
            $content = str_replace('<h2>من أعمالنا: تنظيم وتنفيذ فعالية شتوية بالرياض</h2>' . "\n" . $galleryHtml . "\n\n", '', $content);
            $content = str_replace('<h2>From Our Work: Winter Event Execution in Riyadh</h2>' . "\n" . $galleryHtml . "\n\n", '', $content);

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->update(['description' => $content]);
        }
    }

    private function getGalleryHtml(): string
    {
        $imgPath = '/storage/blogs/winter-event-gallery/winter-event-01.webp';

        return <<<HTML
<div style="margin: 24px 0;">
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$imgPath}"
             alt="شركة تنظيم وتنفيذ الفعاليات الشتوية بالرياض والسعودية - فعاليات الشركات والجهات الحكومية"
             style="width:100%; display:block;">
    </div>
</div>
HTML;
    }
};
