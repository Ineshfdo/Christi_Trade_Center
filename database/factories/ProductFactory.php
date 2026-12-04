<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $costPrice = fake()->randomFloat(2, 500, 4500);
        $sellingPrice = round($costPrice * fake()->randomFloat(2, 1.2, 1.45), 2);

        return [
            'product_code' => 'CTC-' . fake()->unique()->numerify('####'),
            'category' => fake()->randomElement([
                'Coffee & Beverages',
                'Biscuits & Crackers',
                'Pasta & Sauces',
                'Honey & Spreads',
                'Body & Hair Care',
                'Baby Care',
                'Perfumes',
            ]),
            'name' => Str::title($name),
            'brand' => fake()->randomElement(['Lavazza', 'Gimoka', 'Colussi', 'Plasmon', 'Dove', 'Nivea', 'Palmolive', 'John West']),
            'origin' => fake()->randomElement(['Italy', 'UK']),
            'size_weight' => fake()->randomElement(['150g', '250g', '340g', '500g', '250ml', '400ml', '500ml']),
            'description' => fake()->sentence(12),
            'cost_price' => $costPrice,
            'selling_price' => $sellingPrice,
            'quantity' => fake()->numberBetween(5, 100),
            'image_1' => fake()->randomElement([
                'products/sample-1.jpg',
                'products/sample-2.jpg',
                'products/lavazza-rossa-1.jpg',
                'products/plasmon-biscotto-1.jpg',
                'products/al-shifa-honey-1.jpg',
                'products/nescafe-gold-1.jpg',
            ]),
            'image_2' => fake()->boolean(50) ? 'products/sample-2.jpg' : null,
            'image_3' => null,
            'image_4' => null,
        ];
    }
}
