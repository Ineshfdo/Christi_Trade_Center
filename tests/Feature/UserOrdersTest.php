<?php

use App\Models\AcceptedOrder;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when visiting my orders', function () {
    $this->get(route('orders.index'))->assertRedirect('/login');
});

test('logged in user sees only their own orders and statuses', function () {
    $user = User::factory()->create(['role' => User::ROLE_USER]);
    $otherUser = User::factory()->create(['role' => User::ROLE_USER]);

    Order::create([
        'order_number' => 'ORD-USER01',
        'user_id' => $user->id,
        'customer_name' => $user->name,
        'customer_phone' => '0771111111',
        'shipping_address' => '12 Main Street, Wennappuwa',
        'total_amount' => 2690,
        'delivery_fee' => 200,
        'payment_method' => 'bank_transfer',
        'status' => 'shipped',
        'items' => [
            ['name' => 'Lavazza 250g', 'quantity' => 1, 'price' => 2490],
        ],
    ]);

    Order::create([
        'order_number' => 'ORD-OTHER1',
        'user_id' => $otherUser->id,
        'customer_name' => $otherUser->name,
        'customer_phone' => '0772222222',
        'shipping_address' => '99 Galle Road, Colombo',
        'total_amount' => 1500,
        'delivery_fee' => 350,
        'payment_method' => 'bank_transfer',
        'status' => 'pending',
        'items' => [
            ['name' => 'Other Item', 'quantity' => 1, 'price' => 1150],
        ],
    ]);

    $response = $this->actingAs($user)->get(route('orders.index'));

    $response->assertOk()
        ->assertSee('My Orders')
        ->assertSee('ORD-USER01')
        ->assertSee('shipped')
        ->assertSee('Lavazza 250g')
        ->assertDontSee('ORD-OTHER1');
});

test('admin can cancel an order with a reason and user sees the reason', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $customer = User::factory()->create(['role' => User::ROLE_USER]);

    $order = Order::create([
        'order_number' => 'ORD-CANCEL1',
        'user_id' => $customer->id,
        'customer_name' => $customer->name,
        'customer_phone' => '0771111111',
        'shipping_address' => '12 Main Street, Wennappuwa',
        'total_amount' => 2690,
        'delivery_fee' => 200,
        'payment_method' => 'bank_transfer',
        'status' => 'pending',
        'items' => [
            ['name' => 'Lavazza 250g', 'quantity' => 1, 'price' => 2490],
        ],
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.orders.status', $order), [
            'status' => 'cancelled',
            'cancellation_reason' => 'Invalid or unclear bank receipt',
        ])
        ->assertRedirect(route('admin.dashboard', ['tab' => 'cancelled_orders']));

    $this->actingAs($admin)
        ->get(route('admin.dashboard', ['tab' => 'cancelled_orders']))
        ->assertOk()
        ->assertSee('Cancelled Orders')
        ->assertSee('ORD-CANCEL1')
        ->assertSee('Invalid or unclear bank receipt');

    $order->refresh();
    expect($order->status)->toBe('cancelled');
    expect($order->cancellation_reason)->toBe('Invalid or unclear bank receipt');
    expect($order->cancelled_at)->not->toBeNull();

    $this->actingAs($customer)
        ->get(route('orders.index'))
        ->assertOk()
        ->assertSee('ORD-CANCEL1')
        ->assertSee('cancelled')
        ->assertSee('Invalid or unclear bank receipt');

    $this->actingAs($customer)
        ->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee('Order Cancelled')
        ->assertSee('Invalid or unclear bank receipt');
});

test('customer can confirm package received on shipped order and notify admin', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $customer = User::factory()->create(['role' => User::ROLE_USER]);

    $order = Order::create([
        'order_number' => 'ORD-RECV1',
        'user_id' => $customer->id,
        'customer_name' => $customer->name,
        'customer_phone' => '0771111111',
        'shipping_address' => '12 Main Street, Wennappuwa',
        'total_amount' => 2690,
        'delivery_fee' => 200,
        'payment_method' => 'bank_transfer',
        'status' => 'shipped',
        'items' => [
            ['name' => 'Lavazza 250g', 'quantity' => 1, 'price' => 2490],
        ],
    ]);

    $this->actingAs($customer)
        ->get(route('orders.index'))
        ->assertOk()
        ->assertSee('Package Received');

    $this->actingAs($customer)
        ->post(route('orders.received', $order))
        ->assertRedirect();

    $order->refresh();
    expect($order->status)->toBe('delivered');
    expect($order->customer_confirmed_at)->not->toBeNull();

    $accepted = AcceptedOrder::where('order_number', 'ORD-RECV1')->firstOrFail();
    expect($accepted->confirmed_by)->toBe('customer');

    $this->actingAs($admin)
        ->get(route('admin.dashboard', ['tab' => 'completed_orders']))
        ->assertOk()
        ->assertSee('Completed Orders')
        ->assertSee('ORD-RECV1');
});

test('admin marking order delivered moves it to accepted_orders and completed orders tab', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $customer = User::factory()->create(['role' => User::ROLE_USER]);

    $order = Order::create([
        'order_number' => 'ORD-ADM1',
        'user_id' => $customer->id,
        'customer_name' => $customer->name,
        'customer_phone' => '0771111111',
        'shipping_address' => '12 Main Street, Wennappuwa',
        'total_amount' => 2690,
        'delivery_fee' => 200,
        'payment_method' => 'bank_transfer',
        'status' => 'shipped',
        'items' => [
            ['name' => 'Lavazza 250g', 'quantity' => 1, 'price' => 2490],
        ],
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.orders.status', $order), ['status' => 'delivered'])
        ->assertRedirect(route('admin.dashboard', ['tab' => 'completed_orders']));

    $accepted = AcceptedOrder::where('order_number', 'ORD-ADM1')->firstOrFail();
    expect($accepted->confirmed_by)->toBe('admin');

    $this->actingAs($admin)
        ->get(route('admin.dashboard', ['tab' => 'completed_orders']))
        ->assertOk()
        ->assertSee('ORD-ADM1');
});
