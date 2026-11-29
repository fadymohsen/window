<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $slug = 'best-advertising-companies-saudi-arabia-2027';
        $blog = DB::table('blogs')->where('slug', $slug)->first();
        if (!$blog) { return; }

        $galleryHtml = $this->getGalleryHtml();

        // --- Arabic ---
        $arTranslation = DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->where('locale', 'ar')
            ->first();

        if ($arTranslation && !str_contains($arTranslation->description, 'ad-companies-2027-gallery')) {
            $arContent = $arTranslation->description;
            $arGallerySection = '<h2>من أعمالنا: مشاريع دعاية وإعلان منفذة</h2>' . "\n" . $galleryHtml;
            $arContent = str_replace(
                '<h2>الأسئلة الشائعة',
                $arGallerySection . "\n\n" . '<h2>الأسئلة الشائعة',
                $arContent
            );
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

        if ($enTranslation && !str_contains($enTranslation->description, 'ad-companies-2027-gallery')) {
            $enContent = $enTranslation->description;
            $enGallerySection = '<h2>From Our Work: Executed Advertising Projects</h2>' . "\n" . $galleryHtml;
            $enContent = str_replace(
                '<h2>Frequently Asked Questions',
                $enGallerySection . "\n\n" . '<h2>Frequently Asked Questions',
                $enContent
            );
            DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', 'en')
                ->update(['description' => $enContent]);
        }
    }

    public function down(): void
    {
        $slug = 'best-advertising-companies-saudi-arabia-2027';
        $blog = DB::table('blogs')->where('slug', $slug)->first();
        if (!$blog) { return; }

        $galleryHtml = $this->getGalleryHtml();

        foreach (['ar', 'en'] as $locale) {
            $translation = DB::table('blog_translations')
                ->where('blog_id', $blog->id)
                ->where('locale', $locale)
                ->first();

            if ($translation && str_contains($translation->description, 'ad-companies-2027-gallery')) {
                $arSection = '<h2>من أعمالنا: مشاريع دعاية وإعلان منفذة</h2>' . "\n" . $galleryHtml . "\n\n";
                $enSection = '<h2>From Our Work: Executed Advertising Projects</h2>' . "\n" . $galleryHtml . "\n\n";
                $updated = str_replace($arSection, '', $translation->description);
                $updated = str_replace($enSection, '', $updated);
                DB::table('blog_translations')
                    ->where('blog_id', $blog->id)
                    ->where('locale', $locale)
                    ->update(['description' => $updated]);
            }
        }
    }

    private function getGalleryHtml(): string
    {
        $basePath = '/storage/blogs/ad-companies-2027-gallery';

        return <<<HTML
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; margin: 24px 0;">
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-01.jpg" alt="تنفيذ جناح معرض RRS بإضاءة وحروف بارزة - وكالة ويندو للدعاية" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-02.jpg" alt="تجهيز موقع حكومي بأعلام وبنر خارجي - وكالة ويندو للدعاية" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-03.jpg" alt="تصنيع أعلام الدول العربية لقاعة مؤتمرات - وكالة ويندو" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-04.jpg" alt="تغليف واجهة متجر Gun Bun بطباعة ضخمة - وكالة ويندو للدعاية" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-05.jpg" alt="لوحة إعلانية خارجية لبلدية العيينة والجنينة - الرياض" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-06.jpg" alt="تجهيز فعالية ديوان المظالم بشاشة LED وأنظمة عرض" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-07.jpg" alt="تنفيذ جناح Bayer في معرض طبي متخصص - وكالة ويندو" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-08.jpg" alt="تجهيز فعالية BADE لمجموعة التنسيق بخلفية وبنرات" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-09.jpg" alt="منصة وخلفية فعالية ديوان المظالم الحكومية - وكالة ويندو" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-10.jpg" alt="فعالية كشه الليلية الخارجية بمنصة وإضاءة وجمهور" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-11.jpg" alt="منصة فعالية كشه النهارية الخارجية مع تجهيز الموقع" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-12.jpg" alt="منصة حفل وزارة الصحة بشاشة LED وورق متساقط" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-13.jpg" alt="تجهيز فعالية مدن MODON بشاشة وخلفية ومنصة حديثة" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-14.jpg" alt="صورة تذكارية بخلفية وزارة الصحة - تنفيذ وكالة ويندو" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.10);">
        <img loading="lazy" src="{$basePath}/ad-companies-15.jpg" alt="تجهيز فعالية مبادرة الدرعية لريادة الأعمال بشاشة وجلسة" style="width:100%; height:260px; object-fit:cover; display:block;">
    </div>
</div>
HTML;
    }
};
