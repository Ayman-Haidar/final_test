<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\products;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private ProductService $service) {}

public function index()
{
    return view('admin.products', ['products' => products::latest()->paginate(10)]);
}

public function store(StoreProductRequest $request)
{
    $this->service->create($request->validated());

    return back()->with('success', 'Product added');
}

public function destroy(products $product)
{
    $this->service->delete($product);

    return back()->with('success', 'Product deleted');
}
}
