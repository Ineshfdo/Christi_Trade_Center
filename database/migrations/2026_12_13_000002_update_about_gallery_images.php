<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            SiteSetting::setValue('about_gallery_2', 'images/image.png');
            SiteSetting::setValue('about_gallery_3', 'images/IMG_1757.jpg');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_settings')) {
            SiteSetting::setValue('about_gallery_2', 'images/IMG_0297.jpg');
            SiteSetting::setValue('about_gallery_3', 'images/IMG_0296.jpeg');
        }
    }
};
