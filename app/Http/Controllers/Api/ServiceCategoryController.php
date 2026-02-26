<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ServiceCategoryResource;
use App\Models\ServiceCategory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceCategoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $categories = ServiceCategory::query()
            ->withCount('services')
            ->latest()
            ->get();

        return ServiceCategoryResource::collection($categories);
    }

    public function show(ServiceCategory $serviceCategory): ServiceCategoryResource
    {
        $serviceCategory->loadCount('services');

        return new ServiceCategoryResource($serviceCategory);
    }
}
