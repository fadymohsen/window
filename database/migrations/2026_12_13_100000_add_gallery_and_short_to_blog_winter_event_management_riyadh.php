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
    private string $shortId   = 'R8jmTUpnXJA';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        // ── 1. Process and store the gallery image ────────────────────────────
        $source = base_path('resources/blog-assets/winter-event-gallery-01.jpg');
        if (is_file($source)) {
            $destination = storage_path('app/public/' . $this->imagePath);
            if (!is_dir(dirname($destination))) {
                mkdir(dirname($destination), 0755, true);
            }
            $manager = new ImageManager(new Driver());
            $manager->read($source)
                ->scale(width: 1200)
                ->encode(new AutoEncoder('webp', quality: 82))
                ->save($destination);
        }

        $youtubeEmbed = $this->getYoutubeEmbed();
        $galleryHtml  = $this->getGalleryHtml();

        // ── 2. Arabic ─────────────────────────────────────────────────────────
        $ar = DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->where('locale', 'ar')
            ->first();

        if ($ar) {
            $arContent = $ar->description;

            // Add YouTube Short after the first closing </div>\n\n (after existing embed)
            if (!str_contains($arContent, $this->shortId)) {
                $marker = '</div>' . "\n\n";
                $pos    = strpos($arContent, $marker);
                if ($pos !== false) {
                    $insertAt  = $pos + strlen($marker);
                    $arContent = substr($arContent, 0, $insertAt) . $youtubeEmbed . "\n\n" . substr($arContent, $insertAt);
                } else {
                    $arContent = $youtubeEmbed . "\n\n" . $arContent;
                }
            }

            // Add gallery before FAQ section
            $arAnchor = '<h2>الأسئلة الشائعة حول تنظيم الفعاليات الشتوية</h2>';
            if (!str_contains($arContent, 'winter-event-01.webp') && str_contains($arContent, $arAnchor)) {
                $arSection = '<h2>من أعمالنا: تنظيم وتنفيذ فعالية شتوية بالرياض</h2>' . "\n" . $galleryHtml;
                $arContent = str_replace($arAnchor, $arSection . "\n\n" . $arAnchor, $arContent);
            }

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'ar')
                ->update(['description' => $arContent]);
        }

        // ── 3. English ────────────────────────────────────────────────────────
        $en = DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->where('locale', 'en')
            ->first();

        if ($en) {
            $enContent = $en->description;

            // Add YouTube Short after the first closing </div>\n\n (after existing embed)
            if (!str_contains($enContent, $this->shortId)) {
                $marker = '</div>' . "\n\n";
                $pos    = strpos($enContent, $marker);
                if ($pos !== false) {
                    $insertAt  = $pos + strlen($marker);
                    $enContent = substr($enContent, 0, $insertAt) . $youtubeEmbed . "\n\n" . substr($enContent, $insertAt);
                } else {
                    $enContent = $youtubeEmbed . "\n\n" . $enContent;
                }
            }

            // Add gallery before FAQ section
            $enAnchor = '<h2>Frequently Asked Questions About Winter Event Management</h2>';
            if (!str_contains($enContent, 'winter-event-01.webp') && str_contains($enContent, $enAnchor)) {
                $enSection = '<h2>From Our Work: Winter Event Execution in Riyadh</h2>' . "\n" . $galleryHtml;
                $enContent = str_replace($enAnchor, $enSection . "\n\n" . $enAnchor, $enContent);
            }

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'en')
                ->update(['description' => $enContent]);
        }
    }

    public function down(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        $youtubeEmbed = $this->getYoutubeEmbed();
        $galleryHtml  = $this->getGalleryHtml();

        foreach (['ar', 'en'] as $locale) {
            $t = DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->first();

            if (!$t) {
                continue;
            }

            $content = $t->description;
            $content = str_replace($youtubeEmbed . "\n\n", '', $content);
            $content = str_replace('<h2>من أعمالنا: تنظيم وتنفيذ فعالية شتوية بالرياض</h2>' . "\n" . $galleryHtml . "\n\n", '', $content);
            $content = str_replace('<h2>From Our Work: Winter Event Execution in Riyadh</h2>' . "\n" . $galleryHtml . "\n\n", '', $content);

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->update(['description' => $content]);
        }

        $fullPath = storage_path('app/public/' . $this->imagePath);
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }

    private function getYoutubeEmbed(): string
    {
        return <<<HTML
<div style="max-width: 360px; margin: 24px auto;">
    <div style="position: relative; padding-bottom: 177.78%; height: 0; border-radius: 12px; overflow: hidden;">
        <iframe src="https://www.youtube.com/embed/{$this->shortId}" title="Window Advertising Agency - Winter Events"
                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen></iframe>
    </div>
</div>
HTML;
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
