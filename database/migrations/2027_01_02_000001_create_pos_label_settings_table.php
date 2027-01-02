<?php

use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DatabaseSwitcherService::migrationConnections() as $connection) {
            try {
                if ($connection === DatabaseSwitcherService::SECONDARY_CONNECTION
                    && ! Schema::connection($connection)->hasTable('users')) {
                    continue;
                }

                $this->createTable($connection);
            } catch (\Throwable $e) {
                if ($connection !== DatabaseSwitcherService::SECONDARY_CONNECTION) {
                    throw $e;
                }
            }
        }
    }

    public function down(): void
    {
        foreach (DatabaseSwitcherService::migrationConnections() as $connection) {
            try {
                Schema::connection($connection)->dropIfExists('pos_label_settings');
            } catch (\Throwable $e) {
                if ($connection !== DatabaseSwitcherService::SECONDARY_CONNECTION) {
                    throw $e;
                }
            }
        }
    }

    private function createTable(string $connection): void
    {
        $schema = Schema::connection($connection);

        if ($schema->hasTable('pos_label_settings')) {
            return;
        }

        $schema->create('pos_label_settings', function (Blueprint $table) {
            $table->id();
            $table->string('preset_key', 64)->unique();
            $table->string('size_key', 32)->default('50x50');
            $table->string('rotation', 16)->default('0');
            $table->string('reg_no', 64)->nullable();
            $table->json('settings');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
};
