<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'slot',
        'title',
        'link_url',
        'image_path',
        'mobile_image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'slot' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
