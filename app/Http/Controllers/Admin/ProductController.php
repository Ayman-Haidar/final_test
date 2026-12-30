<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function index()
    {
        return view('admin.products', ['products' => Product::latest()->paginate(10)]);
    }

    public function store(StoreProductRequest $request)
    {
        $this->service->create($request->validated());

        return back()->with('success', 'Product added');
    }

    public function destroy(Product $product)
    {
        $this->service->delete($product);

        return back()->with('success', 'Product deleted');
    }
}
