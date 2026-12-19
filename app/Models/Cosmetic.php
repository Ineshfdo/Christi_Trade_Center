<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cosmetic extends Model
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

    protected function casts(): array
    {
        return [
            'cost_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'quantity' => 'integer',
            'manufacture_date' => 'date',
            'expire_date' => 'date',
        ];
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        if (! empty($filters['s'])) {
            $term = '%' . $filters['s'] . '%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('brand', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('origin', 'like', $term);
            });
        }

        if (! empty($filters['origin'])) {
            $query->where('origin', $filters['origin']);
        }

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['brand'])) {
            $query->where('brand', $filters['brand']);
        }
    }

    public static function categories()
    {
        return static::query()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->orderBy('category')
            ->get();
    }

    public static function brandsByCategory()
    {
        return static::query()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->selectRaw('category, brand, COUNT(*) as total')
            ->groupBy('category', 'brand')
            ->orderBy('category')
            ->orderBy('brand')
            ->get()
            ->groupBy('category');
    }

    public static function origins()
    {
        return static::query()
            ->whereNotNull('origin')
            ->where('origin', '!=', '')
            ->distinct()
            ->orderBy('origin')
            ->pluck('origin');
    }
}
