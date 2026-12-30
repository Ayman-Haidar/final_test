<?php

use App\Enums\OrderStatus;
use App\Notifications\OrderStatusNotification;
use Illuminate\Support\Facades\Notification;

test('only pending orders older than 30 minutes are cancelled and notified', function () {
    $this->freezeTime();
    $customer = createCustomer();
    $product = createProduct();
    $expired = createOrderFor($customer, $product);
    $confirmed = createOrderFor($customer, $product, OrderStatus::Confirmed);
    $this->travel(31)->minutes();
    $recent = createOrderFor($customer, $product);
    Notification::fake();

    $this->artisan('app:cancel-expired-orders')->assertSuccessful();

    expect($expired->fresh()->status)->toBe(OrderStatus::Cancelled);
    expect($confirmed->fresh()->status)->toBe(OrderStatus::Confirmed);
    expect($recent->fresh()->status)->toBe(OrderStatus::Pending);
    Notification::assertSentToTimes($customer, OrderStatusNotification::class, 1);
});
