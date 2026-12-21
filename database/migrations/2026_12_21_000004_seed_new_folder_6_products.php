<?php

use Database\Seeders\NewFolder6Seeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new NewFolder6Seeder())->run();
    }

    public function down(): void
    {
        // Intentionally left empty to preserve seeded catalog data.
    }
};
