<?php

namespace App\Services;
use App\Enums\OrderStatus;
use App\Models\orders;
use App\Notifications\OrderStatusNotification;
class AdminOrderService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function listAll()
{
return orders::with('customer', 'items.product')->latest()->paginate(10);
}

public function confirm(orders $order): orders
{
    $updated = orders::whereKey($order->id)
        ->where('status', OrderStatus::Pending)
        ->update(['status' => OrderStatus::Confirmed]);

    abort_unless($updated, 422, 'Order is not pending');

    $order->refresh()->customer->notify(new OrderStatusNotification($order));

    return $order;
}

}
