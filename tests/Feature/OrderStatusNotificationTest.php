<?php

use App\Notifications\OrderStatusNotification;
use NotificationChannels\Fcm\FcmChannel;

test('push is only used for customers with a device token', function (?string $token, array $channels) {
    $customer = createCustomer(['fcm_token' => $token]);
    $order = createOrderFor($customer, createProduct());

    expect((new OrderStatusNotification($order))->via($customer))->toBe($channels);
})->with([
    'without a device token' => [null, ['mail']],
    'with a device token' => ['device-token', ['mail', FcmChannel::class]],
]);
