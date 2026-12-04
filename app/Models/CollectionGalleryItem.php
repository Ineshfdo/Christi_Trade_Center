<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionGalleryItem extends Model
{
    protected $fillable = [
        'row_number',
        'sort_order',
        'label',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'row_number' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
