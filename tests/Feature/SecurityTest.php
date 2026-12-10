<?php

use App\Models\CustomProduct;
use App\Models\CustomSection;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function fakePngUpload(string $name = 'receipt.png'): UploadedFile
{
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

    return UploadedFile::fake()->createWithContent($name, $png);
}

test('order details and receipt are restricted to owner and admin (prevents IDOR)', function () {
    Storage::fake('local');

    $owner = User::factory()->create(['role' => User::ROLE_USER]);
    $otherUser = User::factory()->create(['role' => User::ROLE_USER]);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $receiptPath = fakePngUpload('receipt.png')->store('receipts', 'local');

    $order = Order::create([
        'order_number' => 'ORD-TEST01',
        'user_id' => $owner->id,
        'customer_name' => $owner->name,
        'customer_phone' => '0771234567',
        'shipping_address' => '123 Main St',
        'total_amount' => 1500.00,
        'payment_method' => 'bank_transfer',
        'receipt_image' => $receiptPath,
        'status' => 'pending',
        'items' => [],
    ]);

    // Guest is redirected to login
    $this->get(route('orders.show', $order))->assertRedirect('/login');
    $this->get(route('orders.receipt', $order))->assertRedirect('/login');

    // Other customer is forbidden
    $this->actingAs($otherUser)->get(route('orders.show', $order))->assertForbidden();
    $this->actingAs($otherUser)->get(route('orders.receipt', $order))->assertForbidden();

    // Owner is allowed
    $this->actingAs($owner)->get(route('orders.show', $order))->assertOk();
    $this->actingAs($owner)->get(route('orders.receipt', $order))->assertOk();

    // Admin is allowed
    $this->actingAs($admin)->get(route('orders.show', $order))->assertOk();
    $this->actingAs($admin)->get(route('orders.receipt', $order))->assertOk();
});

test('checkout stores receipt on private disk, uses DB prices, and decrements custom product stock', function () {
    Storage::fake('local');
    Storage::fake('public');
    Mail::fake();

    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $food = Product::create([
        'product_code' => 'FD-100',
        'category' => 'Pasta',
        'name' => 'Italian Pasta',
        'cost_price' => 500,
        'selling_price' => 1000,
        'quantity' => 10,
        'image_1' => 'products/test.jpg',
    ]);

    $section = CustomSection::create([
        'name' => 'Cloths',
        'slug' => 'cloths',
        'is_active' => true,
    ]);

    $customProduct = CustomProduct::create([
        'custom_section_id' => $section->id,
        'product_code' => 'CL-100',
        'category' => 'Shirts',
        'name' => 'Linen Shirt',
        'cost_price' => 1200,
        'selling_price' => 2500,
        'quantity' => 5,
        'image_1' => 'products/test2.jpg',
    ]);

    // Put items in session with stale/tampered prices to verify DB price is enforced
    $response = $this->actingAs($user)
        ->withSession([
            'cart' => [
                'custom-' . $customProduct->id => [
                    'id' => $customProduct->id,
                    'type' => 'custom',
                    'product_code' => $customProduct->product_code,
                    'name' => $customProduct->name,
                    'brand' => null,
                    'size_weight' => null,
                    'origin' => null,
                    'price' => 1.00,
                    'image' => null,
                    'quantity' => 2,
                ],
            ],
        ])
        ->post(route('orders.store'), [
            'customer_name' => 'Test Buyer',
            'customer_phone' => '0770000000',
            'shipping_address' => '45 Galle Road',
            'receipt_image' => fakePngUpload('slip.png'),
        ]);

    $order = Order::firstOrFail();
    $response->assertRedirect(route('orders.show', $order));

    // Stored on private local disk, not public
    Storage::disk('local')->assertExists($order->receipt_image);
    Storage::disk('public')->assertMissing($order->receipt_image);

    // Authoritative DB price used (2 * 2500 = 5000) + server-calculated delivery fee
    expect((float) $order->delivery_fee)->toBeGreaterThanOrEqual(200.0);
    expect((float) $order->total_amount)->toBe(5000.0 + (float) $order->delivery_fee);

    // CustomProduct stock decremented, Product stock untouched
    expect($customProduct->fresh()->quantity)->toBe(3);
    expect($food->fresh()->quantity)->toBe(10);
});

test('checkout rejects insufficient stock and cleans up uploaded receipt', function () {
    Storage::fake('local');
    Mail::fake();

    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $food = Product::create([
        'product_code' => 'FD-101',
        'category' => 'Snacks',
        'name' => 'Taralli',
        'cost_price' => 200,
        'selling_price' => 500,
        'quantity' => 1,
        'image_1' => 'products/test3.jpg',
    ]);

    $this->actingAs($user)
        ->withSession([
            'cart' => [
                (string) $food->id => [
                    'id' => $food->id,
                    'type' => 'product',
                    'product_code' => $food->product_code,
                    'name' => $food->name,
                    'brand' => null,
                    'size_weight' => null,
                    'origin' => null,
                    'price' => 500,
                    'image' => null,
                    'quantity' => 3,
                ],
            ],
        ])
        ->post(route('orders.store'), [
            'customer_name' => 'Test Buyer',
            'customer_phone' => '0770000000',
            'shipping_address' => '45 Galle Road',
            'receipt_image' => fakePngUpload('slip.png'),
        ])
        ->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0);
    expect($food->fresh()->quantity)->toBe(1);
    expect(Storage::disk('local')->allFiles('receipts'))->toBeEmpty();
});

test('role cannot be mass assigned on User model', function () {
    $user = User::create([
        'name' => 'Attacker',
        'email' => 'attacker@example.com',
        'password' => bcrypt('Password123!'),
        'role' => User::ROLE_ADMIN,
    ]);

    expect($user->fresh()->isAdmin())->toBeFalse();
});

test('responses include baseline security headers', function () {
    $response = $this->get('/about');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self)');
});
