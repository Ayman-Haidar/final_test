<x-admin-layout>
    <table class="w-full">
        @foreach ($orders as $order)
            <tr class="border-b">
                <td class="py-2"><a href="{{ route('admins.orders.show', $order) }}" class="text-blue-600">#{{ $order->id }}</a></td>
                <td>{{ $order->customer->name }}</td>
                <td>{{ $order->total }}</td>
                <td>{{ $order->status->value }}</td>
            </tr>
        @endforeach
    </table>
    {{ $orders->links() }}
</x-admin-layout>
