<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\AutoEncoder;
use Intervention\Image\ImageManager;

return new class extends Migration
{
    private string $slug      = 'window-agency-kashta-festival-organization';
    private string $coverPath = 'blogs/covers/window-agency-kashta-festival-organization.webp';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        $source      = base_path('resources/blog-assets/window-agency-kashta-festival-organization.jpg');
        $destination = storage_path('app/public/' . $this->coverPath);

        if (!is_file($source)) {
            return;
        }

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

    public function down(): void {}
};
