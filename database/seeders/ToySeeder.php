<?php

namespace Database\Seeders;

use App\Models\Toy;
use Illuminate\Database\Seeder;

class ToySeeder extends Seeder
{
    public function run(): void
    {
        $toys = [
            ['product_code' => 'TY-2001', 'category' => 'Building Blocks', 'name' => 'LEGO Classic Medium Brick Box', 'brand' => 'LEGO', 'origin' => 'UK', 'size_weight' => '484 Pieces', 'description' => 'Creative building brick set in 35 colours for endless imagination.', 'cost_price' => 7500, 'selling_price' => 9800, 'quantity' => 14],
            ['product_code' => 'TY-2002', 'category' => 'Action Figures', 'name' => 'Hot Wheels 5-Car Gift Pack', 'brand' => 'Hot Wheels', 'origin' => 'UK', 'size_weight' => '5 Cars', 'description' => 'Assorted die-cast 1:64 scale racing cars.', 'cost_price' => 2600, 'selling_price' => 3500, 'quantity' => 22],
            ['product_code' => 'TY-2003', 'category' => 'Dolls & Plush', 'name' => 'Barbie Dreamtopia Princess Doll', 'brand' => 'Barbie', 'origin' => 'UK', 'size_weight' => '3+ Years', 'description' => 'Sparkling princess doll with removable tiara and gown.', 'cost_price' => 3800, 'selling_price' => 4950, 'quantity' => 16],
            ['product_code' => 'TY-2004', 'category' => 'Board Games', 'name' => 'Monopoly Classic Family Board Game', 'brand' => 'Hasbro', 'origin' => 'UK', 'size_weight' => '8+ Years', 'description' => 'Fast-dealing property trading family board game.', 'cost_price' => 5200, 'selling_price' => 6800, 'quantity' => 11],
            ['product_code' => 'TY-2005', 'category' => 'Educational Toys', 'name' => 'VTech Touch & Learn Activity Desk', 'brand' => 'VTech', 'origin' => 'UK', 'size_weight' => '2–5 Years', 'description' => 'Interactive learning desk with letters, numbers, and music.', 'cost_price' => 11500, 'selling_price' => 14900, 'quantity' => 6],
            ['product_code' => 'TY-2006', 'category' => 'RC Vehicles', 'name' => 'Rastar 1:14 Ferrari LaFerrari RC', 'brand' => 'Rastar', 'origin' => 'Italy', 'size_weight' => '6+ Years', 'description' => 'Officially licensed remote-controlled Ferrari sports car.', 'cost_price' => 6900, 'selling_price' => 8950, 'quantity' => 9],
            ['product_code' => 'TY-2007', 'category' => 'Building Blocks', 'name' => 'Clementoni Soft Clemmy Bucket', 'brand' => 'Clementoni', 'origin' => 'Italy', 'size_weight' => '20 Blocks', 'description' => 'Soft, washable sensory building blocks made in Italy for toddlers.', 'cost_price' => 3400, 'selling_price' => 4500, 'quantity' => 18],
            ['product_code' => 'TY-2008', 'category' => 'Educational Toys', 'name' => 'Chicco Talking Farm Bilingual', 'brand' => 'Chicco', 'origin' => 'Italy', 'size_weight' => '1–4 Years', 'description' => 'Interactive Italian farm toy teaching animal sounds and words.', 'cost_price' => 5900, 'selling_price' => 7600, 'quantity' => 10],
            ['product_code' => 'TY-2009', 'category' => 'Dolls & Plush', 'name' => 'Jellycat Bashful Beige Bunny', 'brand' => 'Jellycat', 'origin' => 'UK', 'size_weight' => '31cm', 'description' => 'Ultra-soft British plush bunny companion.', 'cost_price' => 4800, 'selling_price' => 6250, 'quantity' => 12],
            ['product_code' => 'TY-2010', 'category' => 'Board Games', 'name' => 'UNO Classic Card Game', 'brand' => 'Mattel', 'origin' => 'Australia', 'size_weight' => '108 Cards', 'description' => 'The iconic colour and number matching family card game.', 'cost_price' => 1100, 'selling_price' => 1550, 'quantity' => 35],
            ['product_code' => 'TY-2011', 'category' => 'Action Figures', 'name' => 'Pororo Mini Pull-Back Bus Set', 'brand' => 'Iconix', 'origin' => 'Korea', 'size_weight' => '3+ Years', 'description' => 'Cute Korean Pororo & Tayo pull-back character buses.', 'cost_price' => 2400, 'selling_price' => 3200, 'quantity' => 19],
            ['product_code' => 'TY-2012', 'category' => 'Educational Toys', 'name' => 'Play-Doh 10-Pack Rainbow Colours', 'brand' => 'Hasbro', 'origin' => 'Australia', 'size_weight' => '10 Tubs', 'description' => 'Non-toxic modelling compound in 10 bright colours.', 'cost_price' => 2200, 'selling_price' => 2950, 'quantity' => 25],
            ['product_code' => 'TY-2013', 'category' => 'Board Games', 'name' => 'Jenga Classic Wooden Blocks', 'brand' => 'Hasbro', 'origin' => 'UK', 'size_weight' => '54 Blocks', 'description' => 'Hardwood stacking tower game for all ages.', 'cost_price' => 3100, 'selling_price' => 4100, 'quantity' => 15],
            ['product_code' => 'TY-2014', 'category' => 'RC Vehicles', 'name' => 'Monster Jam Megalodon RC Truck', 'brand' => 'Spin Master', 'origin' => 'Australia', 'size_weight' => '4+ Years', 'description' => 'All-terrain remote control monster truck with foam tires.', 'cost_price' => 8200, 'selling_price' => 10500, 'quantity' => 7],
            ['product_code' => 'TY-2015', 'category' => 'Building Blocks', 'name' => 'LEGO Technic Bugatti Bolide', 'brand' => 'LEGO', 'origin' => 'UK', 'size_weight' => '905 Pieces', 'description' => 'Detailed Technic supercar model with working W16 engine.', 'cost_price' => 13500, 'selling_price' => 16900, 'quantity' => 5],
            ['product_code' => 'TY-2016', 'category' => 'Dolls & Plush', 'name' => 'Line Friends Brown Teddy Plush', 'brand' => 'Line Friends', 'origin' => 'Korea', 'size_weight' => '25cm', 'description' => 'Official soft Korean character plushie.', 'cost_price' => 2900, 'selling_price' => 3850, 'quantity' => 14],
            ['product_code' => 'TY-2017', 'category' => 'Educational Toys', 'name' => 'Wooden Sri Lankan Elephant Puzzle', 'brand' => 'Ceylon Crafts', 'origin' => 'Sri Lanka', 'size_weight' => '12 Pieces', 'description' => 'Hand-painted eco-friendly wooden puzzle crafted in Sri Lanka.', 'cost_price' => 1200, 'selling_price' => 1750, 'quantity' => 28],
            ['product_code' => 'TY-2018', 'category' => 'Action Figures', 'name' => 'Spider-Man Titan Hero Figure', 'brand' => 'Marvel', 'origin' => 'UK', 'size_weight' => '30cm', 'description' => 'Poseable 12-inch superhero action figure.', 'cost_price' => 3200, 'selling_price' => 4250, 'quantity' => 17],
            ['product_code' => 'TY-2019', 'category' => 'Board Games', 'name' => 'Scrabble Original Crossword Game', 'brand' => 'Mattel', 'origin' => 'UK', 'size_weight' => '10+ Years', 'description' => 'Classic word-building board game with wooden letter tiles.', 'cost_price' => 4500, 'selling_price' => 5900, 'quantity' => 12],
            ['product_code' => 'TY-2020', 'category' => 'RC Vehicles', 'name' => 'Bburago 1:24 Lamborghini Huracán', 'brand' => 'Bburago', 'origin' => 'Italy', 'size_weight' => 'Die-Cast', 'description' => 'Italian die-cast scale model with opening doors.', 'cost_price' => 4200, 'selling_price' => 5450, 'quantity' => 13],
        ];

        foreach (collect($toys)->unique('category') as $item) {
            $slug = strtolower($item['product_code']);
            Toy::updateOrCreate(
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
