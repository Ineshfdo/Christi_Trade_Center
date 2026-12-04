<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'products',
        'perfumes',
        'toys',
        'cosmetics',
        'custom_products',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (! Schema::hasColumn($tableName, 'manufacture_date')) {
                    $table->date('manufacture_date')->nullable()->after('quantity');
                }
                if (! Schema::hasColumn($tableName, 'expire_date')) {
                    $table->date('expire_date')->nullable()->after('manufacture_date');
                }
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $cols = array_values(array_filter(
                    ['manufacture_date', 'expire_date'],
                    fn ($col) => Schema::hasColumn($tableName, $col)
                ));

                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
