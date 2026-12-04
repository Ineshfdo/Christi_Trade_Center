<?php

use App\Models\Perfume;
use App\Models\Product;
use App\Models\Toy;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('gift boxes page renders in-stock products, perfumes, and toys', function () {
    $inStock = Product::factory()->create(['quantity' => 5]);
    Product::factory()->create(['quantity' => 0]);

    $perfume = Perfume::create([
        'product_code' => 'PF-T1',
        'category' => 'Men Fragrances',
        'name' => 'Test Perfume Alpha',
        'brand' => 'Test',
        'origin' => 'Italy',
        'size_weight' => '100ml',
        'cost_price' => 1000,
        'selling_price' => 2000,
        'quantity' => 5,
        'image_1' => 'products/perfume.jpg',
    ]);

    $toy = Toy::create([
        'product_code' => 'TY-T1',
        'category' => 'Board Games',
        'name' => 'Test Toy Beta',
        'brand' => 'Test',
        'origin' => 'UK',
        'size_weight' => '3+ Years',
        'cost_price' => 1000,
        'selling_price' => 2500,
        'quantity' => 5,
        'image_1' => 'products/sample-1.jpg',
    ]);

    $response = $this->get('/gift-boxes');
    $response->assertOk();
    $response->assertSee($inStock->name);
    $response->assertSee($perfume->name);
    $response->assertSee($toy->name);
    $response->assertSee('Perfumes');
    $response->assertSee('Toys');
});

test('user can add custom gift box or bag bundle to cart and view it in cart', function () {
    $product = Product::factory()->create(['quantity' => 10, 'selling_price' => 1500]);

    $response = $this->postJson('/gift-boxes/add-to-cart', [
        'packaging' => 'bag',
        'size' => 'large',
        'decorated' => false,
        'gift_note' => 'Best wishes!',
        'items' => [
            ['id' => $product->id, 'quantity' => 2],
        ],
    ]);

    $response->assertOk()
        ->assertJsonPath('cart_count', 1);

    $boxes = session('gift_boxes');
    expect($boxes)->toHaveCount(1);

    $box = collect($boxes)->first();
    expect($box)->toMatchArray([
        'packaging' => 'bag',
        'size' => 'large',
        'packaging_price' => 500.0,
        'decorated' => false,
        'decoration_price' => 0.0,
        'gift_note' => 'Best wishes!',
        'items_count' => 2,
        'items_total' => 3000.0,
        'total_price' => 3500.0,
    ]);

    $cartResponse = $this->get('/cart');
    $cartResponse->assertOk();
    $cartResponse->assertSee('Custom Gift Bag');
    $cartResponse->assertSee('500.00');
    $cartResponse->assertSee('No Decoration');
    $cartResponse->assertSee('Best wishes!');
});
