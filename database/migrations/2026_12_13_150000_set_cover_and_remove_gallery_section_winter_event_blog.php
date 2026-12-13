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

    // The gallery section injected by previous migrations
    private string $galleryHtml = <<<'HTML'
<div style="margin: 24px 0;">
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="/storage/blogs/winter-event-gallery/winter-event-01.webp"
             alt="شركة تنظيم وتنفيذ الفعاليات الشتوية بالرياض والسعودية - فعاليات الشركات والجهات الحكومية"
             style="width:100%; display:block;">
    </div>
</div>
HTML;

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        // ── 1. Process image and set as hero / OG cover ───────────────────────
        $source      = base_path('resources/blog-assets/winter-event-gallery-01.jpg');
        $destination = storage_path('app/public/' . $this->coverPath);

        if (is_file($source)) {
            if (!is_dir(dirname($destination))) {
                mkdir(dirname($destination), 0755, true);
            }
            $manager = new ImageManager(new Driver());
            $manager->read($source)
                ->scale(width: 1200)
                ->encode(new AutoEncoder('webp', quality: 82))
                ->save($destination);

            DB::table('blogs')
                ->where('id', $blog->id)
                ->update(['cover' => $this->coverPath]);
        }

        // ── 2. Remove gallery section from both translations ──────────────────
        $arSection = '<h2>من أعمالنا: تنظيم وتنفيذ فعالية شتوية بالرياض</h2>' . "\n" . $this->galleryHtml . "\n\n";
        $enSection = '<h2>From Our Work: Winter Event Execution in Riyadh</h2>' . "\n" . $this->galleryHtml . "\n\n";

        foreach (['ar' => $arSection, 'en' => $enSection] as $locale => $section) {
            $t = DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->first();

            if ($t && str_contains($t->description, 'winter-event-01.webp')) {
                DB::table('blog_translations')
                    ->where('blog_id', $blog->id)
                    ->where('locale', $locale)
                    ->update(['description' => str_replace($section, '', $t->description)]);
            }
        }
    }

    public function down(): void
    {
        // Restore previous cover (from the original publish migration)
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if ($blog) {
            DB::table('blogs')
                ->where('id', $blog->id)
                ->update(['cover' => $this->coverPath]); // same path; original file restored manually if needed
        }
    }
};
