<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as SupportCollection;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_code',
        'category',
        'name',
        'brand',
        'origin',
        'size_weight',
        'description',
        'cost_price',
        'selling_price',
        'quantity',
        'manufacture_date',
        'expire_date',
        'image_1',
        'image_2',
        'image_3',
        'image_4',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'quantity' => 'integer',
        'manufacture_date' => 'date',
        'expire_date' => 'date',
    ];

    /**
     * Filter products by search term (name, description, brand, category), origin, and category.
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        if (!empty(trim((string) ($filters['s'] ?? '')))) {
            $search = trim((string) $filters['s']);
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if (!empty(trim((string) ($filters['origin'] ?? '')))) {
            $query->where('origin', trim((string) $filters['origin']));
        }

        if (!empty(trim((string) ($filters['category'] ?? '')))) {
            $query->where('category', trim((string) $filters['category']));
        }
    }

    /**
     * Get distinct product categories with item counts, ordered alphabetically.
     */
    public static function categories(): Collection
    {
        return static::query()
            ->select('category')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('category')
            ->orderBy('category')
            ->get();
    }

    /**
     * Get distinct non-empty product origins, ordered alphabetically.
     */
    public static function origins(): SupportCollection
    {
        return static::query()
            ->whereNotNull('origin')
            ->where('origin', '!=', '')
            ->distinct()
            ->orderBy('origin')
            ->pluck('origin');
    }
}
