<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('delivery_fee', 10, 2)->default(0)->after('city');
            $table->decimal('delivery_distance_km', 8, 2)->nullable()->after('delivery_fee');
            $table->decimal('delivery_lat', 10, 7)->nullable()->after('delivery_distance_km');
            $table->decimal('delivery_lng', 10, 7)->nullable()->after('delivery_lat');
            $table->text('google_maps_url')->nullable()->after('delivery_lng');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_fee',
                'delivery_distance_km',
                'delivery_lat',
                'delivery_lng',
                'google_maps_url',
            ]);
        });
    }
};
