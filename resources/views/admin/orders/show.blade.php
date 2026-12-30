<x-admin-layout>
    <h1 class="text-xl mb-2">Order #{{ $order->id }} ({{ $order->status->value }})</h1>
    <p class="mb-4">{{ $order->customer->name }} - {{ $order->customer->phone }}</p>

    @foreach ($order->items as $item)
        <p>{{ $item->product->name }} × {{ $item->quantity }} = {{ $item->quantity * $item->unit_price }}</p>
    @endforeach
    <p class="font-bold my-4">Total: {{ $order->total }}</p>

    @if ($order->status === \App\Enums\OrderStatus::Pending)
        <form method="POST" action="{{ route('admins.orders.confirm', $order) }}">
            @csrf @method('PATCH')
            <button class="bg-green-600 text-white px-4 py-2">Confirm</button>
        </form>
    @endif
</x-admin-layout>
