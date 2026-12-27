<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportServiceIds extends Command
{
    protected $signature   = 'services:export-ids';
    protected $description = 'Export service IDs, slugs, and Arabic titles as a simple list';

    public function handle(): void
    {
        $services = DB::table('services')
            ->leftJoin('service_translations', function ($j) {
                $j->on('services.id', '=', 'service_translations.service_id')
                  ->where('service_translations.locale', '=', 'ar');
            })
            ->select('services.id', 'services.slug', 'service_translations.title as ar_title')
            ->whereNotNull('services.slug')
            ->where('services.slug', '!=', '')
            ->orderBy('services.id')
            ->get();

        foreach ($services as $s) {
            $this->line("{$s->id}|{$s->slug}|{$s->ar_title}");
        }
    }
}
