<?php

use App\Models\Perfume;
use App\Models\Product;
use App\Models\Toy;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('homepage displays 4 Italy and 4 UK products with fallback plus 4 perfumes and 4 toys', function () {
    // 2 Italy (shortfall of 2), 4 UK, 4 Australia (fallback source)
    Product::factory()->count(2)->create(['origin' => 'Italy', 'quantity' => 5]);
    Product::factory()->count(4)->create(['origin' => 'UK', 'quantity' => 5]);
    Product::factory()->count(4)->create(['origin' => 'Australia', 'quantity' => 5]);

    for ($i = 1; $i <= 6; $i++) {
        Perfume::create([
            'product_code' => "PF-H{$i}",
            'category' => 'Men Fragrances',
            'name' => "Perfume {$i}",
            'cost_price' => 1000,
            'selling_price' => 2000,
            'quantity' => 5,
            'image_1' => 'products/perfume.jpg',
        ]);

        Toy::create([
            'product_code' => "TY-H{$i}",
            'category' => 'Board Games',
            'name' => "Toy {$i}",
            'cost_price' => 1000,
            'selling_price' => 2500,
            'quantity' => 5,
            'image_1' => 'products/sample-1.jpg',
        ]);
    }

    $response = $this->get('/');
    $response->assertOk();

    $products = $response->viewData('products');
    expect($products)->toHaveCount(8);
    expect($products->where('origin', 'Italy'))->toHaveCount(2);
    expect($products->where('origin', 'UK'))->toHaveCount(4);
    expect($products->where('origin', 'Australia'))->toHaveCount(2);

    expect($response->viewData('perfumes'))->toHaveCount(4);
    expect($response->viewData('toys'))->toHaveCount(4);
});
