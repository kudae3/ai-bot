<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BusinessInfoResource;
use App\Models\BusinessInfo;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BusinessInfoController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $businessInfos = BusinessInfo::query()
            ->latest()
            ->get();

        return BusinessInfoResource::collection($businessInfos);
    }

    public function show(BusinessInfo $businessInfo): BusinessInfoResource
    {
        return new BusinessInfoResource($businessInfo);
    }
}
