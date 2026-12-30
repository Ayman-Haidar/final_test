<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Notifications\OrderStatusNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /** The largest total the decimal(10, 2) column can store. */
    private const MAX_TOTAL = 99999999.99;

    public function listForCustomer(Customer $customer)
    {
        return $customer->orders()->with('items.product')->latest()->paginate(10);
    }

    public function create(Customer $customer, array $data): Order
    {
        $order = DB::transaction(function () use ($customer, $data) {
            $products = Product::whereIn('id', array_column($data['items'], 'product_id'))
                ->where('is_available', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($data['items'])) {
                throw ValidationException::withMessages(['items' => 'One or more products are no longer available.']);
            }

            $order = $customer->orders()->create(['status' => OrderStatus::Pending]);
            $total = 0;

            foreach ($data['items'] as $item) {
                $price = $products[$item['product_id']]->price;
                $order->items()->create($item + ['unit_price' => $price]);
                $total += $price * $item['quantity'];
            }

            if ($total > self::MAX_TOTAL) {
                throw ValidationException::withMessages(['items' => 'The order total is too large.']);
            }

            $order->update(['total' => $total]);

            return $order;
        });

        $customer->notify(new OrderStatusNotification($order));

        return $order->load('items.product');
    }

    public function cancel(Customer $customer, Order $order): Order
    {
        abort_unless($order->customer_id === $customer->id, 404);
        abort_unless($this->markCancelled($order), 422, 'Order is not pending');

        return $order->refresh();
    }

    public function cancelExpired(): void
    {
        Order::where('status', OrderStatus::Pending)
            ->where('created_at', '<', now()->subMinutes(30))
            ->get()
            ->each(function (Order $order) {
                if ($this->markCancelled($order)) {
                    $order->customer->notify(new OrderStatusNotification($order->refresh()));
                }
            });
    }

    private function markCancelled(Order $order): bool
    {
        return (bool) Order::whereKey($order->id)
            ->where('status', OrderStatus::Pending)
            ->update(['status' => OrderStatus::Cancelled]);
    }
}
