<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function index(IndexProductRequest $request)
    {
        return response()->json($this->service->list($request->validated()));
    }

    public function store(StoreProductRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function destroy(Product $product)
    {
        $this->service->delete($product);

        return response()->json(['message' => 'Product deleted']);
    }
}
