<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosBill extends Model
{
    use HasFactory;

    public const STATUS_PAID = 'paid';

    public const STATUS_VOIDED = 'voided';

    public const PAYMENT_METHODS = [
        'cash',
        'card',
        'bank_transfer',
        'qr',
    ];

    protected $fillable = [
        'bill_number',
        'cashier_id',
        'customer_name',
        'customer_phone',
        'payment_method',
        'subtotal',
        'discount_type',
        'discount_value',
        'discount_amount',
        'service_charge',
        'total_amount',
        'amount_tendered',
        'change_due',
        'cost_total',
        'items',
        'notes',
        'status',
        'voided_at',
        'void_reason',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_value' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'service_charge' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'amount_tendered' => 'decimal:2',
            'change_due' => 'decimal:2',
            'cost_total' => 'decimal:2',
            'items' => 'array',
            'voided_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Daily POS bill history is permanent and cannot be deleted.
        static::deleting(fn () => false);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function isVoided(): bool
    {
        return $this->status === self::STATUS_VOIDED;
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'cash' => 'Cash',
            'card' => 'Card',
            'bank_transfer' => 'Bank Transfer',
            'qr' => 'QR / LankaQR',
            default => ucfirst(str_replace('_', ' ', (string) $this->payment_method)),
        };
    }
}
