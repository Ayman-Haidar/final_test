<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminLoginRequest;
use App\Services\AdminAuthService;
use Illuminate\Http\JsonResponse;

class AdminAuthController extends Controller
{
    public function __construct(private AdminAuthService $service) {}

    public function login(AdminLoginRequest $request): JsonResponse
    {
        return response()->json($this->service->login($request->validated()));
    }
}
