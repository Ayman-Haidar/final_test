<?php

use App\Enums\OrderStatus;
use App\Notifications\OrderStatusNotification;
use Database\Seeders\PassportClientSeeder;
use Illuminate\Support\Facades\Notification;
use Laravel\Passport\Passport;

test('admins can log in and use the returned token', function () {
    $admin = createAdmin();
    $this->seed(PassportClientSeeder::class);

    $token = $this->postJson('/api/admin/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertOk()
        ->json('token');

    $this->withToken($token)->getJson('/api/admin/orders')->assertOk();
});

test('admin login returns 401 for a wrong password', function () {
    $admin = createAdmin();

    $this->postJson('/api/admin/login', ['email' => $admin->email, 'password' => 'wrong-password'])
        ->assertUnauthorized();
});

test('admin login returns 429 after five attempts in a minute', function () {
    $admin = createAdmin();
    $credentials = ['email' => $admin->email, 'password' => 'wrong-password'];

    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/admin/login', $credentials)->assertUnauthorized();
    }

    $this->postJson('/api/admin/login', $credentials)->assertTooManyRequests();
});

test('customer tokens return 401 on admin endpoints', function () {
    $customer = createCustomer();
    $this->seed(PassportClientSeeder::class);

    $this->withToken($customer->createToken('test')->accessToken)
        ->getJson('/api/admin/orders')
        ->assertUnauthorized();
});

test('admin tokens return 401 on customer endpoints', function () {
    $admin = createAdmin();
    $this->seed(PassportClientSeeder::class);

    $this->withToken($admin->createToken('test')->accessToken)
        ->getJson('/api/orders')
        ->assertUnauthorized();
});

test('admins without the permission get 403', function () {
    $admin = createAdmin();
    $admin->removeRole('admin');
    Passport::actingAs($admin, [], 'admin-api');

    $this->getJson('/api/admin/orders')->assertForbidden();
});

test('admins can add products', function () {
    Passport::actingAs(createAdmin(), [], 'admin-api');

    $this->postJson('/api/admin/products', ['name' => 'Camera', 'price' => 99.99, 'is_available' => false])
        ->assertCreated();

    $this->assertDatabaseHas('products', ['name' => 'Camera', 'price' => 99.99, 'is_available' => false]);
});

test('product prices the database cannot store are rejected', function () {
    Passport::actingAs(createAdmin(), [], 'admin-api');

    $this->postJson('/api/admin/products', ['name' => 'Camera', 'price' => 100000000])
        ->assertJsonValidationErrors('price');
});

test('deleting a product keeps it visible on previous orders', function () {
    $product = createProduct();
    $order = createOrderFor(createCustomer(), $product);
    Passport::actingAs(createAdmin(), [], 'admin-api');

    $this->deleteJson("/api/admin/products/{$product->id}")->assertOk();

    $this->assertSoftDeleted($product);
    $this->getJson("/api/admin/orders/{$order->id}")
        ->assertOk()
        ->assertJsonPath('items.0.product.name', 'Test Product');
});

test('admins can confirm a pending order and the customer is notified', function () {
    $customer = createCustomer();
    $order = createOrderFor($customer, createProduct());
    Notification::fake();
    Passport::actingAs(createAdmin(), [], 'admin-api');

    $this->patchJson("/api/admin/orders/{$order->id}/confirm")
        ->assertOk()
        ->assertJsonPath('status', 'confirmed');

    expect($order->fresh()->status)->toBe(OrderStatus::Confirmed);
    Notification::assertSentTo($customer, OrderStatusNotification::class);
});

test('confirming a cancelled order returns 422', function () {
    $order = createOrderFor(createCustomer(), createProduct(), OrderStatus::Cancelled);
    Passport::actingAs(createAdmin(), [], 'admin-api');

    $this->patchJson("/api/admin/orders/{$order->id}/confirm")->assertUnprocessable();

    expect($order->fresh()->status)->toBe(OrderStatus::Cancelled);
});
