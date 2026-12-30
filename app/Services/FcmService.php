<?php

namespace App\Services;

use App\Models\Customer;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Exception\Messaging\InvalidArgument;
use Kreait\Firebase\Exception\Messaging\InvalidMessage;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Messaging\CloudMessage;

class FcmService
{
    /**
     * Get the public settings the browser needs to connect to Firebase.
     *
     * @return array{apiKey: ?string, authDomain: ?string, projectId: ?string, messagingSenderId: ?string, appId: ?string}
     */
    public function webConfig(): array
    {
        $config = config('services.firebase_web');

        return [
            'apiKey' => $config['api_key'],
            'authDomain' => $config['auth_domain'],
            'projectId' => $config['project_id'],
            'messagingSenderId' => $config['messaging_sender_id'],
            'appId' => $config['app_id'],
        ];
    }

    public function isWebConfigured(): bool
    {
        return collect($this->webConfig())->every(fn (?string $value) => filled($value));
    }

    public function sendTest(Customer $customer): void
    {
        abort_unless($customer->fcm_token, 422, 'No device token is saved for this customer');

        $message = CloudMessage::new()
            ->toToken($customer->fcm_token)
            ->withNotification(['title' => 'Test notification', 'body' => "Hello {$customer->name}, notifications are working."]);

        try {
            app(Messaging::class)->send($message);
        } catch (NotFound|InvalidMessage|InvalidArgument) {
            abort(422, 'The saved device token is not valid');
        }
    }
}
