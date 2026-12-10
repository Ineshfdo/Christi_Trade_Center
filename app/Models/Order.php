<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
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
        'status',
        'cancellation_reason',
        'cancelled_at',
        'customer_confirmed_at',
        'notes',
        'items',
    ];

    protected $casts = [
        'delivery_fee' => 'decimal:2',
        'delivery_distance_km' => 'decimal:2',
        'delivery_lat' => 'float',
        'delivery_lng' => 'float',
        'total_amount' => 'decimal:2',
        'cancelled_at' => 'datetime',
        'customer_confirmed_at' => 'datetime',
        'items' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
