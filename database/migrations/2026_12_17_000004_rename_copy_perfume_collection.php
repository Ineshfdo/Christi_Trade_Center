<?php

use App\Models\Perfume;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Perfume::where('collection', 'High Quality Perfumes (Copy)')->update([
            'collection' => 'High Copy Perfume',
        ]);
    }

    public function down(): void
    {
        Perfume::where('collection', 'High Copy Perfume')->update([
            'collection' => 'High Quality Perfumes (Copy)',
        ]);
    }
};
