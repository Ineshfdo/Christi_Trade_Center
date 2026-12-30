<?php

use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $bannerFiles = [
            'hero-1-buldak.jpg',
            'hero-1-buldak-mobile.jpg',
            'hero-2-hamper.jpg',
            'hero-2-hamper-mobile.jpg',
            'hero-3-lavazza.jpg',
            'hero-3-lavazza-mobile.jpg',
            'hero-4-fine-foods.jpg',
            'hero-4-fine-foods-mobile.jpg',
        ];

        $disk = Storage::disk('public');
        foreach ($bannerFiles as $filename) {
            $bundledPath = public_path('images/banners/' . $filename);
            if (! is_file($bundledPath)) {
                continue;
            }

            $storageRelPath = 'banners/' . $filename;
            $bundledBytes = file_get_contents($bundledPath);
            if ($bundledBytes === false) {
                continue;
            }

            // Always sync if missing or if it's one of the redesigned/mobile hero banners
            if (! $disk->exists($storageRelPath) || sha1($disk->get($storageRelPath)) !== sha1($bundledBytes)) {
                $disk->put($storageRelPath, $bundledBytes);
            }
        }

        $imageToMobile = [
            'banners/hero-3-lavazza.jpg' => 'banners/hero-3-lavazza-mobile.jpg',
            'banners/hero-2-hamper.jpg' => 'banners/hero-2-hamper-mobile.jpg',
            'banners/hero-4-fine-foods.jpg' => 'banners/hero-4-fine-foods-mobile.jpg',
            'banners/hero-1-buldak.jpg' => 'banners/hero-1-buldak-mobile.jpg',
        ];

        $slotDefaults = [
            1 => ['image_path' => 'banners/hero-3-lavazza.jpg', 'mobile_image_path' => 'banners/hero-3-lavazza-mobile.jpg', 'link_url' => '/products?category=Lavazza'],
            2 => ['image_path' => 'banners/hero-2-hamper.jpg', 'mobile_image_path' => 'banners/hero-2-hamper-mobile.jpg', 'link_url' => '/gift-boxes'],
            3 => ['image_path' => 'banners/hero-4-fine-foods.jpg', 'mobile_image_path' => 'banners/hero-4-fine-foods-mobile.jpg', 'link_url' => '/products'],
            4 => ['image_path' => 'banners/hero-1-buldak.jpg', 'mobile_image_path' => 'banners/hero-1-buldak-mobile.jpg', 'link_url' => '/products?category=Buldak+Ramen'],
        ];

        $now = now();

        foreach (DatabaseSwitcherService::migrationConnections() as $connection) {
            try {
                if (! Schema::connection($connection)->hasTable('hero_banners')) {
                    continue;
                }

                if (! Schema::connection($connection)->hasColumn('hero_banners', 'mobile_image_path')) {
                    Schema::connection($connection)->table('hero_banners', function (Blueprint $table) {
                        $table->string('mobile_image_path')->nullable()->after('image_path');
                    });
                }

                $db = DB::connection($connection);
                $rows = $db->table('hero_banners')->orderBy('slot')->get();

                foreach ($rows as $row) {
                    $updates = [];
                    $slot = (int) $row->slot;

                    if (empty($row->mobile_image_path)) {
                        if (! empty($row->image_path) && isset($imageToMobile[$row->image_path])) {
                            $updates['mobile_image_path'] = $imageToMobile[$row->image_path];
                        } elseif (isset($slotDefaults[$slot])) {
                            $updates['mobile_image_path'] = $slotDefaults[$slot]['mobile_image_path'];
                        }
                    }

                    // Force cache-busting timestamp refresh on slot 4 / default hero banners
                    if (! empty($updates) || isset($imageToMobile[$row->image_path ?? ''])) {
                        $updates['updated_at'] = $now;
                        $db->table('hero_banners')->where('id', $row->id)->update($updates);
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
