<?php

namespace Database\Seeders;

use App\Models\Cosmetic;
use Illuminate\Database\Seeder;

class CosmeticSeeder extends Seeder
{
    public function run(): void
    {
        $cosmetics = [
            ['product_code' => 'CS-1001', 'category' => 'Skincare', 'name' => 'CeraVe Hydrating Facial Cleanser', 'brand' => 'CeraVe', 'origin' => 'UK', 'size_weight' => '236ml', 'description' => 'Gentle non-foaming cleanser with ceramides and hyaluronic acid for normal to dry skin.', 'cost_price' => 4200, 'selling_price' => 5450, 'quantity' => 18, 'image_1' => 'products/dove-body-wash-1.jpg'],
            ['product_code' => 'CS-1002', 'category' => 'Skincare', 'name' => 'The Ordinary Niacinamide 10% + Zinc 1%', 'brand' => 'The Ordinary', 'origin' => 'UK', 'size_weight' => '30ml', 'description' => 'High-strength vitamin and mineral blemish formula for smoother, clearer skin.', 'cost_price' => 2900, 'selling_price' => 3850, 'quantity' => 22, 'image_1' => 'products/loreal-elvive-1.jpg'],
            ['product_code' => 'CS-1003', 'category' => 'Lip & Eye Care', 'name' => 'Laneige Lip Sleeping Mask Berry', 'brand' => 'Laneige', 'origin' => 'Korea', 'size_weight' => '20g', 'description' => 'Overnight nourishing Korean lip mask enriched with Vitamin C and Berry Mix Complex.', 'cost_price' => 3400, 'selling_price' => 4450, 'quantity' => 16, 'image_1' => 'products/sample-1.jpg'],
            ['product_code' => 'CS-1004', 'category' => 'Skincare', 'name' => 'COSRX Advanced Snail 96 Mucin Essence', 'brand' => 'COSRX', 'origin' => 'Korea', 'size_weight' => '100ml', 'description' => 'Lightweight Korean hydrating essence that repairs, soothes, and boosts skin radiance.', 'cost_price' => 4500, 'selling_price' => 5900, 'quantity' => 14, 'image_1' => 'products/loreal-elvive-1.jpg'],
            ['product_code' => 'CS-1005', 'category' => 'Makeup', 'name' => 'KIKO Milano Velvet Passion Matte Lipstick', 'brand' => 'KIKO Milano', 'origin' => 'Italy', 'size_weight' => '3.5g', 'description' => 'Creamy Italian matte lipstick with intense colour payoff and comfortable wear.', 'cost_price' => 3100, 'selling_price' => 4150, 'quantity' => 15, 'image_1' => 'products/sample-1.jpg'],
            ['product_code' => 'CS-1006', 'category' => 'Makeup', 'name' => 'Maybelline Lash Sensational Sky High Mascara', 'brand' => 'Maybelline', 'origin' => 'UK', 'size_weight' => '7.2ml', 'description' => 'Lengthening and volumising mascara infused with bamboo extract and fibres.', 'cost_price' => 2800, 'selling_price' => 3650, 'quantity' => 20, 'image_1' => 'products/sample-2.jpg'],
            ['product_code' => 'CS-1007', 'category' => 'Makeup', 'name' => 'L’Oréal Paris True Match Liquid Foundation', 'brand' => 'L’Oréal Paris', 'origin' => 'Italy', 'size_weight' => '30ml', 'description' => 'Skin-matching breathable foundation enriched with hyaluronic acid.', 'cost_price' => 4100, 'selling_price' => 5350, 'quantity' => 12, 'image_1' => 'products/loreal-elvive-1.jpg'],
            ['product_code' => 'CS-1008', 'category' => 'Skincare', 'name' => 'Bioderma Sensibio H2O Micellar Water', 'brand' => 'Bioderma', 'origin' => 'Italy', 'size_weight' => '250ml', 'description' => 'Gentle dermatological micellar makeup remover for sensitive skin.', 'cost_price' => 3600, 'selling_price' => 4750, 'quantity' => 19, 'image_1' => 'products/dove-body-wash-1.jpg'],
            ['product_code' => 'CS-1009', 'category' => 'Sunscreen & Serums', 'name' => 'Beauty of Joseon Relief Sun SPF50+', 'brand' => 'Beauty of Joseon', 'origin' => 'Korea', 'size_weight' => '50ml', 'description' => 'Lightweight Korean rice-extract daily sunscreen with zero white cast.', 'cost_price' => 3500, 'selling_price' => 4650, 'quantity' => 25, 'image_1' => 'products/sample-1.jpg'],
            ['product_code' => 'CS-1010', 'category' => 'Skincare', 'name' => 'Nivea Soft Moisturising Cream', 'brand' => 'Nivea', 'origin' => 'UK', 'size_weight' => '200ml', 'description' => 'Refreshing everyday moisturiser with jojoba oil and Vitamin E.', 'cost_price' => 1450, 'selling_price' => 1950, 'quantity' => 30, 'image_1' => 'products/dove-body-wash-1.jpg'],
            ['product_code' => 'CS-1011', 'category' => 'Hair & Body Care', 'name' => 'L’Oréal Elvive Total Repair 5 Serum', 'brand' => 'L’Oréal Paris', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'Nourishing Italian hair serum for silky shine and split-end protection.', 'cost_price' => 2200, 'selling_price' => 2950, 'quantity' => 18, 'image_1' => 'products/loreal-elvive-1.jpg'],
            ['product_code' => 'CS-1012', 'category' => 'Skincare', 'name' => 'Simple Kind to Skin Refreshing Facial Wash', 'brand' => 'Simple', 'origin' => 'UK', 'size_weight' => '150ml', 'description' => 'Soap-free gentle gel cleanser enriched with Pro-Vitamin B5 and Vitamin E.', 'cost_price' => 1650, 'selling_price' => 2250, 'quantity' => 24, 'image_1' => 'products/johnsons-baby-shampoo-1.jpg'],
            ['product_code' => 'CS-1013', 'category' => 'Skincare', 'name' => 'Garnier Vitamin C Brightening Serum', 'brand' => 'Garnier', 'origin' => 'UK', 'size_weight' => '30ml', 'description' => 'Concentrated 3.5% Vitamin C, Niacinamide, and Salicylic Acid glow serum.', 'cost_price' => 2700, 'selling_price' => 3550, 'quantity' => 16, 'image_1' => 'products/sample-1.jpg'],
            ['product_code' => 'CS-1014', 'category' => 'Lip & Eye Care', 'name' => 'Vaseline Lip Therapy Rosy Lips', 'brand' => 'Vaseline', 'origin' => 'UK', 'size_weight' => '20g', 'description' => 'Classic pocket-sized lip balm that locks in moisture with a soft rosy tint.', 'cost_price' => 850, 'selling_price' => 1250, 'quantity' => 35, 'image_1' => 'products/sample-2.jpg'],
            ['product_code' => 'CS-1015', 'category' => 'Skincare', 'name' => 'Cetaphil Gentle Skin Cleanser', 'brand' => 'Cetaphil', 'origin' => 'Australia', 'size_weight' => '250ml', 'description' => 'Clinically proven hydrating cleanser for sensitive and dry skin.', 'cost_price' => 3400, 'selling_price' => 4500, 'quantity' => 14, 'image_1' => 'products/dove-body-wash-1.jpg'],
            ['product_code' => 'CS-1016', 'category' => 'Sunscreen & Serums', 'name' => 'Neutrogena Hydro Boost Water Gel', 'brand' => 'Neutrogena', 'origin' => 'Australia', 'size_weight' => '50g', 'description' => 'Oil-free hyaluronic acid gel moisturiser for long-lasting hydration.', 'cost_price' => 3800, 'selling_price' => 4950, 'quantity' => 13, 'image_1' => 'products/sample-1.jpg'],
            ['product_code' => 'CS-1017', 'category' => 'Makeup', 'name' => 'KIKO Milano Unlimited Double Touch Lipstick', 'brand' => 'KIKO Milano', 'origin' => 'Italy', 'size_weight' => '6ml', 'description' => 'Long-lasting two-step liquid lip colour and gloss made in Italy.', 'cost_price' => 3400, 'selling_price' => 4490, 'quantity' => 11, 'image_1' => 'products/sample-2.jpg'],
            ['product_code' => 'CS-1018', 'category' => 'Hair & Body Care', 'name' => 'Dove Nourishing Body Lotion', 'brand' => 'Dove', 'origin' => 'UK', 'size_weight' => '400ml', 'description' => 'Deep-care complex body lotion for soft, radiant skin all day.', 'cost_price' => 1950, 'selling_price' => 2650, 'quantity' => 22, 'image_1' => 'products/dove-body-wash-1.jpg'],
            ['product_code' => 'CS-1019', 'category' => 'Lip & Eye Care', 'name' => 'Innisfree No-Sebum Mineral Powder', 'brand' => 'Innisfree', 'origin' => 'Korea', 'size_weight' => '5g', 'description' => 'Jeju mineral oil-control setting powder for a soft, matte finish.', 'cost_price' => 1850, 'selling_price' => 2450, 'quantity' => 20, 'image_1' => 'products/sample-1.jpg'],
            ['product_code' => 'CS-1020', 'category' => 'Hair & Body Care', 'name' => 'Sukin Botanical Body Wash', 'brand' => 'Sukin', 'origin' => 'Australia', 'size_weight' => '500ml', 'description' => 'Australian natural sulphate-free body wash with chamomile and rosehip.', 'cost_price' => 2600, 'selling_price' => 3450, 'quantity' => 15, 'image_1' => 'products/johnsons-baby-shampoo-1.jpg'],
        ];

        foreach (collect($cosmetics)->unique('category') as $item) {
            $slug = strtolower($item['product_code']);
            Cosmetic::updateOrCreate(
                ['product_code' => $item['product_code']],
                array_merge($item, [
                    'image_1' => "products/{$slug}-1.jpg",
                    'image_2' => "products/{$slug}-2.jpg",
                    'image_3' => "products/{$slug}-3.jpg",
                    'image_4' => "products/{$slug}-4.jpg",
                ])
            );
        }
    }
}
