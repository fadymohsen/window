<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $slug   = 'best-advertising-companies-saudi-arabia-2027';
    private string $oldId  = 'JvuCIrqiYAg';
    private string $newId  = 'IDmfifJVAs4';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->whereIn('locale', ['ar', 'en'])
            ->get()
            ->each(function ($t) {
                if (str_contains($t->description, $this->oldId)) {
                    DB::table('blog_translations')
                        ->where('blog_id', $t->blog_id)
                        ->where('locale', $t->locale)
                        ->update([
                            'description' => str_replace($this->oldId, $this->newId, $t->description),
                        ]);
                }
            });
    }

    public function down(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        DB::table('blog_translations')
            ->where('blog_id', $blog->id)
            ->whereIn('locale', ['ar', 'en'])
            ->get()
            ->each(function ($t) {
                if (str_contains($t->description, $this->newId)) {
                    DB::table('blog_translations')
                        ->where('blog_id', $t->blog_id)
                        ->where('locale', $t->locale)
                        ->update([
                            'description' => str_replace($this->newId, $this->oldId, $t->description),
                        ]);
                }
            });
    }
};
