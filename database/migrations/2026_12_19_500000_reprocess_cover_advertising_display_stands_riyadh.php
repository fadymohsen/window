<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\AutoEncoder;
use Intervention\Image\ImageManager;

return new class extends Migration
{
    private string $slug      = 'advertising-display-stands-riyadh';
    private string $coverPath = 'blogs/covers/advertising-display-stands-riyadh.webp';

    public function up(): void
    {
        $blog = DB::table('blogs')->where('slug', $this->slug)->first();
        if (!$blog) {
            return;
        }

        $source      = base_path('resources/blog-assets/advertising-display-stands-riyadh.jpeg');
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
