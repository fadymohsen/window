<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * SEO fix: remove the orphaned published blog record that still carries the old Arabic slug
 * "alhoy-kbl-alaaalan-sr-alaalamat-alty-la-tkhtf".
 *
 * Context:
 *  - Migration 2026_06_05_500000 renamed this blog to "brand-identity-before-advertising"
 *    ONLY when the new slug did not already exist. If the new slug was already present (a
 *    separate record), the rename was skipped — leaving the old-slug record published.
 *  - That published record then appeared in the sitemap as a redirect URL, flagged by GSC.
 *  - The slug_redirect entry (from_slug → to_slug) already exists and handles the 301.
 *    Deleting this record removes the sitemap entry without breaking incoming links.
 */
return new class extends Migration
{
    private string $oldSlug = 'alhoy-kbl-alaaalan-sr-alaalamat-alty-la-tkhtf';
    private string $newSlug = 'brand-identity-before-advertising';

    public function up(): void
    {
        $newBlog = DB::table('blogs')->where('slug', $this->newSlug)->first();

        // Only delete the old-slug record when the canonical new-slug record exists,
        // so we never remove content that has no replacement.
        if (!$newBlog) {
            return;
        }

        $oldBlog = DB::table('blogs')->where('slug', $this->oldSlug)->first();

        if (!$oldBlog) {
            return; // Already gone — nothing to do
        }

        DB::table('blog_images')->where('blog_id', $oldBlog->id)->delete();
        DB::table('blogs')->where('id', $oldBlog->id)->delete();

        // Ensure the slug_redirect entry exists so the 301 is preserved
        $redirectExists = DB::table('slug_redirects')
            ->where('from_slug', $this->oldSlug)
            ->where('type', 'blog')
            ->exists();

        if (!$redirectExists) {
            DB::table('slug_redirects')->insert([
                'from_slug'  => $this->oldSlug,
                'to_slug'    => $this->newSlug,
                'type'       => 'blog',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // The old blog record is not restored on rollback — the slug_redirect remains
        // as a safety net. Re-seed from backup if needed.
    }
};
