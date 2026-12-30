<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerAuthService
{
    public function register(array $data)
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::create($data);
            $customer->assignRole('customer');

            return ['customer' => $customer, 'token' => $customer->createToken('authToken')->accessToken];
        });
    }

    public function login(array $data): array
    {
        $customer = Customer::where('phone', $data['phone'])->first();
        abort_unless($customer && Hash::check($data['password'], $customer->password), 401, 'Invalid credentials');

        if (! empty($data['fcm_token'])) {
            $customer->update(['fcm_token' => $data['fcm_token']]);
        }

        return ['customer' => $customer, 'token' => $customer->createToken('authToken')->accessToken];
    }
}
