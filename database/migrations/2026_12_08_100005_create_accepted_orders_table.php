<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accepted_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->text('shipping_address');
            $table->string('city')->nullable();
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('delivery_distance_km', 8, 2)->nullable();
            $table->decimal('delivery_lat', 10, 7)->nullable();
            $table->decimal('delivery_lng', 10, 7)->nullable();
            $table->text('google_maps_url')->nullable();
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_method')->default('bank_transfer');
            $table->string('receipt_image')->nullable();
            $table->text('notes')->nullable();
            $table->json('items')->nullable();
            $table->string('confirmed_by')->default('admin');
            $table->timestamp('customer_confirmed_at')->nullable();
            $table->timestamp('completed_at')->useCurrent();
            $table->timestamps();
        });

        // Backfill any already-delivered orders into accepted_orders
        $delivered = DB::table('orders')->where('status', 'delivered')->get();
        foreach ($delivered as $order) {
            DB::table('accepted_orders')->updateOrInsert(
                ['order_number' => $order->order_number],
                [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'customer_name' => $order->customer_name,
                    'customer_phone' => $order->customer_phone,
                    'customer_email' => $order->customer_email,
                    'shipping_address' => $order->shipping_address,
                    'city' => $order->city,
                    'delivery_fee' => $order->delivery_fee ?? 0,
                    'delivery_distance_km' => $order->delivery_distance_km,
                    'delivery_lat' => $order->delivery_lat,
                    'delivery_lng' => $order->delivery_lng,
                    'google_maps_url' => $order->google_maps_url,
                    'total_amount' => $order->total_amount,
                    'payment_method' => $order->payment_method,
                    'receipt_image' => $order->receipt_image,
                    'notes' => $order->notes,
                    'items' => $order->items,
                    'confirmed_by' => $order->customer_confirmed_at ? 'customer' : 'admin',
                    'customer_confirmed_at' => $order->customer_confirmed_at,
                    'completed_at' => $order->customer_confirmed_at ?? $order->updated_at ?? now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('accepted_orders');
    }
};
