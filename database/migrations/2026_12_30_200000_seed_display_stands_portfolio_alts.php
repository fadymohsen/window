<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $service = DB::table('services')->where('slug', 'display-stands')->first();

        if (!$service) {
            return;
        }

        $alts = [
            // 1–8: provided
            'تصنيع ستاندات عرض المنتجات',
            'ستاندات عرض خشبية حسب الطلب',
            'ستاندات عرض دعائية',
            'ستاندات عرض تجارية للمحلات',
            'ستاندات عرض أرضية (Floor Display Stands)',
            'ستاندات عرض مخصصة (Custom Display Stands)',
            'وحدات عرض المنتجات (Product Display Units)',
            'ستاندات عند نقاط البيع (POS / POP Displays)',
            // 9–30: contextually generated
            'ستاندات إعلانية للمعارض والفعاليات',
            'ستاندات رول أب للدعاية والإعلان',
            'ستاندات عرض لاما للمحلات التجارية',
            'ستاندات بوب أب لأجنحة المعارض',
            'ستاندات دعائية بانر للترويج',
            'ستاندات عرض احترافية للشركات',
            'ستاندات إعلانية خارجية وداخلية',
            'ستاندات عرض منتجات في الرياض',
            'ستاندات ترويجية للفعاليات والمهرجانات',
            'ستاندات X بانر خفيفة الوزن',
            'ستاندات عرض لفعاليات الشركات',
            'ستاندات دعائية مطبوعة بجودة عالية',
            'ستاندات إعلانية لمراكز التسوق',
            'ستاندات عرض للمستشفيات والمرافق الحكومية',
            'ستاندات بانر L للعروض الترويجية',
            'ستاندات عرض للمعارض التجارية الكبرى',
            'ستاندات إعلانية بألوان زاهية عالية الدقة',
            'ستاندات عرض قابلة لإعادة الاستخدام',
            'ستاندات ترويجية للبنوك والجهات المالية',
            'ستاندات إعلانية للمؤتمرات والملتقيات',
            'ستاندات عرض احترافية بتصميم مخصص',
            'ستاندات دعائية ويندو للإعلان الرياض',
        ];

        $portfolios = DB::table('portofolios')
            ->where('service_id', $service->id)
            ->orderBy('id')
            ->get();

        foreach ($portfolios as $index => $portfolio) {
            if (isset($alts[$index])) {
                DB::table('portofolios')
                    ->where('id', $portfolio->id)
                    ->update(['alt' => $alts[$index]]);
            }
        }
    }

    public function down(): void
    {
        $service = DB::table('services')->where('slug', 'display-stands')->first();

        if (!$service) {
            return;
        }

        DB::table('portofolios')
            ->where('service_id', $service->id)
            ->update(['alt' => null]);
    }
};
