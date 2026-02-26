<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ProductCategoryResource;
use App\Models\ProductCategory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductCategoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $categories = ProductCategory::query()
            ->withCount('products')
            ->latest()
            ->get();

        return ProductCategoryResource::collection($categories);
    }

    public function show(ProductCategory $productCategory): ProductCategoryResource
    {
        $productCategory->loadCount('products');

        return new ProductCategoryResource($productCategory);
    }
}
