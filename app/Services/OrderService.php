<?php

namespace App\Services;
use App\Enums\OrderStatus;
use App\Models\customers;
use App\Models\orders;
use App\Models\products;
use App\Notifications\OrderStatusNotification;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function listForCustomer(customers $customer)
{
return $customer->orders()->with('items.product')->latest()->paginate(10);
}

public function create(customers $customer, array $data): orders
{
    $order = DB::transaction(function () use ($customer, $data) {
        $products = products::findMany(array_column($data['items'], 'product_id'))->keyBy('id');
        $order = $customer->orders()->create(['status' => OrderStatus::Pending]);
        $total = 0;

        foreach ($data['items'] as $item) {
            $price = $products[$item['product_id']]->price;
            $order->items()->create($item + ['unit_price' => $price]);
            $total += $price * $item['quantity'];
        }

        $order->update(['total' => $total]);

        return $order;
    });

    $customer->notify(new OrderStatusNotification($order));

    return $order->load('items.product');
}

public function cancel(customers $customer, orders $order): orders
{
    abort_unless($order->customer_id === $customer->id, 403);
    abort_unless($this->markCancelled($order), 422, 'Order is not pending');

    return $order->refresh();
}

public function cancelExpired(): void
{
    orders::where('status', OrderStatus::Pending)
        ->where('created_at', '<', now()->subMinutes(30))
        ->get()
        ->each(function (orders $order) {
            if ($this->markCancelled($order)) {
                $order->customer->notify(new OrderStatusNotification($order->refresh()));
            }
        });
}

private function markCancelled(orders $order): bool
{
    return (bool) orders::whereKey($order->id)
        ->where('status', OrderStatus::Pending)
        ->update(['status' => OrderStatus::Cancelled]);
}
}
