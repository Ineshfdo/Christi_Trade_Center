<?php

namespace Database\Seeders;

use App\Models\HeroBanner;
use Illuminate\Database\Seeder;

class HeroBannerSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'slot' => 1,
                'title' => 'Authentic Italian & British Fine Foods',
                'link_url' => '/products',
                'image_path' => 'banners/banner-1.jpg',
                'is_active' => true,
            ],
            [
                'slot' => 2,
                'title' => 'Designer Perfumes & Fragrances',
                'link_url' => '/perfumes',
                'image_path' => 'products/perfume.jpg',
                'is_active' => true,
            ],
            [
                'slot' => 3,
                'title' => 'Extra Virgin Olive Oil & Pantry Essentials',
                'link_url' => '/products?origin=Italy',
                'image_path' => 'products/olive-oil.jpg',
                'is_active' => true,
            ],
            [
                'slot' => 4,
                'title' => 'Custom Gift Boxes & Hampers',
                'link_url' => '/gift-boxes',
                'image_path' => 'products/chocolate.jpg',
                'is_active' => false,
            ],
        ];

        foreach ($slides as $slide) {
            HeroBanner::updateOrCreate(
                ['slot' => $slide['slot']],
                $slide
            );
        }
    }
}
