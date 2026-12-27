<?php

use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->environment('testing')) {
            $this->createPosBillsTable(config('database.default'));

            return;
        }

        $this->createPosBillsTable(DatabaseSwitcherService::PRIMARY_CONNECTION);

        try {
            if (Schema::connection(DatabaseSwitcherService::SECONDARY_CONNECTION)->hasTable('users')) {
                $this->createPosBillsTable(DatabaseSwitcherService::SECONDARY_CONNECTION);
            }
        } catch (\Throwable) {
            // Secondary DB may not be initialized yet; syncSecondaryFromPrimary will copy pos_bills when synced.
        }
    }

    public function down(): void
    {
        if (app()->environment('testing')) {
            Schema::dropIfExists('pos_bills');

            return;
        }

        Schema::connection(DatabaseSwitcherService::PRIMARY_CONNECTION)->dropIfExists('pos_bills');

        try {
            Schema::connection(DatabaseSwitcherService::SECONDARY_CONNECTION)->dropIfExists('pos_bills');
        } catch (\Throwable) {
            // Ignore if secondary is not configured.
        }
    }

    private function createPosBillsTable(?string $connection): void
    {
        $schema = $connection ? Schema::connection($connection) : Schema::getFacadeRoot();

        if ($schema->hasTable('pos_bills')) {
            return;
        }

        $schema->create('pos_bills', function (Blueprint $table) {
            $table->id();
            $table->string('bill_number', 40)->unique();
            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name')->default('Walk-in Customer');
            $table->string('customer_phone', 40)->nullable();
            $table->string('payment_method', 32)->default('cash')->index();
            $table->decimal('subtotal', 12, 2);
            $table->string('discount_type', 16)->default('fixed');
            $table->decimal('discount_value', 10, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('service_charge', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('amount_tendered', 12, 2)->nullable();
            $table->decimal('change_due', 12, 2)->default(0);
            $table->decimal('cost_total', 12, 2)->default(0);
            $table->json('items');
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('paid')->index();
            $table->timestamp('voided_at')->nullable();
            $table->string('void_reason', 500)->nullable();
            $table->timestamps();
        });
    }
};
