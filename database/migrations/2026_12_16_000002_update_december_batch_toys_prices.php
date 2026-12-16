<?php

use Database\Seeders\DecemberBatchToySeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new DecemberBatchToySeeder())->run();
    }

    public function down(): void
    {
        // Intentionally left empty to preserve updated catalog data.
    }
};
