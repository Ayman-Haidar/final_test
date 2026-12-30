<?php

use App\Enums\OrderStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Notifications\OrderStatusNotification;
use App\Services\OrderService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\Passport;

test('guests cannot access customer orders', function () {
    $this->getJson('/api/orders')->assertUnauthorized();
});

test('customers can create orders and the total is calculated from product prices', function () {
    $this->seed(RolePermissionSeeder::class);

    $customer = Customer::create([
        'name' => 'Test Customer',
        'email' => 'customer@example.com',
        'phone' => '5551234567',
        'password' => 'password',
    ]);
    $customer->assignRole('customer');

    $product = Product::create([
        'name' => 'Test Product',
        'price' => 12.50,
        'is_available' => true,
    ]);

    Notification::fake();
    Passport::actingAs($customer, [], 'customer');

    $response = $this->postJson('/api/orders', [
        'items' => [
            ['product_id' => $product->id, 'quantity' => 2],
        ],
    ]);

    $response->assertCreated()->assertJsonPath('total', '25.00');

    $order = Order::with('items')->firstOrFail();
    expect($order->total)->toBe('25.00');
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => '12.50',
    ]);
    Notification::assertSentTo($customer, OrderStatusNotification::class);
});

test('customers cannot discover another customer\'s order through cancellation', function () {
    $this->seed(RolePermissionSeeder::class);

    $customer = Customer::create([
        'name' => 'Test Customer',
        'email' => 'customer@example.com',
        'phone' => '5551234567',
        'password' => 'password',
    ]);
    $customer->assignRole('customer');

    $owner = Customer::create([
        'name' => 'Order Owner',
        'email' => 'owner@example.com',
        'phone' => '5559876543',
        'password' => 'password',
    ]);
    $owner->assignRole('customer');

    $order = $owner->orders()->create(['status' => OrderStatus::Pending]);

    Passport::actingAs($customer, [], 'customer');

    $this->patchJson("/api/orders/{$order->id}/cancel")
        ->assertNotFound();

    expect($order->fresh()->status)->toBe(OrderStatus::Pending);
});

test('public product listing accepts filter form requests', function () {
    $product = Product::create([
        'name' => 'Visible Product',
        'price' => 12.50,
        'is_available' => true,
    ]);

    $this->getJson('/api/products?min_price=10')
        ->assertOk()
        ->assertJsonFragment(['id' => $product->id]);
});

test('orders with an invalid quantity are rejected', function (int $quantity) {
    $product = createProduct();
    Passport::actingAs(createCustomer(), [], 'customer');

    $this->postJson('/api/orders', ['items' => [['product_id' => $product->id, 'quantity' => $quantity]]])
        ->assertJsonValidationErrors('items.0.quantity');
})->with(['zero' => 0, 'above the limit' => 1001]);

test('orders for unavailable products are rejected', function () {
    $product = createProduct(['is_available' => false]);
    Passport::actingAs(createCustomer(), [], 'customer');

    $this->postJson('/api/orders', ['items' => [['product_id' => $product->id, 'quantity' => 1]]])
        ->assertJsonValidationErrors('items.0.product_id');
});

test('orders whose total the database cannot store are rejected and not saved', function () {
    $product = createProduct(['price' => 99999999]);
    Passport::actingAs(createCustomer(), [], 'customer');

    $this->postJson('/api/orders', ['items' => [['product_id' => $product->id, 'quantity' => 2]]])
        ->assertJsonValidationErrors(['items' => 'The order total is too large.']);

    expect(Order::count())->toBe(0);
});

test('a product that becomes unavailable after validation is a validation error', function () {
    $product = createProduct(['is_available' => false]);
    $customer = createCustomer();

    expect(fn () => app(OrderService::class)->create($customer, ['items' => [['product_id' => $product->id, 'quantity' => 1]]]))
        ->toThrow(ValidationException::class, 'One or more products are no longer available.');
    expect(Order::count())->toBe(0);
});

test('customers can cancel their pending order', function () {
    $customer = createCustomer();
    $order = createOrderFor($customer, createProduct());
    Passport::actingAs($customer, [], 'customer');

    $this->patchJson("/api/orders/{$order->id}/cancel")->assertOk()->assertJsonPath('status', 'cancelled');

    expect($order->fresh()->status)->toBe(OrderStatus::Cancelled);
});

test('cancelling a confirmed order returns 422', function () {
    $customer = createCustomer();
    $order = createOrderFor($customer, createProduct(), OrderStatus::Confirmed);
    Passport::actingAs($customer, [], 'customer');

    $this->patchJson("/api/orders/{$order->id}/cancel")->assertUnprocessable();

    expect($order->fresh()->status)->toBe(OrderStatus::Confirmed);
});
