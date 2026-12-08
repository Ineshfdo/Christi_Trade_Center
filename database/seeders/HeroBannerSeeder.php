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
                'title' => null,
                'link_url' => '/products?category=Lavazza',
                'image_path' => 'banners/hero-3-lavazza.jpg',
                'is_active' => true,
            ],
            [
                'slot' => 2,
                'title' => null,
                'link_url' => '/gift-boxes',
                'image_path' => 'banners/hero-2-hamper.jpg',
                'is_active' => true,
            ],
            [
                'slot' => 3,
                'title' => null,
                'link_url' => '/products',
                'image_path' => 'banners/hero-4-fine-foods.jpg',
                'is_active' => true,
            ],
            [
                'slot' => 4,
                'title' => null,
                'link_url' => '/products?category=Buldak+Ramen',
                'image_path' => 'banners/hero-1-buldak.jpg',
                'is_active' => true,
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
