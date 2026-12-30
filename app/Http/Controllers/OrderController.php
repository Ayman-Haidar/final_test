<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $service) {}

    public function index(Request $request): JsonResponse
    {
        $customer = $request->user('customer');
        abort_unless($customer instanceof Customer, 401);

        return response()->json($this->service->listForCustomer($customer));
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $customer = $request->user('customer');
        abort_unless($customer instanceof Customer, 401);
        abort_unless($order->customer_id === $customer->id, 404);

        return response()->json($order->load('items.product'));
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $customer = $request->user('customer');
        abort_unless($customer instanceof Customer, 401);

        return response()->json($this->service->create($customer, $request->validated()), 201);
    }

    public function cancel(Request $request, Order $order): JsonResponse
    {
        $customer = $request->user('customer');
        abort_unless($customer instanceof Customer, 401);

        return response()->json($this->service->cancel($customer, $order));
    }
}
