<?php

use App\Models\Customer;
use Database\Seeders\PassportClientSeeder;
use Database\Seeders\RolePermissionSeeder;

test('customers can register and use the returned token', function () {
    $this->seed([RolePermissionSeeder::class, PassportClientSeeder::class]);

    $response = $this->postJson('/api/customer/register', [
        'name' => 'New Customer',
        'phone' => '5550001111',
        'email' => 'new@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'fcm_token' => 'device-token',
    ]);

    $response->assertCreated();
    $this->assertDatabaseHas('customers', ['phone' => '5550001111', 'fcm_token' => 'device-token']);
    $this->withToken($response->json('token'))->getJson('/api/orders')->assertOk();
});

test('registration does not leave an account behind when no token can be issued', function () {
    $this->seed(RolePermissionSeeder::class);

    $this->postJson('/api/customer/register', [
        'name' => 'New Customer',
        'phone' => '5550001111',
        'email' => 'new@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertServerError();

    expect(Customer::count())->toBe(0);
});

test('login only replaces the saved device token when a new one is sent', function (array $extra, string $expected) {
    $customer = createCustomer(['fcm_token' => 'old-token']);
    $this->seed(PassportClientSeeder::class);

    $this->postJson('/api/customer/login', ['phone' => $customer->phone, 'password' => 'password'] + $extra)
        ->assertOk()
        ->assertJsonStructure(['token']);

    expect($customer->fresh()->fcm_token)->toBe($expected);
})->with([
    'no token sent' => [[], 'old-token'],
    'new token sent' => [['fcm_token' => 'new-token'], 'new-token'],
]);

test('customer login returns 401 for a wrong password', function () {
    $customer = createCustomer();

    $this->postJson('/api/customer/login', ['phone' => $customer->phone, 'password' => 'wrong-password'])
        ->assertUnauthorized();
});
