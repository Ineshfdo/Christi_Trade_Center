<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perfume extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_code',
        'collection',
        'category',
        'name',
        'brand',
        'origin',
        'size_weight',
        'description',
        'cost_price',
        'selling_price',
        'original_price',
        'discount_label',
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
            'original_price' => 'decimal:2',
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

        if (! empty($filters['collection'])) {
            $query->where('collection', $filters['collection']);
        }

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }
    }

    public static function collections()
    {
        return static::query()
            ->selectRaw('collection, COUNT(*) as total')
            ->groupBy('collection')
            ->orderByRaw("CASE WHEN collection = 'Original Perfumes' THEN 0 ELSE 1 END, collection")
            ->get();
    }

    public static function categories(?string $collection = null)
    {
        return static::query()
            ->when($collection, fn (Builder $q) => $q->where('collection', $collection))
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->orderBy('category')
            ->get();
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
