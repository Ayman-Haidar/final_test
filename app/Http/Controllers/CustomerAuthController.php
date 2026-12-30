<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerLoginRequest;
use App\Http\Requests\CustomerRegisterRequest;
use App\Services\CustomerAuthService;
use Illuminate\Http\Request;

class CustomerAuthController extends Controller
{
    public function __construct(private CustomerAuthService $service) {}

    public function register(CustomerRegisterRequest $request)
    {
        return response()->json($this->service->register($request->validated()), 201);
    }

    public function login(CustomerLoginRequest $request)
    {
        return response()->json($this->service->login($request->validated()));
    }
}
