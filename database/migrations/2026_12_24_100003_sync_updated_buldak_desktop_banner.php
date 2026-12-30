<?php

use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $bundled = public_path('images/banners/hero-1-buldak.jpg');
        if (is_file($bundled)) {
            $bytes = file_get_contents($bundled);
            if ($bytes !== false) {
                Storage::disk('public')->put('banners/hero-1-buldak.jpg', $bytes);
            }
        }

        $now = now();
        foreach (DatabaseSwitcherService::migrationConnections() as $connection) {
            try {
                if (! Schema::connection($connection)->hasTable('hero_banners')) {
                    continue;
                }

                DB::connection($connection)
                    ->table('hero_banners')
                    ->where('slot', 1)
                    ->update(['updated_at' => $now]);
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
