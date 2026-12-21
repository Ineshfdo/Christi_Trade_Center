<?php

use Database\Seeders\NewFolder5Seeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new NewFolder5Seeder())->run();
    }

    public function down(): void
    {
        // Intentionally left empty to preserve seeded catalog data.
    }
};
