<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminAuthService
{
    public function login(array $data): array
    {
        $admin = Admin::where('email', $data['email'])->first();
        abort_unless($admin && Hash::check($data['password'], $admin->password), 401, 'Invalid credentials');

        return ['admin' => $admin, 'token' => $admin->createToken('authToken')->accessToken];
    }
}
