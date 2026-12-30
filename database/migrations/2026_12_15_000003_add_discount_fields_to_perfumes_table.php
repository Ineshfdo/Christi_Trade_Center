<?php

use Database\Seeders\DecemberBatchPerfumeSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perfumes', function (Blueprint $table) {
            if (! Schema::hasColumn('perfumes', 'original_price')) {
                $table->decimal('original_price', 10, 2)->nullable()->after('selling_price');
            }
            if (! Schema::hasColumn('perfumes', 'discount_label')) {
                $table->string('discount_label')->nullable()->after('original_price');
            }
        });

        (new DecemberBatchPerfumeSeeder())->run();
    }

    public function down(): void
    {
        Schema::table('perfumes', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['original_price', 'discount_label'],
                fn (string $column) => Schema::hasColumn('perfumes', $column)
            ));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
