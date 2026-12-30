<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\AdminOrderService;
use Illuminate\Http\JsonResponse;

class AdminOrderController extends Controller
{
    public function __construct(private AdminOrderService $service) {}

    public function index(): JsonResponse
    {
        return response()->json($this->service->listAll());
    }

    public function show(Order $order): JsonResponse
    {
        return response()->json($order->load('customer', 'items.product'));
    }

    public function confirm(Order $order): JsonResponse
    {
        return response()->json($this->service->confirm($order));
    }
}
