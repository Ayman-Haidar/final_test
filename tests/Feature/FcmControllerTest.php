<?php

use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Messaging\CloudMessage;
use Laravel\Passport\Passport;

use function Pest\Laravel\mock;

function configureFirebaseWeb(): void
{
    config(['services.firebase_web' => [
        'api_key' => 'web-api-key',
        'auth_domain' => 'example.firebaseapp.com',
        'project_id' => 'example',
        'messaging_sender_id' => '123',
        'app_id' => 'web-app-id',
        'vapid_key' => null,
    ]]);
}

test('the notifications page explains when the firebase web settings are missing', function () {
    configureFirebaseWeb();
    config(['services.firebase_web.api_key' => null]);

    $this->get('/notifications')->assertOk()->assertSee('Firebase web settings are missing');
});

test('the notifications page and service worker receive the firebase web settings', function (string $url) {
    configureFirebaseWeb();

    $this->get($url)->assertOk()->assertSee('web-app-id');
})->with(['page' => '/notifications', 'service worker' => '/firebase-messaging-sw.js']);

test('the service worker is served as javascript', function () {
    expect($this->get('/firebase-messaging-sw.js')->headers->get('Content-Type'))->toContain('application/javascript');
});

test('guests get 401 when sending a test notification', function () {
    $this->postJson('/api/fcm/test')->assertUnauthorized();
});

test('customers can send a test notification to their own device', function () {
    Passport::actingAs(createCustomer(['fcm_token' => 'device-token']), [], 'customer');
    mock(Messaging::class)->shouldReceive('send')->once()
        ->withArgs(fn (CloudMessage $message) => $message->jsonSerialize()['token'] === 'device-token')
        ->andReturn([]);

    $this->postJson('/api/fcm/test')->assertOk();
});

test('sending a test returns 422 when no device token is saved', function () {
    Passport::actingAs(createCustomer(), [], 'customer');
    mock(Messaging::class)->shouldNotReceive('send');

    $this->postJson('/api/fcm/test')->assertUnprocessable();
});

test('sending a test returns 422 when firebase no longer knows the device token', function () {
    Passport::actingAs(createCustomer(['fcm_token' => 'old-token']), [], 'customer');
    mock(Messaging::class)->shouldReceive('send')->andThrow(new NotFound('Unknown token'));

    $this->postJson('/api/fcm/test')->assertUnprocessable();
});
