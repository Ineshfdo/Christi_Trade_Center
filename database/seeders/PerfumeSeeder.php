<?php

namespace Database\Seeders;

use App\Models\Perfume;
use Illuminate\Database\Seeder;

class PerfumeSeeder extends Seeder
{
    public function run(): void
    {
        $perfumes = [
            ['product_code' => 'PF-1001', 'category' => 'Men Fragrances', 'name' => 'Dior Sauvage Eau de Parfum', 'brand' => 'Dior', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'Fresh, spicy bergamot and ambroxan fragrance for men.', 'cost_price' => 28000, 'selling_price' => 34500, 'quantity' => 12],
            ['product_code' => 'PF-1002', 'category' => 'Women Fragrances', 'name' => 'Chanel Coco Mademoiselle EDP', 'brand' => 'Chanel', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'Vibrant orange, jasmine, and patchouli floral-amber scent.', 'cost_price' => 32000, 'selling_price' => 39500, 'quantity' => 10],
            ['product_code' => 'PF-1003', 'category' => 'Men Fragrances', 'name' => 'Versace Eros Eau de Toilette', 'brand' => 'Versace', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'Crisp mint, green apple, and warm tonka bean.', 'cost_price' => 19500, 'selling_price' => 24800, 'quantity' => 15],
            ['product_code' => 'PF-1004', 'category' => 'Women Fragrances', 'name' => 'YSL Libre Eau de Parfum', 'brand' => 'Yves Saint Laurent', 'origin' => 'UK', 'size_weight' => '90ml', 'description' => 'French lavender essence blended with Moroccan orange blossom.', 'cost_price' => 27500, 'selling_price' => 33900, 'quantity' => 9],
            ['product_code' => 'PF-1005', 'category' => 'Men Fragrances', 'name' => 'Giorgio Armani Acqua di Giò', 'brand' => 'Armani', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'Aquatic marine notes balanced with Calabrian bergamot.', 'cost_price' => 24000, 'selling_price' => 29500, 'quantity' => 14],
            ['product_code' => 'PF-1006', 'category' => 'Women Fragrances', 'name' => 'Lancôme La Vie Est Belle', 'brand' => 'Lancôme', 'origin' => 'UK', 'size_weight' => '75ml', 'description' => 'Sweet iris, praline, and warm vanilla gourmand fragrance.', 'cost_price' => 23500, 'selling_price' => 28900, 'quantity' => 11],
            ['product_code' => 'PF-1007', 'category' => 'Unisex Fragrances', 'name' => 'Jo Malone Wood Sage & Sea Salt', 'brand' => 'Jo Malone', 'origin' => 'UK', 'size_weight' => '100ml', 'description' => 'Breezy sea salt, mineral cliff, and earthy sage.', 'cost_price' => 26000, 'selling_price' => 31500, 'quantity' => 8],
            ['product_code' => 'PF-1008', 'category' => 'Men Fragrances', 'name' => 'Paco Rabanne 1 Million EDT', 'brand' => 'Paco Rabanne', 'origin' => 'UK', 'size_weight' => '100ml', 'description' => 'Warm leather, cinnamon spice, and blood mandarin.', 'cost_price' => 20500, 'selling_price' => 25500, 'quantity' => 16],
            ['product_code' => 'PF-1009', 'category' => 'Women Fragrances', 'name' => 'Carolina Herrera Good Girl EDP', 'brand' => 'Carolina Herrera', 'origin' => 'UK', 'size_weight' => '80ml', 'description' => 'Tuberose, roasted tonka bean, and rich cocoa.', 'cost_price' => 25000, 'selling_price' => 30500, 'quantity' => 13],
            ['product_code' => 'PF-1010', 'category' => 'Men Fragrances', 'name' => 'Bleu de Chanel Eau de Parfum', 'brand' => 'Chanel', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'Woody aromatic fragrance with citrus and New Caledonian sandalwood.', 'cost_price' => 33000, 'selling_price' => 41000, 'quantity' => 7],
            ['product_code' => 'PF-1011', 'category' => 'Women Fragrances', 'name' => 'Dolce & Gabbana Light Blue', 'brand' => 'Dolce & Gabbana', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'Sicilian lemon, crisp granny smith apple, and cedarwood.', 'cost_price' => 18500, 'selling_price' => 23500, 'quantity' => 18],
            ['product_code' => 'PF-1012', 'category' => 'Unisex Fragrances', 'name' => 'Calvin Klein CK One EDT', 'brand' => 'Calvin Klein', 'origin' => 'Australia', 'size_weight' => '100ml', 'description' => 'Clean green tea, bergamot, and soft musk everyday scent.', 'cost_price' => 11500, 'selling_price' => 14900, 'quantity' => 22],
            ['product_code' => 'PF-1013', 'category' => 'Men Fragrances', 'name' => 'Hugo Boss Bottled Infinite', 'brand' => 'Hugo Boss', 'origin' => 'UK', 'size_weight' => '100ml', 'description' => 'Crisp apple, rosemary, lavender, and olive wood.', 'cost_price' => 17500, 'selling_price' => 21900, 'quantity' => 15],
            ['product_code' => 'PF-1014', 'category' => 'Women Fragrances', 'name' => 'Burberry Her Eau de Parfum', 'brand' => 'Burberry', 'origin' => 'UK', 'size_weight' => '100ml', 'description' => 'Crushed red berries, jasmine, and creamy amber.', 'cost_price' => 22000, 'selling_price' => 27400, 'quantity' => 10],
            ['product_code' => 'PF-1015', 'category' => 'Body Mists', 'name' => 'Malizia Bon Bons Milk Cake', 'brand' => 'Malizia', 'origin' => 'Italy', 'size_weight' => '50ml', 'description' => 'Playful sweet vanilla pastry mist made in Italy.', 'cost_price' => 1400, 'selling_price' => 1950, 'quantity' => 30],
            ['product_code' => 'PF-1016', 'category' => 'Body Mists', 'name' => 'Tesori d’Oriente Byzantium', 'brand' => 'Tesori d’Oriente', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'Aromatic black rose and labdanum Italian eau de toilette.', 'cost_price' => 2800, 'selling_price' => 3750, 'quantity' => 24],
            ['product_code' => 'PF-1017', 'category' => 'Unisex Fragrances', 'name' => 'Tom Ford Black Orchid EDP', 'brand' => 'Tom Ford', 'origin' => 'UK', 'size_weight' => '100ml', 'description' => 'Luxurious black truffle, orchid, and dark chocolate.', 'cost_price' => 36000, 'selling_price' => 44500, 'quantity' => 5],
            ['product_code' => 'PF-1018', 'category' => 'Women Fragrances', 'name' => 'Gucci Bloom Eau de Parfum', 'brand' => 'Gucci', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'White floral bouquet of tuberose, jasmine, and Rangoon creeper.', 'cost_price' => 25500, 'selling_price' => 31800, 'quantity' => 9],
            ['product_code' => 'PF-1019', 'category' => 'Men Fragrances', 'name' => 'Prada Luna Rossa Carbon', 'brand' => 'Prada', 'origin' => 'Italy', 'size_weight' => '100ml', 'description' => 'Mineral fougère with metallic lavender and patchouli.', 'cost_price' => 23000, 'selling_price' => 28500, 'quantity' => 12],
            ['product_code' => 'PF-1020', 'category' => 'Body Mists', 'name' => 'W.Dressroom No.97 April Cotton', 'brand' => 'W.Dressroom', 'origin' => 'Korea', 'size_weight' => '150ml', 'description' => 'Fresh Korean linen and soft cotton daily dress perfume.', 'cost_price' => 2600, 'selling_price' => 3450, 'quantity' => 20],
        ];

        foreach (collect($perfumes)->unique('category') as $item) {
            $slug = strtolower($item['product_code']);
            Perfume::updateOrCreate(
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
