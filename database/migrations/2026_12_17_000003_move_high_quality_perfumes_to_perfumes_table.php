<?php

use App\Models\CustomProduct;
use App\Models\CustomSection;
use Database\Seeders\HighQualityPerfumeSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('perfumes', 'collection')) {
            Schema::table('perfumes', function (Blueprint $table) {
                $table->string('collection')->default('Original Perfumes')->after('product_code')->index();
            });
        }

        // Remove the standalone custom section so the top navbar link is removed
        $section = CustomSection::where('slug', 'high-quality-perfumes')->first();
        if ($section) {
            CustomProduct::where('custom_section_id', $section->id)->delete();
            $section->delete();
        }

        (new HighQualityPerfumeSeeder())->run();
    }

    public function down(): void
    {
        if (Schema::hasColumn('perfumes', 'collection')) {
            Schema::table('perfumes', function (Blueprint $table) {
                $table->dropColumn('collection');
            });
        }
    }
};
