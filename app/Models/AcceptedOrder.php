<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcceptedOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'shipping_address',
        'city',
        'delivery_fee',
        'delivery_distance_km',
        'delivery_lat',
        'delivery_lng',
        'google_maps_url',
        'total_amount',
        'payment_method',
        'receipt_image',
        'notes',
        'items',
        'confirmed_by',
        'customer_confirmed_at',
        'completed_at',
    ];

    protected $casts = [
        'delivery_fee' => 'decimal:2',
        'delivery_distance_km' => 'decimal:2',
        'delivery_lat' => 'float',
        'delivery_lng' => 'float',
        'total_amount' => 'decimal:2',
        'items' => 'array',
        'customer_confirmed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function recordFromOrder(Order $order, string $confirmedBy = 'admin'): self
    {
        return self::updateOrCreate(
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
                'confirmed_by' => $confirmedBy,
                'customer_confirmed_at' => $order->customer_confirmed_at,
                'completed_at' => $order->customer_confirmed_at ?? now(),
            ]
        );
    }
}
