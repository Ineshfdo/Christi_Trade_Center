<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_gallery_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('row_number')->default(1)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('label');
            $table->string('image_path');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_gallery_items');
    }
};
