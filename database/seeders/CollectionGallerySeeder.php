<?php

namespace Database\Seeders;

use App\Models\CollectionGalleryItem;
use Illuminate\Database\Seeder;

class CollectionGallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Row 1
            ['row_number' => 1, 'sort_order' => 1, 'label' => 'Italian Coffee', 'image_path' => 'products/lavazza-rossa-1.jpg'],
            ['row_number' => 1, 'sort_order' => 2, 'label' => 'Extra Virgin Olive Oil', 'image_path' => 'products/olive-oil.jpg'],
            ['row_number' => 1, 'sort_order' => 3, 'label' => 'Artisan Pasta', 'image_path' => 'products/pasta-spaghetti.jpg'],
            ['row_number' => 1, 'sort_order' => 4, 'label' => 'Traditional Sauces', 'image_path' => 'products/star-gran-ragu-1.jpg'],
            ['row_number' => 1, 'sort_order' => 5, 'label' => 'Natural Honey', 'image_path' => 'products/al-shifa-honey-1.jpg'],
            ['row_number' => 1, 'sort_order' => 6, 'label' => 'Fine Chocolates', 'image_path' => 'products/chocolate.jpg'],
            ['row_number' => 1, 'sort_order' => 7, 'label' => 'Designer Fragrances', 'image_path' => 'products/perfume.jpg'],
            ['row_number' => 1, 'sort_order' => 8, 'label' => 'Specialty Teas', 'image_path' => 'products/tea.jpg'],
            // Row 2
            ['row_number' => 2, 'sort_order' => 1, 'label' => 'British Roasts', 'image_path' => 'products/nescafe-gold-1.jpg'],
            ['row_number' => 2, 'sort_order' => 2, 'label' => 'Breakfast Spreads', 'image_path' => 'products/peanut-butter.jpg'],
            ['row_number' => 2, 'sort_order' => 3, 'label' => 'Korean Noodles', 'image_path' => 'products/ramen.jpg'],
            ['row_number' => 2, 'sort_order' => 4, 'label' => 'Roasted Nuts', 'image_path' => 'products/cashews.jpg'],
            ['row_number' => 2, 'sort_order' => 5, 'label' => 'Body Care', 'image_path' => 'products/dove-body-wash-1.jpg'],
            ['row_number' => 2, 'sort_order' => 6, 'label' => 'Hair Care', 'image_path' => 'products/loreal-elvive-1.jpg'],
            ['row_number' => 2, 'sort_order' => 7, 'label' => 'Fruit Preserves', 'image_path' => 'products/jam.jpg'],
            ['row_number' => 2, 'sort_order' => 8, 'label' => 'Pantry Spices', 'image_path' => 'products/spices.jpg'],
        ];

        foreach ($items as $item) {
            CollectionGalleryItem::updateOrCreate(
                ['row_number' => $item['row_number'], 'sort_order' => $item['sort_order']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
