<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosProductSinhalaName extends Model
{
    protected $fillable = [
        'catalog_type',
        'catalog_id',
        'sinhala_name',
    ];
}
