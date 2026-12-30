<x-admin-layout>
    <form method="POST" action="{{ route('admins.products.store') }}" class="flex gap-2 mb-6">
        @csrf
        <input name="name" placeholder="Name" class="border p-2" required>
        <input type="number" step="0.01" min="0" name="price" placeholder="Price" class="border p-2" required>
        <select name="is_available" class="border p-2">
            <option value="1">Available</option>
            <option value="0">Unavailable</option>
        </select>
        <button class="bg-blue-600 text-white px-4">Add</button>
    </form>

    <table class="w-full">
        @foreach ($products as $product)
            <tr class="border-b">
                <td class="py-2">{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->is_available ? 'Available' : 'Unavailable' }}</td>
                <td>
                    <form method="POST" action="{{ route('admins.products.destroy', $product) }}">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    {{ $products->links() }}
</x-admin-layout>
