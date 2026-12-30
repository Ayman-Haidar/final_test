<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\AdminOrderService;

class OrderController extends Controller
{
    public function __construct(private AdminOrderService $service) {}

    public function index()
    {
        return view('admin.orders.index', ['orders' => $this->service->listAll()]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('customer', 'items.product')]);
    }

    public function confirm(Order $order)
    {
        $this->service->confirm($order);

        return back()->with('success', 'Order confirmed');
    }
}
