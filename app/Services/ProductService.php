<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function list(array $filters)
    {
        return Product::where('is_available', true)
            ->when(isset($filters['search']), fn ($q) => $q->where('name', 'like', "%{$filters['search']}%"))
            ->when(isset($filters['min_price']), fn ($q) => $q->where('price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']), fn ($q) => $q->where('price', '<=', $filters['max_price']))
            ->latest()
            ->paginate(10);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}
