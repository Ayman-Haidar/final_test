<?php

namespace App\Services;

use App\Models\customers;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\TestCase\CustomRegistrations;

class CustomerAuthService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {

    }

    public function register(array $data)
        {
            $customer = customers::create($data);
            $customer->assignRole('customer');
            return['customer' => $customer, 'token' => $customer->createToken('authToken')->accessToken];
        }

        public function login(array $data): array
        {
            $customer = Customers ::where('phone', $data['phone'])->first();
            abort_unless($customer && Hash::check($data['password'], $customer->password), 401, 'Invalid credentials');
            $customer->update(['fcm_token' => $data['fcm_token'] ?? null]);
            return ['customer' => $customer, 'token' => $customer->createToken('authToken')->accessToken];
        }
}
