<?php

use Database\Seeders\DecemberBatchPerfumeSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Discount columns are added in 2026_12_15_000003, which also invokes this seeder.
        // Skip here when those columns do not exist yet so fresh migrations do not fail or seed twice.
        if (Schema::hasColumns('perfumes', ['original_price', 'discount_label'])) {
            (new DecemberBatchPerfumeSeeder())->run();
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve seeded catalog data.
    }
};
