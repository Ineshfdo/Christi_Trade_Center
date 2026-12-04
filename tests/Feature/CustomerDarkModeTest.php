<?php

use App\Models\Cosmetic;
use App\Models\CustomProduct;
use App\Models\CustomSection;
use App\Models\Order;
use App\Models\Perfume;
use App\Models\Product;
use App\Models\Toy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('all customer pages include theme initializer, toggle, and dark mode styles without inline white footer conflict', function () {
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $product = Product::create([
        'product_code' => 'FD-DM1',
        'category' => 'Coffee',
        'name' => 'Lavazza Espresso',
        'cost_price' => 1500,
        'selling_price' => 2200,
        'quantity' => 5,
        'image_1' => 'products/sample-1.jpg',
    ]);

    $perfume = Perfume::create([
        'product_code' => 'PF-DM1',
        'category' => 'Men Fragrances',
        'name' => 'Acqua Di Gio',
        'cost_price' => 5000,
        'selling_price' => 7500,
        'quantity' => 5,
        'image_1' => 'products/perfume.jpg',
    ]);

    $toy = Toy::create([
        'product_code' => 'TY-DM1',
        'category' => 'Board Games',
        'name' => 'Classic Chess Set',
        'cost_price' => 1200,
        'selling_price' => 1800,
        'quantity' => 5,
        'image_1' => 'products/sample-1.jpg',
    ]);

    $cosmetic = Cosmetic::create([
        'product_code' => 'CS-DM1',
        'category' => 'Skincare',
        'name' => 'Hydrating Serum',
        'cost_price' => 1800,
        'selling_price' => 2600,
        'quantity' => 5,
        'image_1' => 'products/sample-1.jpg',
    ]);

    $section = CustomSection::create([
        'name' => 'Snacks',
        'slug' => 'snacks',
        'is_active' => true,
    ]);

    $customProduct = CustomProduct::create([
        'custom_section_id' => $section->id,
        'product_code' => 'SN-DM1',
        'category' => 'Biscuits',
        'name' => 'Mulino Bianco',
        'cost_price' => 400,
        'selling_price' => 750,
        'quantity' => 5,
        'image_1' => 'products/sample-1.jpg',
    ]);

    $publicPages = [
        '/',
        '/about',
        '/products',
        route('products.show', $product),
        '/perfumes',
        route('perfumes.show', $perfume),
        '/toys',
        route('toys.show', $toy),
        '/cosmetics',
        route('cosmetics.show', $cosmetic),
        route('custom-sections.index', $section->slug),
        route('custom-sections.show', [$section->slug, $customProduct]),
        '/gift-boxes',
        '/cart',
        '/login',
        '/register',
        '/forgot-password',
        '/reset-password/test-token',
    ];

    foreach ($publicPages as $url) {
        $response = $this->get($url);
        $response->assertOk()
            ->assertSee('ctc_theme', false)
            ->assertSee('ctcToggleTheme', false)
            ->assertSee('darkMode: \'class\'', false)
            ->assertDontSee('style="background:#FFFFFF;"', false);
    }

    // Sign in page has ~30% taller minimal header on mobile & desktop, blue dark-mode icon, lowered form card, and dark theme by default
    $this->get('/login')
        ->assertOk()
        ->assertSee('py-5 sm:py-6', false)
        ->assertSee('pt-20 pb-10 sm:pt-28 sm:pb-16', false)
        ->assertSee("localStorage.getItem('ctc_theme') === 'light' ? 'light' : 'dark'", false)
        ->assertSee('dark:text-blue-400', false);

    // Verify policy & terms views compile and render with dark mode styling
    foreach (['policy' => ['policy' => '<h1>Privacy</h1>'], 'terms' => ['terms' => '<h1>Terms</h1>']] as $viewName => $data) {
        $html = view($viewName, $data)->render();
        expect($html)
            ->toContain('ctc_theme')
            ->toContain('dark:bg-[#121916]')
            ->not->toContain('style="background:#FFFFFF;"');
    }

    // Populated cart with regular item and custom gift box
    $this->withSession([
        'cart' => [
            (string) $product->id => [
                'id' => $product->id,
                'type' => 'product',
                'name' => $product->name,
                'brand' => 'Lavazza',
                'size_weight' => '250g',
                'price' => 2200.00,
                'image' => $product->image_1,
                'max_quantity' => 5,
                'quantity' => 1,
            ],
        ],
        'gift_boxes' => [
            'gb-1' => [
                'uid' => 'gb-1',
                'packaging' => 'box',
                'size' => 'small',
                'packaging_price' => 350,
                'decorated' => true,
                'decoration_price' => 500,
                'items_count' => 1,
                'items_total' => 2200,
                'total_price' => 3050,
                'packaging_description' => 'Black gift box',
                'decoration_description' => 'Gold ribbon',
                'gift_note' => 'Happy Birthday!',
                'items' => [
                    [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => 2200,
                        'quantity' => 1,
                        'image' => $product->image_1,
                    ],
                ],
            ],
        ],
    ])->get('/cart')
        ->assertOk()
        ->assertSee('ctc_theme', false)
        ->assertSee('dark:bg-[#121916]', false)
        ->assertDontSee('style="background:#FFFFFF;"', false);

    $order = Order::create([
        'order_number' => 'ORD-DM001',
        'user_id' => $user->id,
        'customer_name' => $user->name,
        'customer_phone' => '0771234567',
        'shipping_address' => '10 Main Road',
        'total_amount' => 2200.00,
        'payment_method' => 'bank_transfer',
        'receipt_image' => 'receipts/test.png',
        'status' => 'pending',
        'items' => [
            [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => 1,
                'price' => 2200.00,
                'image' => $product->image_1,
            ],
        ],
    ]);

    // Checkout page with populated cart
    $this->actingAs($user)
        ->withSession([
            'cart' => [
                (string) $product->id => [
                    'id' => $product->id,
                    'type' => 'product',
                    'name' => $product->name,
                    'price' => 2200.00,
                    'image' => $product->image_1,
                    'max_quantity' => 5,
                    'quantity' => 1,
                ],
            ],
        ])
        ->get(route('orders.create'))
        ->assertOk()
        ->assertSee('ctc_theme', false)
        ->assertSee('ctcToggleTheme', false)
        ->assertDontSee('style="background:#FFFFFF;"', false);

    // Order confirmation page
    $this->actingAs($user)
        ->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee('ctc_theme', false)
        ->assertSee('ctcToggleTheme', false);

    // Customer profile page (Vite layout)
    $this->actingAs($user)
        ->get(route('profile.show'))
        ->assertOk()
        ->assertSee('ctc_theme', false)
        ->assertSee('ctcToggleTheme', false)
        ->assertSee('dark:bg-[#0a0f0d]', false)
        ->assertDontSee('style="background:#FFFFFF;"', false);

    // Confirm password & dashboard
    $this->actingAs($user)
        ->get(route('password.confirm'))
        ->assertOk()
        ->assertSee('ctc_theme', false)
        ->assertSee('ctcToggleTheme', false);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('ctc_theme', false)
        ->assertSee('ctcToggleTheme', false)
        ->assertSee('dark:bg-[#0a0f0d]', false);
});

test('admin dashboard isolates itself from customer dark mode to prevent theme conflicts', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $response = $this->actingAs($admin)->get('/admin');
    $response->assertOk()
        ->assertSee("document.documentElement.classList.remove('dark')", false)
        ->assertDontSee('ctcToggleTheme', false);
});
