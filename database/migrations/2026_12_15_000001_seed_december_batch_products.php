<?php

use Database\Seeders\DecemberBatchProductSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new DecemberBatchProductSeeder())->run();
    }

    public function down(): void
    {
        // Intentionally left empty to preserve seeded catalog data.
    }
};
