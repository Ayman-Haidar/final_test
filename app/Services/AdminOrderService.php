<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Notifications\OrderStatusNotification;

class AdminOrderService
{
    public function listAll()
    {
        return Order::with('customer', 'items.product')->latest()->paginate(10);
    }

    public function confirm(Order $order): Order
    {
        $updated = Order::whereKey($order->id)
            ->where('status', OrderStatus::Pending)
            ->update(['status' => OrderStatus::Confirmed]);

        abort_unless($updated, 422, 'Order is not pending');

        $order->refresh()->customer->notify(new OrderStatusNotification($order));

        return $order;
    }
}
