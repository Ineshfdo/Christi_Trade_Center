<?php

use Database\Seeders\HighQualityPerfumeSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('perfumes', 'collection')) {
            (new HighQualityPerfumeSeeder())->run();
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve seeded catalog data.
    }
};
