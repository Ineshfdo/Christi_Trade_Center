<?php

use Database\Seeders\HighQualityPerfumeSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new HighQualityPerfumeSeeder())->run();
    }

    public function down(): void
    {
        // Intentionally left empty to preserve seeded catalog data.
    }
};
