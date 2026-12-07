<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug = 'window-adv-tv-theatre-marquee-signage-riyadh';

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
            $arContent = $arTranslation->description;
            $arSection  = '<h2>من أعمالنا: لوحة ماركيز مسرح التلفزيون بهيئة الإذاعة والتلفزيون</h2>' . "\n" . $galleryHtml;
            $arAnchor   = '<h2>أسئلة شائعة حول تصميم وتصنيع لوحات المباني التاريخية والتراثية</h2>';
            $arContent  = str_replace($arAnchor, $arSection . "\n\n" . $arAnchor, $arContent);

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
            $enSection  = '<h2>From Our Work: TV Theatre Marquee Sign at the Saudi Broadcasting Authority</h2>' . "\n" . $galleryHtml;
            $enAnchor   = '<h2>Frequently Asked Questions on Signage for Historic &amp; Heritage Buildings</h2>';
            $enContent  = str_replace($enAnchor, $enSection . "\n\n" . $enAnchor, $enContent);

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
            $arSection = '<h2>من أعمالنا: لوحة ماركيز مسرح التلفزيون بهيئة الإذاعة والتلفزيون</h2>' . "\n" . $this->getGalleryHtml() . "\n\n";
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
            $enSection = '<h2>From Our Work: TV Theatre Marquee Sign at the Saudi Broadcasting Authority</h2>' . "\n" . $this->getGalleryHtml() . "\n\n";
            $enContent = str_replace($enSection, '', $enContent);

            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'en')
                ->update(['description' => $enContent]);
        }
    }

    private function getGalleryHtml(): string
    {
        $basePath = '/storage/blogs/tv-theatre-gallery';

        return <<<HTML
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; margin: 24px 0;">
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-01.jpg" alt="لوحة مسرح التلفزيون المكتملة على واجهة مبنى هيئة الإذاعة والتلفزيون بالرياض" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-02.jpg" alt="تركيب لوحة ماركيز مسرح التلفزيون بالسقالات على واجهة المبنى" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-03.jpg" alt="تفاصيل لوحة مسرح التلفزيون بالحروف الذهبية البارزة وإطار الإضاءة الكلاسيكي" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-04.jpg" alt="فني ويندو يثبت الحروف البارزة بالمصابيح على السقالة" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-05.jpg" alt="رفع لوحة مسرح التلفزيون بالرافعة ومبنى هيئة الإذاعة والتلفزيون في الخلفية" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-06.jpg" alt="تركيب إطار المصابيح الكلاسيكية على لوحة ماركيز مسرح التلفزيون" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-07.jpg" alt="فحص الحروف المجسمة بمصابيح الفتيلة قبل التركيب على الموقع" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-08.jpg" alt="تفاصيل دقيقة: مصابيح الفتيلة اللدنية بداخل الحروف البارزة للوحة المسرح" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-09.jpg" alt="فريق ويندو يتفقد الحروف المجسمة والمصابيح قبل رفع اللوحة" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-10.jpg" alt="لقطة عامة لرفع لوحة مسرح التلفزيون بالرافعة مع واجهة المبنى" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-11.jpg" alt="عمال على السقالة يثبتون لوحة مسرح التلفزيون على الواجهة" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-12.jpg" alt="تركيب اللوحة المضيئة على واجهة مسرح التلفزيون بمصابيح ماركيز كلاسيكية" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-13.jpg" alt="فريق ويندو يضبط الحروف البارزة على لوحة مسرح التلفزيون" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-14.jpg" alt="الفريق الكامل لوكالة ويندو يركب لوحة ماركيز مسرح التلفزيون" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/tv-15.jpg" alt="اللمسات الأخيرة على لوحة مسرح التلفزيون قبيل اكتمال التركيب" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
</div>
HTML;
    }
};
