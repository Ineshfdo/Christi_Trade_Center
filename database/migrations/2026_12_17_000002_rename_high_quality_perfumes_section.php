<?php

use App\Models\CustomSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        CustomSection::where('slug', 'high-quality-perfumes')->update([
            'name' => 'Luxe Perfumes',
        ]);
    }

    public function down(): void
    {
        CustomSection::where('slug', 'high-quality-perfumes')->update([
            'name' => 'High Quality Perfumes',
        ]);
    }
};
