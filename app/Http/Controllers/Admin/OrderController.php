<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\orders;
use App\Services\AdminOrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private AdminOrderService $service) {}

public function index()
{
    return view('admin.orders.index', ['orders' => $this->service->listAll()]);
}

public function show(orders $order)
{
    return view('admin.orders.show', ['order' => $order->load('customer', 'items.product')]);
}

public function confirm(orders $order)
{
    $this->service->confirm($order);

    return back()->with('success', 'Order confirmed');
}
}
