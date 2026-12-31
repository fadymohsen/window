<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $service = DB::table('services')->where('slug', 'promotional-gifts')->first();

        if (!$service) {
            return;
        }

        $alts = [
            ['ar' => 'ميداليات مفاتيح أكريليك بالرياض',                   'en' => 'Acrylic Keychain Medals in Riyadh'],
            ['ar' => 'طباعة ماوس باد بالرياض',                             'en' => 'Mouse Pad Printing in Riyadh'],
            ['ar' => 'هدايا اليوم العالمي لسرطان الثدي بالرياض',           'en' => 'Breast Cancer Awareness Day Gifts in Riyadh'],
            ['ar' => 'حروف أكريليك بالرياض',                               'en' => 'Acrylic Letters in Riyadh'],
            ['ar' => 'حامل جوال خشبي بالرياض',                             'en' => 'Wooden Phone Holder in Riyadh'],
            ['ar' => 'طباعة بالونات بالرياض',                               'en' => 'Balloon Printing in Riyadh'],
            ['ar' => 'أكياس هدايا دعائية بالرياض',                         'en' => 'Promotional Gift Bags in Riyadh'],
            ['ar' => 'طباعة أقلام دعائية بالرياض',                         'en' => 'Promotional Pen Printing in Riyadh'],
            ['ar' => 'طباعة مجات حرارية بالرياض',                          'en' => 'Thermal Mug Printing in Riyadh'],
            ['ar' => 'بروشات دعائية بالرياض',                               'en' => 'Promotional Brooches in Riyadh'],
            ['ar' => 'طباعة أكياس ورقية بالرياض',                          'en' => 'Paper Bag Printing in Riyadh'],
            ['ar' => 'طباعة مخدات بالرياض',                                 'en' => 'Pillow Printing in Riyadh'],
            ['ar' => 'هدايا نوت وقلم ومج حراري مطبوع',                     'en' => 'Printed Notebook, Pen & Thermal Mug Gift Set'],
            ['ar' => 'نوت بوك مطبوع بشعار الشركة',                         'en' => 'Notebook Printed with Company Logo'],
            ['ar' => 'قلم هدايا للتوزيع',                                   'en' => 'Promotional Pen for Distribution'],
            ['ar' => 'كاب طباعة وتطريز',                                    'en' => 'Printed & Embroidered Cap'],
            ['ar' => 'بادج دبوس دائري',                                     'en' => 'Round Pin Badge'],
            ['ar' => 'بالونات مطبوعة',                                      'en' => 'Printed Balloons'],
            ['ar' => 'كوستر بشعار شركتك',                                   'en' => 'Coaster with Your Company Logo'],
            ['ar' => 'ميدالية هدية مطبوعة',                                 'en' => 'Printed Gift Medal'],
            ['ar' => 'ميزتية مفاتيح هدية طباعة',                           'en' => 'Printed Keychain Gift'],
            ['ar' => 'ميدالية بشعار شركتك',                                 'en' => 'Medal with Your Company Logo'],
            ['ar' => 'مدالية تصنيع أكريليك',                               'en' => 'Acrylic Manufactured Medal'],
        ];

        $portfolios = DB::table('portofolios')
            ->where('service_id', $service->id)
            ->orderBy('id')
            ->get();

        foreach ($portfolios as $index => $portfolio) {
            if (isset($alts[$index])) {
                DB::table('portofolios')
                    ->where('id', $portfolio->id)
                    ->update([
                        'alt'    => $alts[$index]['ar'],
                        'alt_en' => $alts[$index]['en'],
                    ]);
            }
        }
    }

    public function down(): void
    {
        $service = DB::table('services')->where('slug', 'promotional-gifts')->first();

        if (!$service) {
            return;
        }

        DB::table('portofolios')
            ->where('service_id', $service->id)
            ->update(['alt' => null, 'alt_en' => null]);
    }
};
