<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosDailySalesReport extends Model
{
    protected $fillable = [
        'report_date',
        'bills_count',
        'items_count',
        'total_sales',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'total_sales' => 'decimal:2',
            'sent_at' => 'datetime',
        ];
    }
}
