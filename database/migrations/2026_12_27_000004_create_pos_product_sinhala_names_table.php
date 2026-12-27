<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_product_sinhala_names', function (Blueprint $table) {
            $table->id();
            $table->string('catalog_type', 32);
            $table->unsignedBigInteger('catalog_id');
            $table->string('sinhala_name', 255);
            $table->timestamps();

            $table->unique(['catalog_type', 'catalog_id'], 'pos_sinhala_catalog_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_product_sinhala_names');
    }
};
