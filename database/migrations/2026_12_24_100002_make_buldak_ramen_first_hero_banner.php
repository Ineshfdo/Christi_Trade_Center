<?php

use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $slides = [
            1 => [
                'title' => null,
                'link_url' => '/products?category=Buldak+Ramen',
                'image_path' => 'banners/hero-1-buldak.jpg',
                'mobile_image_path' => 'banners/hero-1-buldak-mobile.jpg',
                'is_active' => true,
            ],
            2 => [
                'title' => null,
                'link_url' => '/gift-boxes',
                'image_path' => 'banners/hero-2-hamper.jpg',
                'mobile_image_path' => 'banners/hero-2-hamper-mobile.jpg',
                'is_active' => true,
            ],
            3 => [
                'title' => null,
                'link_url' => '/products?category=Lavazza',
                'image_path' => 'banners/hero-3-lavazza.jpg',
                'mobile_image_path' => 'banners/hero-3-lavazza-mobile.jpg',
                'is_active' => true,
            ],
            4 => [
                'title' => null,
                'link_url' => '/products',
                'image_path' => 'banners/hero-4-fine-foods.jpg',
                'mobile_image_path' => 'banners/hero-4-fine-foods-mobile.jpg',
                'is_active' => true,
            ],
        ];

        $now = now();

        foreach (DatabaseSwitcherService::migrationConnections() as $connection) {
            try {
                if (! Schema::connection($connection)->hasTable('hero_banners')) {
                    continue;
                }

                $db = DB::connection($connection);

                foreach ($slides as $slot => $data) {
                    $exists = $db->table('hero_banners')->where('slot', $slot)->exists();

                    if ($exists) {
                        $db->table('hero_banners')->where('slot', $slot)->update(array_merge($data, [
                            'updated_at' => $now,
                        ]));
                    } else {
                        $db->table('hero_banners')->insert(array_merge($data, [
                            'slot' => $slot,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]));
                    }
                }
            } catch (\Throwable $e) {
                if ($connection === DatabaseSwitcherService::PRIMARY_CONNECTION) {
                    throw $e;
                }
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty.
    }
};
