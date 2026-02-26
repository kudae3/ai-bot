<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ProductResource;
use App\Models\Product;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $products = Product::query()
            ->with('productCategory:id,name')
            ->latest()
            ->get();

        return ProductResource::collection($products);
    }

    public function show(Product $product): ProductResource
    {
        $product->load('productCategory:id,name');

        return new ProductResource($product);
    }
}
