<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'window-adv-hearakah-mass-wedding-riyadh';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        $galleryHtml = $this->getGalleryHtml();

        // --- Arabic ---
        $arTranslation = DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->where('locale', 'ar')
            ->first();

        if ($arTranslation) {
            $arContent   = $arTranslation->description;
            $arSection   = '<h2>من أعمالنا: تجهيزات حفل الزواج الجماعي الخامس عشر لجمعية حركية</h2>' . "\n" . $galleryHtml;
            $arAnchor    = '<h2>أسئلة شائعة حول تجهيز الفعاليات الإنسانية والمناسبات الكبرى</h2>';
            $arContent   = str_replace($arAnchor, $arSection . "\n\n" . $arAnchor, $arContent);

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'ar')
                ->update(['description' => $arContent]);
        }

        // --- English ---
        $enTranslation = DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->where('locale', 'en')
            ->first();

        if ($enTranslation) {
            $enContent = $enTranslation->description;
            $enSection = '<h2>From Our Work: Hearakah\'s 15th Mass Wedding Setup</h2>' . "\n" . $galleryHtml;
            $enAnchor  = '<h2>Frequently Asked Questions on Humanitarian Event Production</h2>';
            $enContent = str_replace($enAnchor, $enSection . "\n\n" . $enAnchor, $enContent);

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

        // --- Arabic ---
        $arTranslation = DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->where('locale', 'ar')
            ->first();

        if ($arTranslation) {
            $arContent = $arTranslation->description;
            $arSection = '<h2>من أعمالنا: تجهيزات حفل الزواج الجماعي الخامس عشر لجمعية حركية</h2>' . "\n" . $this->getGalleryHtml() . "\n\n";
            $arContent = str_replace($arSection, '', $arContent);

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'ar')
                ->update(['description' => $arContent]);
        }

        // --- English ---
        $enTranslation = DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->where('locale', 'en')
            ->first();

        if ($enTranslation) {
            $enContent = $enTranslation->description;
            $enSection = '<h2>From Our Work: Hearakah\'s 15th Mass Wedding Setup</h2>' . "\n" . $this->getGalleryHtml() . "\n\n";
            $enContent = str_replace($enSection, '', $enContent);

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'en')
                ->update(['description' => $enContent]);
        }
    }

    private function getGalleryHtml(): string
    {
        $basePath = '/storage/blogs/hearakah-wedding-gallery';

        return <<<HTML
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; margin: 24px 0;">
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/wedding-01.jpg" alt="لوحة ترحيب بالضيوف في مدخل حفل الزواج الجماعي الخامس عشر لجمعية حركية بالرياض" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/wedding-02.jpg" alt="قاعة الحفل الرجالي وشاشة العرض قبيل انطلاق فعاليات حفل الزواج الجماعي لجمعية حركية" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/wedding-03.jpg" alt="فريق التصوير والإنتاج الإعلامي في موقع حفل الزواج الجماعي لجمعية حركية بالرياض" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/wedding-04.jpg" alt="درع تكريم جمعية حركية بمناسبة الذكرى الخامسة عشرة لحفل الزواج الجماعي" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/wedding-05.jpg" alt="قاعة الحفل النسائي بإضاءة احتفالية وشاشات عرض ضخمة في فندق بالرياض" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/wedding-06.jpg" alt="أحد أفراد الفريق الإعلامي يرتدي سترة تعريفية بشعار جمعية حركية" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/wedding-07.jpg" alt="أعمال التجهيز والإعداد خلف الكواليس قبيل انطلاق حفل الزواج الجماعي" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/wedding-08.jpg" alt="قاعة حفل الزواج الجماعي بإضاءة زرقاء وعرض ضوئي لشعار جمعية حركية على الجدار" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
</div>
HTML;
    }
};
