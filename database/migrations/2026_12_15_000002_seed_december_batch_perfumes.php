<?php

use Database\Seeders\DecemberBatchPerfumeSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new DecemberBatchPerfumeSeeder())->run();
    }

    public function down(): void
    {
        // Intentionally left empty to preserve seeded catalog data.
    }
};
