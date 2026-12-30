<?php

namespace App\Services;

use App\Models\products;

class ProductService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


                public function list(array $filters)
            {
            return products::where('is_available', true)
            ->when(isset($filters['search']), fn ($q) => $q->where('name', 'like', "%{$filters['search']}%"))
            ->when(isset($filters['min_price']), fn ($q) => $q->where('price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']), fn ($q) => $q->where('price', '<=', $filters['max_price']))
            ->latest()
            ->paginate(10);
            }

            public function create(array $data): products
            {
                return products::create($data);
            }

            public function delete(products $products): void
            {
                $products->delete();
            }
}
