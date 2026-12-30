<?php

namespace App\Services;

use App\Models\admins;
use Illuminate\Support\Facades\Hash;

class AdminAuthService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {

    }

    public function login(array $data): array
        {
            $admin = admins::where('email', $data['email'])->first();
            abort_unless($admin && Hash::check($data['password'], $admin->password), 401, 'Invalid credentials');
            return ['admin' => $admin, 'token' => $admin->createToken('authToken')->accessToken];
        }
}
