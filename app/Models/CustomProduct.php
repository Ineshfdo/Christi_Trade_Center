<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class CustomProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'custom_section_id',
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

    public function section(): BelongsTo
    {
        return $this->belongsTo(CustomSection::class, 'custom_section_id');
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
    }

    public static function categoriesForSection(int $sectionId): Collection
    {
        return static::query()
            ->where('custom_section_id', $sectionId)
            ->select('category')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('category')
            ->orderBy('category')
            ->get();
    }

    public static function originsForSection(int $sectionId): Collection
    {
        return static::query()
            ->where('custom_section_id', $sectionId)
            ->whereNotNull('origin')
            ->where('origin', '!=', '')
            ->distinct()
            ->orderBy('origin')
            ->pluck('origin');
    }
}
