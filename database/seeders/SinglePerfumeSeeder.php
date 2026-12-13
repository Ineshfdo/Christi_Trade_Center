<?php

namespace Database\Seeders;

use App\Models\Perfume;
use Illuminate\Database\Seeder;

class SinglePerfumeSeeder extends Seeder
{
    public function run(): void
    {
        Perfume::updateOrCreate(
            ['product_code' => 'PF-1021'],
            [
                'category' => 'Women Fragrances',
                'name' => 'Armani Sì Passione Eau de Parfum',
                'brand' => 'Giorgio Armani',
                'origin' => 'Italy',
                'size_weight' => '100ml',
                'description' => 'Radiant floral-fruity fragrance blending blackcurrant nectar, rose, jasmine, and warm cedarwood.',
                'cost_price' => 27000.00,
                'selling_price' => 33500.00,
                'quantity' => 10,
                'image_1' => 'products/pf-1021-1.jpg',
            ]
        );
    }
}
